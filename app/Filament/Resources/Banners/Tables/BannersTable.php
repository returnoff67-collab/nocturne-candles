<?php

namespace App\Filament\Resources\Banners\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort')->columns([
            TextColumn::make('title')->searchable(),
            TextColumn::make('sort')->sortable(),
            IconColumn::make('is_active')->boolean(),
        ])->recordActions([EditAction::make()])->toolbarActions([DeleteBulkAction::make()]);
    }
}
