<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderChangedMail extends BrandedMailable
{
    public function __construct(public Order $order, public array $diff, public ?string $comment = null)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("Order {$this->order->number} updated");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-changed',
            text: 'emails.order-changed-text',
            with: [
                'order' => $this->order,
                'diff' => $this->diff,
                'comment' => $this->comment,
                'company' => Setting::companyDetails(),
            ],
        );
    }
}
