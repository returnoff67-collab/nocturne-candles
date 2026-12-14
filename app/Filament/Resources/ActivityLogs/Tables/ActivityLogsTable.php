<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('created_at')->dateTime('d.m.Y H:i:s')->sortable(),
            TextColumn::make('user.email')->label('User')->searchable(),
            TextColumn::make('action')->badge()->searchable(),
            TextColumn::make('description')->searchable()->limit(80),
            TextColumn::make('ip_address'),
        ]);
    }
}
