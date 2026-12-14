<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

abstract class BrandedMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected function brandedEnvelope(string $subject, ?string $replyTo = null): Envelope
    {
        $details = Setting::companyDetails();
        $fromAddress = filter_var($details['email_noreply'], FILTER_VALIDATE_EMAIL)
            ? $details['email_noreply']
            : config('mail.from.address', 'noreply@example.com');
        $replyAddress = $replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)
            ? $replyTo
            : (filter_var($details['email_sales'], FILTER_VALIDATE_EMAIL) ? $details['email_sales'] : $fromAddress);

        return new Envelope(
            from: new Address($fromAddress, $details['brand_name']),
            replyTo: [new Address($replyAddress, $details['brand_name'])],
            subject: $subject,
        );
    }
}
