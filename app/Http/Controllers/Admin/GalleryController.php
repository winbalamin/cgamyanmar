<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => Gallery::withCount('photos')->orderByDesc('event_date')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.form', [
            'gallery' => new Gallery(['is_published' => true]),
        ]);
    }

    public function store(Request $request)
    {
        $gallery = Gallery::create($this->validated($request));
        $this->storeUploads($request, $gallery);

        return redirect()->route('admin.galleries.edit', $gallery)->with('status', 'Album created.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery->load('photos'),
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $gallery->update($this->validated($request));
        $this->storeUploads($request, $gallery);

        return back()->with('status', 'Album updated.');
    }

    public function destroy(Gallery $gallery)
    {
        foreach ($gallery->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('status', 'Album deleted.');
    }

    /** Delete a single photo from an album. */
    public function destroyPhoto(Gallery $gallery, GalleryPhoto $photo)
    {
        abort_unless($photo->gallery_id === $gallery->id, 404);

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('status', 'Photo removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title_my'       => ['required', 'string', 'max:190'],
            'title_en'       => ['nullable', 'string', 'max:190'],
            'event_date'     => ['nullable', 'date'],
            'description_my' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'sort_order'     => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published'   => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function storeUploads(Request $request, Gallery $gallery): void
    {
        $request->validate([
            'photos'   => ['nullable', 'array'],
            'photos.*' => ['image', 'max:8192'],
        ]);

        foreach ($request->file('photos', []) as $file) {
            $path = $file->store("galleries/{$gallery->id}", 'public');

            $gallery->photos()->create([
                'path'       => $path,
                'sort_order' => (int) $gallery->photos()->max('sort_order') + 1,
            ]);
        }
    }
}
