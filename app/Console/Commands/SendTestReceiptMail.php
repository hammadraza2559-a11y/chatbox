<?php

namespace App\Console\Commands;

use App\Mail\PaymentReceiptMail;
use App\Models\SubscriptionOrder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestReceiptMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:send-receipt {email? : The recipient email address} {--plan=monthly : The subscription plan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test payment receipt email and verify mail configuration';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $recipient = $this->argument('email');
        if (empty($recipient)) {
            $latest = SubscriptionOrder::whereNotNull('customer_email')->latest()->first();
            $recipient = $latest?->customer_email ?? 'hammadraza2559@gmail.com';
        }

        $plan = (string) $this->option('plan');
        $prices = ['weekly' => 499, 'monthly' => 1499, 'yearly' => 14999];
        $amount = $prices[$plan] ?? 1499;

        $order = SubscriptionOrder::where('customer_email', $recipient)->latest()->first()
            ?? SubscriptionOrder::create([
                'plan' => $plan,
                'customer_name' => 'Hammad Raza',
                'customer_email' => $recipient,
                'amount_cents' => $amount,
                'currency' => 'USD',
                'status' => 'completed',
                'payment_method' => 'card',
                'payment_provider' => 'stripe',
                'gateway_reference' => 'ch_manual_test_'.bin2hex(random_bytes(6)),
                'paid_at' => now(),
            ]);

        $mailer = config('mail.default');
        $this->info("Current Mail Driver: <comment>{$mailer}</comment>");
        $this->info("Recipient: <comment>{$recipient}</comment>");

        if ($mailer === 'smtp') {
            $host = config('mail.mailers.smtp.host');
            $port = config('mail.mailers.smtp.port');
            $username = config('mail.mailers.smtp.username');
            $this->info("SMTP Host: <comment>{$host}:{$port}</comment> (User: {$username})");
        }

        try {
            Mail::to($recipient)->send(new PaymentReceiptMail($order));
            $this->info("✔ Mail sent successfully to {$recipient}!");

            if ($mailer === 'log') {
                $this->warn('NOTE: MAIL_MAILER is set to "log". The email was written to storage/logs/laravel.log instead of reaching an external inbox.');
                $this->line('To send real emails to your Gmail/inbox, configure SMTP credentials in .env.');
            }

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("✘ Failed to send mail: {$e->getMessage()}");

            return Command::FAILURE;
        }
    }
}
