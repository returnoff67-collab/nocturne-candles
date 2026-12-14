<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('get') && Schema::hasTable('redirects')) {
            $path = '/' . ltrim($request->path(), '/');
            $redirect = Redirect::where('from_path', $path)->first();
            if ($redirect) {
                return redirect($redirect->to_path, $redirect->status_code ?: 301);
            }
        }

        return $next($request);
    }
}
