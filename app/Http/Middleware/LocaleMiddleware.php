<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
    protected const AVAILABLE = ['en', 'ru'];

    public function handle(Request $request, Closure $next): Response
    {
        $adminPath = trim((string) env('ADMIN_PATH', 'manage-cnd-portal'), '/');
        if ($request->is($adminPath) || $request->is($adminPath . '/*')) {
            return $next($request);
        }

        $locale = Setting::get('site_default_locale', 'en') ?? 'en';
        if (! in_array($locale, self::AVAILABLE, true)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
