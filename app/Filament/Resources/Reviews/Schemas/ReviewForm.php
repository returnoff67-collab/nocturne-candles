<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('author_name')->required(),
            TextInput::make('author_company'),
            TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->default(5)->required(),
            Textarea::make('content')->required()->columnSpanFull(),
            Toggle::make('is_approved')->default(false),
            TextInput::make('sort')->numeric()->default(0),
        ]);
    }
}
