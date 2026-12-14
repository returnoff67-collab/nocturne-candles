<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderStatusMail extends BrandedMailable
{
    public function __construct(
        public Order $order,
        public string $eventType, // clarification, payment_received, shipped, completed, cancelled, payment_reminder
        public ?string $note = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $subjects = [
            'clarification' => "Clarification needed for order {$this->order->number}",
            'payment_received' => "Payment received for order {$this->order->number}",
            'shipped' => "Order {$this->order->number} has been shipped",
            'completed' => "Order {$this->order->number} completed — share your feedback",
            'cancelled' => "Order {$this->order->number} cancelled",
            'payment_reminder' => "Payment reminder for order {$this->order->number}",
        ];

        return $this->brandedEnvelope($subjects[$this->eventType] ?? "Order {$this->order->number} update");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
            text: 'emails.order-status-text',
            with: [
                'order' => $this->order,
                'eventType' => $this->eventType,
                'note' => $this->note,
                'company' => Setting::companyDetails(),
            ],
        );
    }
}
