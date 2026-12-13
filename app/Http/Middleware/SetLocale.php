<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the public site locale from (in order) the session, the cookie,
 * then the configured default, and exposes it to views.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('cga.locales'));
        $default   = config('cga.default_locale');

        $locale = $request->session()->get('locale')
            ?? $request->cookie('cga_locale')
            ?? $default;

        if (! in_array($locale, $supported, true)) {
            $locale = $default;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
