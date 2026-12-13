<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::orderBy('sort_order')->orderBy('title_my')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['is_published' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        Page::create($this->validated($request));

        return redirect()->route('admin.pages.index')->with('status', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->validated($request, $page));

        return redirect()->route('admin.pages.index')->with('status', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return back()->with('status', 'Page deleted.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $data = $request->validate([
            'title_my'         => ['required', 'string', 'max:255'],
            'title_en'         => ['nullable', 'string', 'max:255'],
            'slug'             => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'body_my'          => ['nullable', 'string'],
            'body_en'          => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order'       => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published'     => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (blank($data['slug'] ?? null)) {
            $base = Str::slug($data['title_en'] ?: $data['title_my']);
            $base = $base !== '' ? $base : 'page';
            $slug = $base;
            $i = 1;
            while (Page::where('slug', $slug)->when($page, fn ($q) => $q->whereKeyNot($page->id))->exists()) {
                $slug = $base . '-' . ++$i;
            }
            $data['slug'] = $slug;
        }

        return $data;
    }
}
