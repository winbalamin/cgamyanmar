<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /** Switch the public site language and return to the previous page. */
    public function switch(Request $request, string $locale)
    {
        abort_unless(array_key_exists($locale, config('cga.locales')), 404);

        $request->session()->put('locale', $locale);

        return redirect()
            ->back(fallback: route('home'))
            ->withCookie(cookie()->forever('cga_locale', $locale));
    }
}
