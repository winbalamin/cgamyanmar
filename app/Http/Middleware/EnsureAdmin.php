<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Guards the admin panel with the single session flag set at login. */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('cga_admin')) {
            return redirect()->guest(route('admin.login'));
        }

        return $next($request);
    }
}
