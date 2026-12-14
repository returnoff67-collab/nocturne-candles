<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Select::make('parent_id')->relationship('parent', 'name')->preload(),
            TextInput::make('sort')->numeric()->default(0),
            Toggle::make('is_active')->default(true),
            FileUpload::make('image')->disk('public')->directory('categories')->image(),
            Textarea::make('description')->columnSpanFull(),
            TextInput::make('seo_title'),
            TextInput::make('seo_description'),
        ]);
    }
}
