<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('section')->options([
                'Order' => 'Order',
                'Payment' => 'Payment',
                'Delivery' => 'Delivery',
                'Wholesale' => 'Wholesale',
                'Candle care' => 'Candle care',
            ])->required(),
            TextInput::make('question')->required()->columnSpanFull(),
            Textarea::make('answer')->required()->columnSpanFull(),
            TextInput::make('sort')->numeric()->default(0),
            Toggle::make('is_active')->default(true),
        ]);
    }
}
