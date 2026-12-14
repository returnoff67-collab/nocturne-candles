<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

class InvoiceIssuedMail extends BrandedMailable
{
    public function __construct(public Order $order, public Invoice $invoice)
    {
    }

    public function envelope(): Envelope
    {
        return $this->brandedEnvelope("Invoice {$this->invoice->number} for order {$this->order->number}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-issued',
            text: 'emails.invoice-issued-text',
            with: [
                'order' => $this->order,
                'invoice' => $this->invoice,
                'company' => Setting::companyDetails(),
            ],
        );
    }

    public function attachments(): array
    {
        if ($this->invoice->pdf_path && Storage::disk('local')->exists($this->invoice->pdf_path)) {
            return [
                Attachment::fromStorageDisk('local', $this->invoice->pdf_path)
                    ->as("{$this->invoice->number}.pdf")
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
