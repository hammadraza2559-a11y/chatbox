<x-mail::message>
# Payment Received! 🎉

Hi {{ $order->customer_name ?: 'there' }},

Thank you for subscribing to **ChatBot Pro**. We have received your payment, and your Pro subscription is now active on your account.

<x-mail::panel>
### Order Summary
- **Order ID:** #{{ $order->id }}
- **Subscription Plan:** {{ $planName }}
- **Amount Charged:** {{ $amountFormatted }}
- **Payment Method:** {{ $methodFormatted }}
- **Transaction Reference:** `{{ $order->gateway_reference }}`
- **Date & Time:** {{ $formattedPaidAt }}
- **Status:** Paid / Active
</x-mail::panel>

### Included with your Pro membership:
- ⚡ **Unlimited ChatGPT & GPT-4o Messages** with boundless conversation limits.
- 📷 **Vision & Image Uploads** for instant AI analysis.
- 🚀 **Priority Server Access** with high-speed response times.
- 🛡️ **Zero Advertisements** and interruption-free workflow.

<x-mail::button :url="url('/')">
Launch ChatBot Pro Now
</x-mail::button>

If you have any questions about this receipt or your subscription, feel free to reply directly to this email.

Thanks,<br>
The {{ config('app.name', 'ChatBot') }} Team
</x-mail::message>
