<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General')->columns(2)->schema([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('categories')->relationship('categories', 'name')->multiple()->preload()->required(),
                Select::make('collection_id')->relationship('collection', 'name')->preload(),
                TextInput::make('scent_family')->placeholder('floral, woody, citrus, gourmand, fresh'),
                TextInput::make('wax_type')->placeholder('soy, coconut, beeswax'),
                TextInput::make('wick_type')->placeholder('cotton, wood'),
                TextInput::make('container_type')->placeholder('glass, ceramic, concrete, tin'),
                TextInput::make('country'),
                TextInput::make('manufacturer'),
                Toggle::make('is_active')->default(true),
                Toggle::make('is_hit')->label('Bestseller'),
                Toggle::make('is_new')->label('New arrival'),
            ]),
            Section::make('Scent Notes & Description')->columns(3)->schema([
                TextInput::make('notes_top'),
                TextInput::make('notes_heart'),
                TextInput::make('notes_base'),
                RichEditor::make('description')->columnSpanFull(),
                Textarea::make('safety_text')->columnSpanFull(),
            ]),
            Section::make('SKUs / Variants')->schema([
                Repeater::make('variants')
                    ->relationship()
                    ->columns(4)
                    ->schema([
                        TextInput::make('sku')->required(),
                        TextInput::make('name')->placeholder('200g / Dusty Rose'),
                        TextInput::make('retail_price')->numeric()->required()->suffix('EUR'),
                        TextInput::make('stock')->numeric()->default(0)->required(),
                        TextInput::make('pack_qty')->numeric()->default(1)->required(),
                        TextInput::make('min_wholesale_qty')->numeric()->default(12)->required(),
                        TextInput::make('weight_gross')->numeric()->default(0)->suffix('g'),
                        Toggle::make('is_active')->default(true),
                    ]),
            ]),
            Section::make('SEO')->columns(2)->schema([
                TextInput::make('seo_title'),
                TextInput::make('seo_description'),
            ]),
        ]);
    }
}
