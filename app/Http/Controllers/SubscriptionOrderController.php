<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SubscriptionOrderController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        if (! $request->has('provider') && $request->filled('payment_method')) {
            $method = $request->string('payment_method')->value();
            $request->merge([
                'provider' => match ($method) {
                    'card', 'credit_card', 'stripe' => 'stripe',
                    'paypal' => 'paypal',
                    default => $method,
                },
            ]);
        }

        $validated = $request->validate([
            'plan' => ['required', 'in:weekly,monthly,yearly'],
            'provider' => ['required', 'in:stripe,paypal'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email', 'max:150'],
        ]);

        $prices = [
            'weekly' => 499,
            'monthly' => 1499,
            'yearly' => 14999,
        ];

        $paymentMethod = $validated['payment_method'] ?? ($validated['provider'] === 'stripe' ? 'card' : 'paypal');

        $order = SubscriptionOrder::create([
            'plan' => $validated['plan'],
            'customer_name' => $validated['customer_name'] ?? null,
            'customer_email' => $validated['customer_email'] ?? null,
            'amount_cents' => $prices[$validated['plan']],
            'currency' => 'USD',
            'status' => 'pending',
            'payment_method' => $paymentMethod,
            'payment_provider' => $validated['provider'],
        ]);

        if ($validated['provider'] === 'stripe') {
            $checkoutUrl = $this->createStripeCheckout($order);
        } else {
            $checkoutUrl = $this->createPayPalCheckout($order);
        }

        if ($checkoutUrl === null) {
            return response()->json([
                'message' => 'The payment provider is unavailable. Please try again later.',
            ], 502);
        }

        return response()->json([
            'order_id' => $order->id,
            'plan' => $order->plan,
            'amount_cents' => $order->amount_cents,
            'currency' => $order->currency,
            'status' => $order->status,
            'checkout_url' => $checkoutUrl,
        ]);
    }

    private function createStripeCheckout(SubscriptionOrder $order): ?string
    {
        $secret = config('services.stripe.secret');

        if (! is_string($secret) || trim($secret) === '') {
            return null;
        }

        $response = Http::asForm()
            ->withBasicAuth($secret, '')
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'subscription',
                'success_url' => url('/'),
                'cancel_url' => url('/'),
                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => strtolower($order->currency),
                'line_items[0][price_data][unit_amount]' => $order->amount_cents,
                'line_items[0][price_data][product_data][name]' => ucfirst($order->plan).' ChatBot Pro',
            ]);

        if (! $response->successful()) {
            return null;
        }

        $checkoutUrl = $response->json('url');
        $reference = $response->json('id');

        if (! is_string($checkoutUrl) || $checkoutUrl === '') {
            return null;
        }

        $order->update([
            'gateway_reference' => is_string($reference) ? $reference : null,
        ]);

        return $checkoutUrl;
    }

    private function createPayPalCheckout(SubscriptionOrder $order): ?string
    {
        $clientId = config('services.paypal.client_id');
        $clientSecret = config('services.paypal.client_secret');
        $baseUrl = rtrim((string) config('services.paypal.base_url', 'https://api-m.sandbox.paypal.com'), '/');

        if (! is_string($clientId) || $clientId === '' || ! is_string($clientSecret) || $clientSecret === '') {
            return null;
        }

        $tokenResponse = Http::asForm()
            ->withBasicAuth($clientId, $clientSecret)
            ->post($baseUrl.'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $tokenResponse->successful()) {
            return null;
        }

        $accessToken = $tokenResponse->json('access_token');

        if (! is_string($accessToken) || $accessToken === '') {
            return null;
        }

        $checkoutResponse = Http::withToken($accessToken)
            ->acceptJson()
            ->post($baseUrl.'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => $order->currency,
                        'value' => number_format($order->amount_cents / 100, 2, '.', ''),
                    ],
                ]],
            ]);

        if (! $checkoutResponse->successful()) {
            return null;
        }

        $reference = $checkoutResponse->json('id');
        $approvalUrl = collect($checkoutResponse->json('links', []))
            ->first(fn (array $link): bool => ($link['rel'] ?? null) === 'approve')['href'] ?? null;

        if (! is_string($approvalUrl) || $approvalUrl === '') {
            return null;
        }

        $order->update([
            'gateway_reference' => is_string($reference) ? $reference : null,
        ]);

        return $approvalUrl;
    }
}
