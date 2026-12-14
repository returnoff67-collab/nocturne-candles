<?php

namespace App\Filament\Pages;

use App\Exports\WholesalePriceListExport;
use App\Imports\CatalogImport;
use App\Models\ProductVariant;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

class CatalogImportExportPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static ?string $navigationLabel = 'Импорт и экспорт';

    protected static ?string $title = 'Импорт и экспорт каталога (XLSX и ZIP фото)';

    protected string $view = 'filament.pages.catalog-import-export-page';

    public ?array $data = [];
    public array $previewRows = [];
    public array $importErrors = [];

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            FileUpload::make('xlsx_file')
                ->label('Файл каталога XLSX / CSV')
                ->disk('local')
                ->directory('private/imports')
                ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv', 'application/vnd.ms-excel']),
            FileUpload::make('zip_file')
                ->label('ZIP-архив фотографий товаров (имена файлов: sku_1.jpg, sku_2.jpg)')
                ->disk('local')
                ->directory('private/imports')
                ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed']),
        ]);
    }

    public function previewXlsx(): void
    {
        $path = $this->data['xlsx_file'] ?? null;
        if (! $path) {
            Notification::make()->title('Сначала загрузите файл XLSX/CSV')->danger()->send();
            return;
        }

        $import = new CatalogImport(dryRun: true);
        Excel::import($import, Storage::disk('local')->path($path));
        $this->previewRows = array_slice($import->previewRows, 0, 50);
        $this->importErrors = $import->errors;
    }

    public function applyXlsx(): void
    {
        $path = $this->data['xlsx_file'] ?? null;
        if (! $path) {
            Notification::make()->title('Сначала загрузите файл XLSX/CSV')->danger()->send();
            return;
        }

        $import = new CatalogImport(dryRun: false);
        Excel::import($import, Storage::disk('local')->path($path));
        $this->previewRows = [];
        $this->importErrors = $import->errors;

        Notification::make()
            ->title("Импорт завершён: создано {$import->createdCount}, обновлено {$import->updatedCount}")
            ->success()
            ->send();
    }

    public function importZip(): void
    {
        $path = $this->data['zip_file'] ?? null;
        if (! $path) {
            Notification::make()->title('Сначала загрузите ZIP-архив')->danger()->send();
            return;
        }

        $fullPath = Storage::disk('local')->path($path);
        $zip = new ZipArchive;
        if ($zip->open($fullPath) !== true) {
            Notification::make()->title('Не удалось открыть ZIP-архив')->danger()->send();
            return;
        }

        $extractDir = storage_path('app/private/imports/unzipped_' . time());
        @mkdir($extractDir, 0775, true);
        $zip->extractTo($extractDir);
        $zip->close();

        $attached = 0;
        foreach (glob($extractDir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
            $base = pathinfo($file, PATHINFO_FILENAME);
            $sku = preg_replace('/_\d+$/', '', $base);
            $variant = ProductVariant::where('sku', $sku)->with('product')->first();
            if ($variant?->product) {
                $variant->product->addMedia($file)->preservingOriginal()->toMediaCollection('gallery');
                $attached++;
            }
        }

        Notification::make()->title("Привязано {$attached} фотографий товаров")->success()->send();
    }

    public function exportXlsx()
    {
        return Excel::download(new WholesalePriceListExport(null), 'catalog-export-' . now()->format('Y-m-d') . '.xlsx');
    }
}
