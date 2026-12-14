<?php

namespace App\Filament\Resources\PriceTiers\Schemas;

use App\Models\PriceTier;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PriceTierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('scope')->options([
                PriceTier::SCOPE_GLOBAL => 'Global',
                PriceTier::SCOPE_CATEGORY => 'Category',
                PriceTier::SCOPE_PRODUCT => 'Product',
            ])->required(),
            TextInput::make('scope_id')->numeric()->helperText('Leave empty for Global scope'),
            TextInput::make('min_qty')->numeric()->required(),
            TextInput::make('discount_percent')->numeric()->suffix('%'),
            TextInput::make('fixed_price')->numeric()->suffix('EUR'),
        ]);
    }
}
