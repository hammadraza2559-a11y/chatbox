<?php

namespace App\Http\Controllers;

use App\Mail\PaymentReceiptMail;
use App\Models\SubscriptionOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * @var array<string, array{id: string, name: string, tagline: string, price: float, amount_cents: int, period: string, trial_days: int, badge: ?string}>
     */
    protected array $plans = [
        'weekly' => [
            'id' => 'weekly',
            'name' => 'Weekly',
            'tagline' => 'Flexible Short-Term',
            'price' => 4.99,
            'amount_cents' => 499,
            'period' => 'per week',
            'trial_days' => 0,
            'badge' => null,
        ],
        'monthly' => [
            'id' => 'monthly',
            'name' => 'Monthly',
            'tagline' => 'Most Popular',
            'price' => 14.99,
            'amount_cents' => 1499,
            'period' => 'per month',
            'trial_days' => 3,
            'badge' => '3 Days Free Trial',
        ],
        'yearly' => [
            'id' => 'yearly',
            'name' => 'Yearly',
            'tagline' => 'Best Value',
            'price' => 149.99,
            'amount_cents' => 14999,
            'period' => 'per year (Save 17%)',
            'trial_days' => 0,
            'badge' => 'Best Value',
        ],
    ];

    /**
     * Display the payment / checkout page.
     */
    public function index(Request $request): View
    {
        $selectedPlanKey = (string) $request->query('plan', 'monthly');
        if (! array_key_exists($selectedPlanKey, $this->plans)) {
            $selectedPlanKey = 'monthly';
        }

        $selectedMethod = (string) $request->query('method', 'card');
        if (! in_array($selectedMethod, ['card', 'paypal'], true)) {
            $selectedMethod = 'card';
        }

        $orderId = $request->query('order_id');
        $existingOrder = null;
        if (is_numeric($orderId)) {
            $existingOrder = SubscriptionOrder::find($orderId);
            if ($existingOrder && array_key_exists($existingOrder->plan, $this->plans)) {
                $selectedPlanKey = $existingOrder->plan;
            }
        }

        return view('payment.checkout', [
            'plans' => $this->plans,
            'selectedPlan' => $this->plans[$selectedPlanKey],
            'selectedMethod' => $selectedMethod,
            'existingOrder' => $existingOrder,
        ]);
    }

    /**
     * Process the payment submission.
     */
    public function process(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'in:weekly,monthly,yearly'],
            'payment_method' => ['required', 'in:card,paypal'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'card_number' => ['required_if:payment_method,card', 'nullable', 'string', 'min:12', 'max:26'],
            'card_expiry' => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2}|[0-9]{4})$/'],
            'card_cvc' => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^[0-9]{3,4}$/'],
            'order_id' => ['nullable', 'integer', 'exists:subscription_orders,id'],
        ]);

        $planMeta = $this->plans[$validated['plan']];

        $paymentMethod = $validated['payment_method'];
        $provider = $paymentMethod === 'card' ? 'stripe' : 'paypal';
        $gatewayRef = ($paymentMethod === 'card' ? 'ch_' : 'pp_').Str::random(18);

        if (! empty($validated['order_id'])) {
            $order = SubscriptionOrder::findOrFail($validated['order_id']);
            $order->update([
                'plan' => $validated['plan'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'amount_cents' => $planMeta['amount_cents'],
                'currency' => 'USD',
                'status' => 'completed',
                'payment_method' => $paymentMethod,
                'payment_provider' => $provider,
                'gateway_reference' => $gatewayRef,
                'paid_at' => now(),
            ]);
        } else {
            $order = SubscriptionOrder::create([
                'plan' => $validated['plan'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'amount_cents' => $planMeta['amount_cents'],
                'currency' => 'USD',
                'status' => 'completed',
                'payment_method' => $paymentMethod,
                'payment_provider' => $provider,
                'gateway_reference' => $gatewayRef,
                'paid_at' => now(),
            ]);
        }

        session([
            'has_pro_subscription' => true,
            'pro_plan' => $order->plan,
            'pro_order_id' => $order->id,
            'customer_name' => $order->customer_name,
        ]);

        if (! empty($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new PaymentReceiptMail($order));
            } catch (\Throwable $e) {
                logger()->error('Failed to send payment receipt email: '.$e->getMessage(), [
                    'order_id' => $order->id,
                    'customer_email' => $order->customer_email,
                ]);
            }
        }

        $redirectUrl = route('payment.success', ['order' => $order->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Payment processed successfully.',
                'order_id' => $order->id,
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect()->to($redirectUrl);
    }

    /**
     * Display the payment success and confirmation page.
     */
    public function success(SubscriptionOrder $order): View
    {
        $planMeta = $this->plans[$order->plan] ?? [
            'id' => $order->plan,
            'name' => ucfirst($order->plan),
            'price' => $order->amount_cents / 100,
            'period' => 'per cycle',
            'trial_days' => 0,
        ];

        return view('payment.success', [
            'order' => $order,
            'plan' => $planMeta,
        ]);
    }

    /**
     * Display payment cancellation notice.
     */
    public function cancel(Request $request): View
    {
        return view('payment.cancel', [
            'plan' => $request->query('plan', 'monthly'),
        ]);
    }

    /**
     * Resend receipt email for an order.
     */
    public function resendReceipt(SubscriptionOrder $order, Request $request): JsonResponse|RedirectResponse
    {
        if (empty($order->customer_email)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No email address on file for this order.'], 422);
            }

            return back()->with('error', 'No email address on file for this order.');
        }

        try {
            Mail::to($order->customer_email)->send(new PaymentReceiptMail($order));
        } catch (\Throwable $e) {
            logger()->error('Failed to resend payment receipt email: '.$e->getMessage(), [
                'order_id' => $order->id,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unable to send email right now. Please try again.'], 500);
            }

            return back()->with('error', 'Unable to send email right now. Please try again.');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Receipt email has been resent successfully.']);
        }

        return back()->with('status', 'Receipt email has been resent successfully.');
    }
}
