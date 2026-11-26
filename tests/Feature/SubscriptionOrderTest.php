<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SubscriptionOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_plan_is_rejected(): void
    {
        $this->postJson('/subscription-orders', [
            'plan' => 'daily',
            'provider' => 'stripe',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['plan']);

        $this->assertDatabaseCount('subscription_orders', 0);
    }

    public function test_missing_provider_is_rejected(): void
    {
        $this->postJson('/subscription-orders', ['plan' => 'monthly'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['provider']);

        $this->assertDatabaseCount('subscription_orders', 0);
    }

    public function test_unconfigured_stripe_returns_502(): void
    {
        config(['services.stripe.secret' => null]);

        $this->postJson('/subscription-orders', [
            'plan' => 'monthly',
            'provider' => 'stripe',
        ])
            ->assertStatus(502)
            ->assertJson([
                'message' => 'The payment provider is unavailable. Please try again later.',
            ]);

        $this->assertDatabaseCount('subscription_orders', 1);
    }

    public function test_paypal_checkout_creates_pending_order_and_returns_approval_url(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response([
                'access_token' => 'test-token',
            ]),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'id' => 'PAYPAL-TEST-ORDER',
                'links' => [[
                    'rel' => 'approve',
                    'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=PAYPAL-TEST-ORDER',
                ]],
            ]),
        ]);
        config([
            'services.paypal.client_id' => 'test-client',
            'services.paypal.client_secret' => 'test-secret',
            'services.paypal.base_url' => 'https://api-m.sandbox.paypal.com',
        ]);

        $this->postJson('/subscription-orders', [
            'plan' => 'monthly',
            'provider' => 'paypal',
        ])
            ->assertOk()
            ->assertJson([
                'checkout_url' => 'https://www.sandbox.paypal.com/checkoutnow?token=PAYPAL-TEST-ORDER',
            ]);

        $this->assertDatabaseHas('subscription_orders', [
            'plan' => 'monthly',
            'amount_cents' => 1499,
            'currency' => 'USD',
            'status' => 'pending',
            'payment_method' => 'paypal',
            'payment_provider' => 'paypal',
            'gateway_reference' => 'PAYPAL-TEST-ORDER',
        ]);
    }

    public function test_stripe_checkout_creates_pending_order_and_returns_checkout_url(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_123',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_123',
            ]),
        ]);
        config(['services.stripe.secret' => 'sk_test_123']);

        $this->postJson('/subscription-orders', [
            'plan' => 'weekly',
            'provider' => 'stripe',
        ])
            ->assertOk()
            ->assertJson([
                'checkout_url' => 'https://checkout.stripe.com/c/pay/cs_test_123',
            ]);

        $this->assertDatabaseHas('subscription_orders', [
            'plan' => 'weekly',
            'amount_cents' => 499,
            'currency' => 'USD',
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_provider' => 'stripe',
            'gateway_reference' => 'cs_test_123',
        ]);
    }

    public function test_payment_method_input_is_supported(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_card_456',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_card_456',
            ]),
        ]);
        config(['services.stripe.secret' => 'sk_test_123']);

        $this->postJson('/subscription-orders', [
            'plan' => 'yearly',
            'payment_method' => 'card',
        ])
            ->assertOk()
            ->assertJson([
                'checkout_url' => 'https://checkout.stripe.com/c/pay/cs_test_card_456',
            ]);

        $this->assertDatabaseHas('subscription_orders', [
            'plan' => 'yearly',
            'amount_cents' => 14999,
            'currency' => 'USD',
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_provider' => 'stripe',
            'gateway_reference' => 'cs_test_card_456',
        ]);
    }
}
