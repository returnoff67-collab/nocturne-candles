<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')->options(['person' => 'Individual', 'company' => 'Legal Entity'])->required(),
            Select::make('role')->options([
                User::ROLE_CLIENT => 'Client',
                User::ROLE_MANAGER => 'Manager',
                User::ROLE_CONTENT_MANAGER => 'Content Manager',
                User::ROLE_ADMIN => 'Administrator',
            ])->required(),
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('phone'),
            Select::make('price_group_id')->relationship('priceGroup', 'name')->preload(),
            TextInput::make('password')
                ->password()
                ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null)
                ->dehydrated(fn (?string $state) => filled($state))
                ->required(fn (string $operation) => $operation === 'create'),
            Toggle::make('is_blocked'),
        ]);
    }
}
