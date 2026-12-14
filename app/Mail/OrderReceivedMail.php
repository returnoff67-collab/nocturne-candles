<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderReceivedMail extends BrandedMailable
{
    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("Order {$this->order->number} received — " . Setting::get('brand_name', '[BRAND]'));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-received',
            text: 'emails.order-received-text',
            with: ['order' => $this->order, 'company' => Setting::companyDetails()],
        );
    }
}
