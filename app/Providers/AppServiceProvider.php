<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 60-minute email verification link expiration per Section 9.2
        Config::set('auth.verification.expire', 60);

        View::composer('*', function ($view) {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $shared = [
                'company' => Setting::companyDetails(),
                'currency' => Setting::get('currency', 'EUR'),
                'navCategories' => Category::where('is_active', true)->whereNull('parent_id')->orderBy('sort')->get(),
            ];

            $cartCount = 0;
            try {
                if (Schema::hasTable('carts') && app()->bound('request')) {
                    $cartCount = app(CartService::class)->current()->items->sum('qty');
                }
            } catch (\Throwable) {
                $cartCount = 0;
            }

            $view->with($shared + ['cartCount' => $cartCount]);
        });
    }
}
