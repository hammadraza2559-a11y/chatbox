<?php

namespace Tests\Feature;

use App\Mail\PaymentReceiptMail;
use App\Models\SubscriptionOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_renders_successfully(): void
    {
        $this->get('/checkout')
            ->assertOk()
            ->assertSee('Upgrade to')
            ->assertSee('ChatBot Pro')
            ->assertSee('Choose Subscription Plan')
            ->assertSee('Monthly')
            ->assertSee('Credit / Debit Card')
            ->assertSee('PayPal');
    }

    public function test_payment_route_alias_renders_successfully(): void
    {
        $this->get('/payment')
            ->assertOk()
            ->assertSee('Order Summary')
            ->assertSee('Total Due Today');
    }

    public function test_checkout_page_accepts_plan_query_parameter(): void
    {
        $this->get('/checkout?plan=yearly')
            ->assertOk()
            ->assertSee('149.99')
            ->assertSee('Best Value');
    }

    public function test_payment_process_requires_mandatory_fields(): void
    {
        $this->postJson('/payment/process', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['plan', 'payment_method', 'customer_name', 'customer_email']);
    }

    public function test_payment_process_validates_card_details_when_method_is_card(): void
    {
        $this->postJson('/payment/process', [
            'plan' => 'monthly',
            'payment_method' => 'card',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['card_number', 'card_expiry', 'card_cvc']);
    }

    public function test_successful_card_payment_creates_completed_order_and_sets_pro_session(): void
    {
        Mail::fake();

        $response = $this->postJson('/payment/process', [
            'plan' => 'monthly',
            'payment_method' => 'card',
            'customer_name' => 'Alice Smith',
            'customer_email' => 'alice@example.com',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => '12/28',
            'card_cvc' => '123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'status',
                'message',
                'order_id',
                'redirect_url',
            ])
            ->assertSessionHas('has_pro_subscription', true)
            ->assertSessionHas('pro_plan', 'monthly');

        $this->assertDatabaseHas('subscription_orders', [
            'plan' => 'monthly',
            'customer_name' => 'Alice Smith',
            'customer_email' => 'alice@example.com',
            'amount_cents' => 1499,
            'currency' => 'USD',
            'status' => 'completed',
            'payment_method' => 'card',
            'payment_provider' => 'stripe',
        ]);

        Mail::assertSent(PaymentReceiptMail::class, function (PaymentReceiptMail $mail) {
            return $mail->hasTo('alice@example.com')
                && $mail->order->customer_name === 'Alice Smith'
                && $mail->order->amount_cents === 1499;
        });
    }

    public function test_resend_receipt_email_sends_mail(): void
    {
        Mail::fake();

        $order = SubscriptionOrder::create([
            'plan' => 'monthly',
            'customer_name' => 'Diana Prince',
            'customer_email' => 'diana@example.com',
            'amount_cents' => 1499,
            'currency' => 'USD',
            'status' => 'completed',
            'payment_method' => 'card',
            'payment_provider' => 'stripe',
            'gateway_reference' => 'ch_resend_test_123',
            'paid_at' => now(),
        ]);

        $response = $this->postJson("/payment/{$order->id}/resend-receipt");

        $response->assertOk()
            ->assertJson(['message' => 'Receipt email has been resent successfully.']);

        Mail::assertSent(PaymentReceiptMail::class, function (PaymentReceiptMail $mail) {
            return $mail->hasTo('diana@example.com')
                && $mail->order->gateway_reference === 'ch_resend_test_123';
        });
    }

    public function test_successful_paypal_payment_creates_completed_order(): void
    {
        $response = $this->postJson('/payment/process', [
            'plan' => 'weekly',
            'payment_method' => 'paypal',
            'customer_name' => 'Bob Builder',
            'customer_email' => 'bob@example.com',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['status', 'order_id', 'redirect_url'])
            ->assertSessionHas('has_pro_subscription', true);

        $this->assertDatabaseHas('subscription_orders', [
            'plan' => 'weekly',
            'customer_name' => 'Bob Builder',
            'customer_email' => 'bob@example.com',
            'amount_cents' => 499,
            'currency' => 'USD',
            'status' => 'completed',
            'payment_method' => 'paypal',
            'payment_provider' => 'paypal',
        ]);
    }

    public function test_success_page_renders_receipt_and_order_info(): void
    {
        $order = SubscriptionOrder::create([
            'plan' => 'yearly',
            'customer_name' => 'Charlie Brown',
            'customer_email' => 'charlie@example.com',
            'amount_cents' => 14999,
            'currency' => 'USD',
            'status' => 'completed',
            'payment_method' => 'card',
            'payment_provider' => 'stripe',
            'gateway_reference' => 'ch_test_receipt_789',
            'paid_at' => now(),
        ]);

        $this->get("/payment/success/{$order->id}")
            ->assertOk()
            ->assertSee('Payment Successful!')
            ->assertSee('Charlie Brown')
            ->assertSee('charlie@example.com')
            ->assertSee('Yearly Plan')
            ->assertSee('$149.99')
            ->assertSee('ch_test_receipt_789')
            ->assertSee('Active Pro Member');
    }

    public function test_cancel_page_renders(): void
    {
        $this->get('/payment/cancel?plan=monthly')
            ->assertOk()
            ->assertSee('Payment Not Completed')
            ->assertSee('Try Again');
    }
}
