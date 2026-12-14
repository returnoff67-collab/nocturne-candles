<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->relationship('user', 'email')->searchable()->required(),
            TextInput::make('legal_name')->required(),
            TextInput::make('unp_inn')->label('Tax ID (UNP/INN)')->required(),
            TextInput::make('legal_address')->required(),
            TextInput::make('postal_address'),
            TextInput::make('iban')->required(),
            TextInput::make('bank_name')->required(),
            TextInput::make('bic')->required(),
            TextInput::make('contact_position'),
            Toggle::make('is_verified'),
        ]);
    }
}
