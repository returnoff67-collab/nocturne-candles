<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap gap-3">
            <x-filament::button wire:click="exportXlsx" color="gray">Экспорт каталога (XLSX)</x-filament::button>
        </div>

        <div class="p-6 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 space-y-4">
            {{ $this->form }}
            <div class="flex flex-wrap gap-3 pt-2">
                <x-filament::button wire:click="previewXlsx" color="gray">Предпросмотр XLSX</x-filament::button>
                <x-filament::button wire:click="applyXlsx" color="primary">Применить импорт XLSX</x-filament::button>
                <x-filament::button wire:click="importZip" color="success">Импорт фото (ZIP)</x-filament::button>
            </div>
        </div>

        @if(!empty($importErrors))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
                <div class="font-semibold">Ошибки валидации:</div>
                @foreach($importErrors as $err)<div>{{ $err }}</div>@endforeach
            </div>
        @endif

        @if(!empty($previewRows))
            <div class="p-4 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 overflow-x-auto">
                <div class="font-semibold mb-3">Предпросмотр (первые {{ count($previewRows) }} строк)</div>
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b"><th class="py-2">Строка</th><th>Артикул (SKU)</th><th>Название</th><th>Цена (EUR)</th><th>Остаток</th><th>Действие</th></tr>
                    </thead>
                    <tbody>
                        @foreach($previewRows as $r)
                            <tr class="border-b">
                                <td class="py-1.5">{{ $r['row'] }}</td>
                                <td>{{ $r['sku'] }}</td>
                                <td>{{ $r['name'] }}</td>
                                <td>{{ $r['retail_price'] }}</td>
                                <td>{{ $r['stock'] }}</td>
                                <td class="uppercase text-xs font-semibold">{{ $r['action'] === 'create' ? 'Создать' : 'Обновить' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-filament-panels::page>
