<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locales = array_keys(config('pontos.locales'));
        $loc = $request->query('lang') ?: session('locale') ?: $request->user()?->locale;
        if (! in_array($loc, $locales, true)) {
            $loc = config('pontos.default_locale');
        }
        if ($request->query('lang') && in_array($request->query('lang'), $locales, true)) {
            session(['locale' => $request->query('lang')]);
        }
        app()->setLocale($loc);

        return $next($request);
    }
}
