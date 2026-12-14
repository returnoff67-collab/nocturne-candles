<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort')->columns([
            TextColumn::make('section')->badge()->sortable(),
            TextColumn::make('question')->searchable()->limit(60),
            IconColumn::make('is_active')->boolean(),
        ])->recordActions([EditAction::make()])->toolbarActions([DeleteBulkAction::make()]);
    }
}
