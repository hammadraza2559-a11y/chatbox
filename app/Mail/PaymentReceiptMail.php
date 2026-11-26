<?php

namespace App\Mail;

use App\Models\SubscriptionOrder;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public SubscriptionOrder $order) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your ChatBot Pro Payment Receipt (#'.$this->order->id.')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $paidAt = $this->order->paid_at;
        $formattedPaidAt = $paidAt instanceof \DateTimeInterface
            ? $paidAt->format('M d, Y h:i A')
            : (is_string($paidAt) && $paidAt !== '' ? Carbon::parse($paidAt)->format('M d, Y h:i A') : now()->format('M d, Y h:i A'));

        return new Content(
            markdown: 'emails.payment-receipt',
            with: [
                'order' => $this->order,
                'planName' => ucfirst($this->order->plan).' Plan',
                'amountFormatted' => '$'.number_format($this->order->amount_cents / 100, 2).' '.$this->order->currency,
                'methodFormatted' => $this->order->payment_method === 'card' ? 'Credit / Debit Card' : 'PayPal',
                'formattedPaidAt' => $formattedPaidAt,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
