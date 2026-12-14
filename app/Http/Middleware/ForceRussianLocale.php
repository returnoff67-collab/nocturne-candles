<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Forces the Russian locale for the Filament admin panel so that the
 * entire admin interface is displayed in Russian.
 */
class ForceRussianLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminPath = trim((string) env('ADMIN_PATH', 'manage-cnd-portal'), '/');
        $referer = (string) $request->header('Referer', '');

        if (
            $request->is($adminPath)
            || $request->is($adminPath . '/*')
            || str_contains($referer, '/' . $adminPath)
        ) {
            App::setLocale('ru');
            Carbon::setLocale('ru');
        }

        return $next($request);
    }
}
