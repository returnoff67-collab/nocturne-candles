<?php

namespace App\Filament\Pages;

use App\Models\ActivityLog;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Настройки и реквизиты';

    protected static ?string $title = 'Настройки магазина и реквизиты компании';

    protected string $view = 'filament.pages.settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $all = Setting::allCached();
        $all['online_payment_enabled'] = (bool) ($all['online_payment_enabled'] ?? false);
        $this->form->fill($all);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Реквизиты компании (единый источник)')->columns(2)->schema([
                    TextInput::make('brand_name')->label('Название бренда')->required(),
                    TextInput::make('domain')->label('Домен')->required(),
                    TextInput::make('legal_name')->label('Юридическое название')->required(),
                    TextInput::make('unp_inn')->label('Налоговый номер (VAT ID)')->required(),
                    TextInput::make('oked')->label('Код деятельности (NACE / OKED)'),
                    TextInput::make('legal_address')->label('Юридический адрес')->required(),
                    TextInput::make('postal_address')->label('Почтовый адрес'),
                    TextInput::make('registration_info')->label('Регистрационные данные'),
                    TextInput::make('trade_register_info')->label('Торговый реестр'),
                    TextInput::make('complaint_book_info')->label('Книга отзывов и жалоб'),
                    TextInput::make('iban')->label('IBAN'),
                    TextInput::make('bank_name')->label('Банк'),
                    TextInput::make('bic')->label('BIC / SWIFT'),
                    TextInput::make('director_name')->label('Руководитель'),
                    TextInput::make('accountant_name')->label('Главный бухгалтер'),
                ]),
                Section::make('Контакты и почта')->columns(2)->schema([
                    TextInput::make('phone')->label('Телефон'),
                    TextInput::make('working_hours')->label('Режим работы'),
                    TextInput::make('email_sales')->label('E-mail отдела продаж')->email(),
                    TextInput::make('email_info')->label('Общий e-mail')->email(),
                    TextInput::make('email_orders')->label('E-mail для заказов')->email(),
                    TextInput::make('email_noreply')->label('Системный e-mail (noreply)')->email(),
                ]),
                Section::make('Коммерция, НДС и опт')->columns(3)->schema([
                    TextInput::make('currency')->label('Валюта')->default('EUR'),
                    Select::make('site_default_locale')
                        ->label('Язык публичного сайта')
                        ->options(['en' => 'English (по умолчанию)', 'ru' => 'Русский'])
                        ->default('en')
                        ->required(),
                    TextInput::make('vat_mode')->label('Режим НДС')->helperText('included, excluded или none'),
                    TextInput::make('vat_rate')->label('Ставка НДС (%)')->numeric(),
                    TextInput::make('min_wholesale_amount')->label('Мин. сумма опта')->numeric(),
                    TextInput::make('large_order_threshold')->label('Порог крупного заказа')->numeric(),
                    TextInput::make('free_shipping_wholesale_threshold')->label('Порог бесплатной доставки')->numeric(),
                    TextInput::make('post_max_parcel_weight_kg')->label('Макс. вес почтовой посылки (кг)')->numeric()->default(29),
                    TextInput::make('order_prefix')->label('Префикс заказов'),
                    TextInput::make('invoice_prefix')->label('Префикс счетов'),
                    TextInput::make('invoice_payment_days')->label('Срок оплаты счёта (дней)')->numeric(),
                    TextInput::make('auto_complete_days')->label('Автозавершение (дней)')->numeric(),
                    Toggle::make('online_payment_enabled')->label('Онлайн-оплата картой включена'),
                ]),
                Section::make('SEO и аналитика')->schema([
                    TextInput::make('seo_title_template')->label('Шаблон SEO Title'),
                    TextInput::make('seo_description_template')->label('Шаблон SEO Description'),
                    Textarea::make('analytics_head')->label('Скрипты аналитики (head)')->rows(3),
                    Textarea::make('yandex_map_embed')->label('Код карты (embed)')->rows(3),
                ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach ($state as $key => $value) {
            Setting::set($key, is_bool($value) ? ($value ? '1' : '0') : $value);
        }

        ActivityLog::record('settings.updated', null, 'Обновлены настройки магазина');
        Notification::make()->title('Настройки успешно сохранены')->success()->send();
    }
}
