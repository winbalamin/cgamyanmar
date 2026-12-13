<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Any published static page, addressed by slug. */
    public function show(Page $page): View
    {
        abort_unless($page->is_published, 404);

        return view('public.pages.show', [
            'page'  => $page,
            'pages' => Page::published()->whereKeyNot($page->id)->orderBy('sort_order')->orderBy('title_my')->get(),
        ]);
    }
}
