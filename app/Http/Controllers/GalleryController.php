<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('public.gallery.index', [
            'galleries' => Gallery::published()
                ->with('photos')
                ->orderByDesc('event_date')
                ->paginate(9),
        ]);
    }

    public function show(Gallery $gallery): View
    {
        abort_unless($gallery->is_published, 404);

        return view('public.gallery.show', [
            'gallery' => $gallery->load('photos'),
        ]);
    }
}
