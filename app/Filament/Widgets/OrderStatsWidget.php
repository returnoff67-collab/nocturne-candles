<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Order;
use App\Models\Setting;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $currency = Setting::get('currency', 'EUR');
        $todayRevenue = Order::whereDate('created_at', today())->where('status', '!=', Order::STATUS_CANCELLED)->sum('total');
        $monthRevenue = Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('status', '!=', Order::STATUS_CANCELLED)->sum('total');

        $awaitingReview = Order::where('status', Order::STATUS_AWAITING_REVIEW)->count();
        $awaitingPayment = Order::whereIn('status', [Order::STATUS_INVOICE_ISSUED, Order::STATUS_PARTIALLY_PAID])->count();
        $overdue = Order::where('status', Order::STATUS_OVERDUE)->count();
        $newLeads = Lead::where('status', Lead::STATUS_NEW)->count();

        return [
            Stat::make('Выручка за сегодня', number_format((float) $todayRevenue, 2) . ' ' . $currency)
                ->description('За месяц: ' . number_format((float) $monthRevenue, 2) . ' ' . $currency),
            Stat::make('Ожидают проверки', $awaitingReview)
                ->color($awaitingReview > 0 ? 'warning' : 'success'),
            Stat::make('Ожидают оплаты', $awaitingPayment)
                ->color('info'),
            Stat::make('Просроченные счета', $overdue)
                ->color($overdue > 0 ? 'danger' : 'success'),
            Stat::make('Новые заявки', $newLeads)
                ->color($newLeads > 0 ? 'warning' : 'gray'),
        ];
    }
}
