<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Order Overview')->columns(3)->schema([
                TextInput::make('number')->disabled(),
                Select::make('status')->options(Order::STATUS_LABELS)->disabled(),
                TextInput::make('total')->suffix('EUR')->disabled(),
                TextInput::make('contact_name')->required(),
                TextInput::make('contact_phone'),
                Select::make('manager_id')->relationship('manager', 'name')->searchable()->preload(),
            ]),
            Section::make('Delivery & Payment')->columns(2)->schema([
                TextInput::make('delivery_method'),
                TextInput::make('delivery_address'),
                DatePicker::make('desired_delivery_date'),
                TextInput::make('payment_method'),
                TextInput::make('carrier'),
                TextInput::make('tracking_number'),
                TextInput::make('waybill_number'),
                TextInput::make('paid_amount')->numeric(),
                Textarea::make('comment')->columnSpanFull(),
                Textarea::make('internal_notes')->label('Internal Notes (hidden from client)')->columnSpanFull(),
            ]),
            Section::make('Order Items')->schema([
                Repeater::make('items')
                    ->relationship()
                    ->columns(5)
                    ->schema([
                        TextInput::make('sku')->required(),
                        TextInput::make('name')->required(),
                        TextInput::make('qty')->numeric()->required(),
                        TextInput::make('unit_price')->numeric()->required(),
                        TextInput::make('total')->numeric()->required(),
                    ]),
            ]),
        ]);
    }
}
