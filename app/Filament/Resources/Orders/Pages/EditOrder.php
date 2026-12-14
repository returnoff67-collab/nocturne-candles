<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\InvoiceService;
use App\Services\OrderService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_and_send_invoice')
                ->label('Generate & Send Invoice')
                ->color('primary')
                ->visible(fn (Order $record) => ! $record->activeInvoice()->exists())
                ->action(function (Order $record, InvoiceService $invoiceService) {
                    $invoice = $invoiceService->generate($record, auth()->user());
                    $invoiceService->sendToClient($invoice);
                    Notification::make()->title("Invoice {$invoice->number} generated and sent")->success()->send();
                    $this->refreshFormData(['status', 'payment_due_at']);
                }),

            Action::make('download_invoice')
                ->label('Download Invoice PDF')
                ->color('gray')
                ->visible(fn (Order $record) => $record->activeInvoice()->exists())
                ->action(function (Order $record) {
                    $invoice = $record->activeInvoice()->firstOrFail();
                    return Storage::disk('local')->download($invoice->pdf_path, "{$invoice->number}.pdf");
                }),

            Action::make('cancel_reissue_invoice')
                ->label('Cancel & Reissue Invoice')
                ->color('warning')
                ->visible(fn (Order $record) => $record->activeInvoice()->exists())
                ->form([
                    Textarea::make('reason')->label('Cancellation reason')->required(),
                ])
                ->action(function (Order $record, array $data, InvoiceService $invoiceService) {
                    $old = $record->activeInvoice()->firstOrFail();
                    $new = $invoiceService->cancelAndReissue($old, $data['reason'], auth()->user());
                    $invoiceService->sendToClient($new);
                    Notification::make()->title("Cancelled {$old->number}; issued {$new->number}")->success()->send();
                }),

            Action::make('record_payment')
                ->label('Record Payment')
                ->color('success')
                ->form([
                    TextInput::make('amount')->numeric()->required()->default(fn (Order $record) => max(0, (float) $record->total - (float) $record->paid_amount)),
                    TextInput::make('method')->default('bank_transfer')->required(),
                    FileUpload::make('document_path')->disk('local')->directory('private/payments'),
                    Textarea::make('notes'),
                ])
                ->action(function (Order $record, array $data, OrderService $orderService) {
                    $orderService->recordPayment($record, (float) $data['amount'], $data['method'], $data['document_path'] ?? null, auth()->user(), $data['notes'] ?? null);
                    Notification::make()->title('Payment recorded')->success()->send();
                    $this->refreshFormData(['status', 'paid_amount']);
                }),

            Action::make('ship_order')
                ->label('Mark Shipped')
                ->color('info')
                ->form([
                    TextInput::make('carrier')->required(),
                    TextInput::make('tracking_number')->required(),
                    TextInput::make('waybill_number'),
                ])
                ->action(function (Order $record, array $data, OrderService $orderService) {
                    $orderService->changeStatus($record, Order::STATUS_SHIPPED, auth()->user(), 'Order shipped', $data);
                    Notification::make()->title('Order marked as shipped')->success()->send();
                    $this->refreshFormData(['status', 'carrier', 'tracking_number', 'waybill_number']);
                }),

            Action::make('mark_completed')
                ->label('Complete')
                ->color('success')
                ->action(function (Order $record, OrderService $orderService) {
                    $orderService->changeStatus($record, Order::STATUS_COMPLETED, auth()->user(), 'Completed by manager');
                    Notification::make()->title('Order completed')->success()->send();
                    $this->refreshFormData(['status']);
                }),

            DeleteAction::make(),
        ];
    }
}
