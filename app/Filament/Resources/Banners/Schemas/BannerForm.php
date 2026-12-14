<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->columnSpanFull(),
            Textarea::make('subtitle')->columnSpanFull(),
            TextInput::make('button_text'),
            TextInput::make('button_url'),
            TextInput::make('secondary_button_text'),
            TextInput::make('secondary_button_url'),
            FileUpload::make('desktop_image')->disk('public')->directory('banners')->image(),
            FileUpload::make('mobile_image')->disk('public')->directory('banners')->image(),
            TextInput::make('sort')->numeric()->default(0),
            Toggle::make('is_active')->default(true),
            DateTimePicker::make('starts_at'),
            DateTimePicker::make('ends_at'),
        ]);
    }
}
