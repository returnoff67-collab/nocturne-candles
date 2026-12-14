<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return [
            'Order Number',
            'Date',
            'Status',
            'Customer Type',
            'Contact Name',
            'E-mail',
            'Company',
            'Tax ID',
            'Total',
            'Currency',
            'Paid Amount',
            'Delivery Method',
            'Tracking Number',
        ];
    }

    public function collection()
    {
        return Order::with(['user', 'company'])->latest()->get()->map(fn (Order $o) => [
            $o->number,
            $o->created_at?->format('Y-m-d H:i'),
            $o->statusLabel(),
            $o->customer_type,
            $o->contact_name,
            $o->user?->email,
            $o->company?->legal_name,
            $o->company?->unp_inn,
            $o->total,
            $o->currency,
            $o->paid_amount,
            $o->delivery_method,
            $o->tracking_number,
        ]);
    }
}
