<?php

namespace App\Mail;

use App\Models\Lead;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LeadNotificationMail extends BrandedMailable
{
    public function __construct(public Lead $lead, public bool $forManager = false)
    {
    }

    public function envelope(): Envelope
    {
        $subject = $this->forManager
            ? "New {$this->lead->type} request from {$this->lead->name}"
            : "We received your request — " . Setting::get('brand_name', '[BRAND]');

        return $this->brandedEnvelope($subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lead-notification',
            text: 'emails.lead-notification-text',
            with: [
                'lead' => $this->lead,
                'forManager' => $this->forManager,
                'company' => Setting::companyDetails(),
            ],
        );
    }
}
