<?php

namespace App\Filament\Resources\PriceGroups\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PriceGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable(),
            TextColumn::make('discount_percent')->suffix('%')->sortable(),
            IconColumn::make('is_default')->boolean(),
        ])->recordActions([EditAction::make()]);
    }
}
