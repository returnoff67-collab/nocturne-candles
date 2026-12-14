<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

class OverdueInvoicesManagerMail extends BrandedMailable
{
    public function __construct(public Collection $orders)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("Overdue invoices alert ({$this->orders->count()})");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.overdue-manager',
            text: 'emails.overdue-manager-text',
            with: ['orders' => $this->orders, 'company' => Setting::companyDetails()],
        );
    }
}
