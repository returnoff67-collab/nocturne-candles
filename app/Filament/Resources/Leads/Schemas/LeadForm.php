<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Models\Lead;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')->options(['wholesale' => 'Wholesale', 'hotel' => 'Hotel', 'contact' => 'Contact', 'quotation' => 'Quotation'])->required(),
            Select::make('status')->options([Lead::STATUS_NEW => 'New', Lead::STATUS_IN_PROGRESS => 'In progress', Lead::STATUS_CLOSED => 'Closed'])->required(),
            Select::make('assigned_to')->relationship('assignee', 'name')->preload(),
            TextInput::make('company'),
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone'),
            TextInput::make('business_type'),
            TextInput::make('volume'),
            TextInput::make('properties_count')->numeric(),
            TextInput::make('rooms_count')->numeric(),
            Textarea::make('message')->columnSpanFull(),
        ]);
    }
}
