<?php

namespace App\Filament\Resources\PriceTiers\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PriceTiersTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('min_qty')->columns([
            TextColumn::make('scope')->badge(),
            TextColumn::make('scope_id'),
            TextColumn::make('min_qty')->sortable(),
            TextColumn::make('discount_percent')->suffix('%'),
            TextColumn::make('fixed_price')->money('EUR'),
        ])->recordActions([EditAction::make()])->toolbarActions([DeleteBulkAction::make()]);
    }
}
