<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewOrderMail extends BrandedMailable
{
    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("New order {$this->order->number} ({$this->order->total} {$this->order->currency})");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-order',
            text: 'emails.new-order-text',
            with: ['order' => $this->order, 'company' => Setting::companyDetails()],
        );
    }
}
