<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Category;
use App\Models\Product;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('variants.sku')->label('SKUs')->searchable(),
                TextColumn::make('scent_family')->badge(),
                IconColumn::make('is_active')->boolean(),
                IconColumn::make('is_hit')->boolean()->label('Hit'),
                IconColumn::make('is_new')->boolean()->label('New'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('adjust_price_percent')
                        ->label('Change Retail Price by %')
                        ->form([
                            TextInput::make('percent')->numeric()->required()->helperText('Positive to increase (e.g. 10), negative to decrease (e.g. -5)'),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $factor = 1 + ((float) $data['percent'] / 100);
                            foreach ($records as $product) {
                                foreach ($product->variants as $variant) {
                                    $variant->update(['retail_price' => max(0.01, round((float) $variant->retail_price * $factor, 2))]);
                                }
                            }
                            Notification::make()->title('Prices updated')->success()->send();
                        }),
                    BulkAction::make('toggle_active')
                        ->label('Enable / Disable')
                        ->form([
                            Select::make('is_active')->options([1 => 'Enable', 0 => 'Disable'])->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['is_active' => (bool) $data['is_active']])),
                    BulkAction::make('move_category')
                        ->label('Move to Category')
                        ->form([
                            Select::make('category_id')->options(Category::pluck('name', 'id'))->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each(fn (Product $p) => $p->categories()->syncWithoutDetaching([$data['category_id']]))),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
