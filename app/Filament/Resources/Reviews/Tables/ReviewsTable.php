<?php

namespace App\Filament\Resources\Reviews\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('author_name')->searchable(),
            TextColumn::make('author_company'),
            TextColumn::make('rating'),
            IconColumn::make('is_approved')->boolean()->label('Approved'),
        ])->recordActions([EditAction::make()])->toolbarActions([DeleteBulkAction::make()]);
    }
}
