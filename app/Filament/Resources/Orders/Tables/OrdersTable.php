<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Exports\OrdersExport;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')->searchable()->sortable()->weight('bold'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        Order::STATUS_AWAITING_REVIEW => 'warning',
                        Order::STATUS_OVERDUE, Order::STATUS_CANCELLED => 'danger',
                        Order::STATUS_PAID, Order::STATUS_COMPLETED => 'success',
                        default => 'info',
                    }),
                TextColumn::make('contact_name')->searchable(),
                TextColumn::make('user.email')->label('E-mail')->searchable(),
                TextColumn::make('company.legal_name')->label('Company')->searchable(),
                TextColumn::make('company.unp_inn')->label('Tax ID')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total')->money('EUR')->sortable(),
                TextColumn::make('created_at')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Order::STATUS_LABELS),
                SelectFilter::make('customer_type')->options(['person' => 'Individual', 'company' => 'Legal Entity']),
            ])
            ->headerActions([
                Action::make('export_xlsx')
                    ->label('Export XLSX')
                    ->action(fn () => Excel::download(new OrdersExport, 'orders-' . now()->format('Y-m-d') . '.xlsx')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
