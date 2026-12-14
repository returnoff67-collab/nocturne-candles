<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value, 'group' => $group]
        );
        Cache::forget('site_settings_all');
    }

    public static function allCached(): array
    {
        return Cache::remember('site_settings_all', 3600, function () {
            return self::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function companyDetails(): array
    {
        return [
            'brand_name' => self::get('brand_name', '[BRAND]'),
            'domain' => self::get('domain', '[domain].com'),
            'legal_name' => self::get('legal_name', '[LEGAL ENTITY NAME]'),
            'unp_inn' => self::get('unp_inn', '[VAT / TAX ID]'),
            'oked' => self::get('oked', '[OKED]'),
            'legal_address' => self::get('legal_address', '[LEGAL ADDRESS]'),
            'postal_address' => self::get('postal_address', '[POSTAL ADDRESS]'),
            'registration_info' => self::get('registration_info', '[STATE REGISTRATION AUTHORITY, DATE, NUMBER]'),
            'trade_register_info' => self::get('trade_register_info', '[TRADE REGISTER NUMBER & DATE]'),
            'complaint_book_info' => self::get('complaint_book_info', '[COMPLAINT BOOK LOCATION & CONTACT]'),
            'iban' => self::get('iban', '[IBAN]'),
            'bank_name' => self::get('bank_name', '[BANK NAME]'),
            'bic' => self::get('bic', '[BIC]'),
            'phone' => self::get('phone', '[PHONE]'),
            'email_sales' => self::get('email_sales', 'sales@[domain].com'),
            'email_info' => self::get('email_info', 'info@[domain].com'),
            'email_orders' => self::get('email_orders', 'orders@[domain].com'),
            'email_noreply' => self::get('email_noreply', 'noreply@[domain].com'),
            'working_hours' => self::get('working_hours', 'Mon–Fri 09:00–18:00'),
            'director_name' => self::get('director_name', '[DIRECTOR NAME]'),
            'accountant_name' => self::get('accountant_name', '[ACCOUNTANT NAME]'),
            'signature_image' => self::get('signature_image', ''),
            'seal_image' => self::get('seal_image', ''),
        ];
    }
}
