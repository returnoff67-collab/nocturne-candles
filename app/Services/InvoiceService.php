<?php

namespace App\Services;

use App\Mail\InvoiceIssuedMail;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function generate(Order $order, ?User $actor = null, ?string $basis = null): Invoice
    {
        return DB::transaction(function () use ($order, $actor, $basis) {
            $order->loadMissing(['items', 'user', 'company']);

            $number = $this->nextInvoiceNumber();
            $version = ((int) $order->invoices()->max('version')) + 1;
            $paymentDays = max(1, (int) Setting::get('invoice_payment_days', 5));
            $issuedAt = now();
            $dueAt = now()->addWeekdays($paymentDays);

            $domain = Setting::get('domain', '[domain].com');
            $basisText = $basis ?: ($order->customer_type === 'company'
                ? "Supply contract / Public offer published at {$domain}/legal/wholesale-terms"
                : "Public offer published at {$domain}/legal/offer");

            $invoice = Invoice::create([
                'order_id' => $order->id,
                'number' => $number,
                'version' => $version,
                'issued_at' => $issuedAt,
                'due_at' => $dueAt,
                'status' => Invoice::STATUS_ACTIVE,
                'pdf_path' => "invoices/{$number}.pdf",
                'basis' => $basisText,
            ]);

            $this->renderPdfToStorage($order, $invoice);

            $this->orderService->changeStatus(
                $order,
                Order::STATUS_INVOICE_ISSUED,
                $actor,
                "Invoice {$number} generated",
                ['payment_due_at' => $dueAt]
            );

            ActivityLog::record('invoice.generated', $invoice, "Invoice {$number} generated for {$order->number}");

            return $invoice;
        });
    }

    public function sendToClient(Invoice $invoice): void
    {
        $order = $invoice->order()->with(['user', 'items', 'company'])->firstOrFail();

        if (! Storage::disk('local')->exists($invoice->pdf_path)) {
            $this->renderPdfToStorage($order, $invoice);
        }

        if ($order->user?->email) {
            Mail::to($order->user->email)->queue(new InvoiceIssuedMail($order, $invoice));
            $invoice->update(['sent_at' => now()]);
            ActivityLog::record('invoice.sent', $invoice, "Invoice {$invoice->number} sent to {$order->user->email}");
        }
    }

    public function cancelAndReissue(Invoice $oldInvoice, string $reason, ?User $actor = null): Invoice
    {
        return DB::transaction(function () use ($oldInvoice, $reason, $actor) {
            $oldInvoice->update([
                'status' => Invoice::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancelled_reason' => $reason,
            ]);

            ActivityLog::record('invoice.cancelled', $oldInvoice, "Invoice {$oldInvoice->number} cancelled: {$reason}");

            return $this->generate($oldInvoice->order, $actor, $oldInvoice->basis);
        });
    }

    public function generatePreliminaryCartPdf(array $cartSummary)
    {
        $company = Setting::companyDetails();
        $amountInWords = AmountInWords::format((float) $cartSummary['total'], $cartSummary['currency']);

        return Pdf::loadView('pdf.preliminary-cart', [
            'summary' => $cartSummary,
            'company' => $company,
            'amountInWords' => $amountInWords,
            'generatedAt' => now(),
        ]);
    }

    public function generateCompanyCardPdf()
    {
        return Pdf::loadView('pdf.company-card', [
            'company' => Setting::companyDetails(),
            'generatedAt' => now(),
        ]);
    }

    private function renderPdfToStorage(Order $order, Invoice $invoice): void
    {
        $company = Setting::companyDetails();
        $amountInWords = AmountInWords::format((float) $order->total, $order->currency);

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'invoice' => $invoice,
            'company' => $company,
            'amountInWords' => $amountInWords,
        ]);

        Storage::disk('local')->makeDirectory('invoices');
        Storage::disk('local')->put($invoice->pdf_path, $pdf->output());
    }

    private function nextInvoiceNumber(): string
    {
        $prefix = Setting::get('invoice_prefix', 'INV');
        $year = now()->format('Y');
        $pattern = "{$prefix}-{$year}-%";

        $last = Invoice::where('number', 'like', $pattern)->orderByDesc('id')->value('number');
        $seq = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return sprintf('%s-%s-%05d', $prefix, $year, $seq);
    }
}
