<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Models\Lead;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('type')->badge(),
            TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                Lead::STATUS_NEW => 'warning',
                Lead::STATUS_IN_PROGRESS => 'info',
                Lead::STATUS_CLOSED => 'success',
                default => 'gray',
            }),
            TextColumn::make('company')->searchable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('created_at')->dateTime('d.m.Y H:i')->sortable(),
        ])->filters([
            SelectFilter::make('status')->options([Lead::STATUS_NEW => 'New', Lead::STATUS_IN_PROGRESS => 'In progress', Lead::STATUS_CLOSED => 'Closed']),
            SelectFilter::make('type')->options(['wholesale' => 'Wholesale', 'hotel' => 'Hotel', 'contact' => 'Contact']),
        ])->recordActions([EditAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
