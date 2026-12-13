@extends('layouts.admin')

@php($editing = $gallery->exists)

@section('title', $editing ? 'Edit album' : 'New album')
@section('heading', $editing ? 'Edit album' : 'New album')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    <form method="POST"
          action="{{ $editing ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <section class="rounded-xl border border-stone-200 bg-white p-5">
            <h2 class="mb-4 text-sm font-semibold text-stone-900">Album details</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'required' => true, 'value' => $gallery->title_my])
                @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $gallery->title_en])
                @include('partials.field', ['name' => 'event_date', 'label' => 'Event date', 'type' => 'date',
                    'value' => $gallery->event_date?->format('Y-m-d')])
                @include('partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $gallery->sort_order ?? 0])
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @include('partials.field', ['name' => 'description_my', 'label' => 'Description (Burmese)', 'type' => 'textarea', 'value' => $gallery->description_my])
                @include('partials.field', ['name' => 'description_en', 'label' => 'Description (English)', 'type' => 'textarea', 'value' => $gallery->description_en])
            </div>
        </section>

        <section class="rounded-xl border border-stone-200 bg-white p-5">
            <h2 class="mb-1 text-sm font-semibold text-stone-900">Add photos</h2>
            <p class="mb-4 text-xs text-stone-500">JPEG, PNG or WebP. Up to 8 MB each — you can select several at once.</p>

            <input type="file" name="photos[]" multiple accept="image/*"
                   class="block w-full cursor-pointer rounded-lg border border-stone-300 bg-white text-sm text-stone-600
                          file:mr-3 file:cursor-pointer file:border-0 file:bg-stone-100 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-stone-700 hover:file:bg-stone-200">
            @error('photos.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </section>

        <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
            <label class="flex cursor-pointer items-center gap-3">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $gallery->is_published))
                       class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
                <span class="text-sm text-stone-700">Published on the public site</span>
            </label>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.galleries.index') }}"
                   class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                    {{ $editing ? 'Save changes' : 'Create album' }}
                </button>
            </div>
        </section>
    </form>

    @if ($editing)
        <section class="rounded-xl border border-stone-200 bg-white p-5">
            <h2 class="mb-4 text-sm font-semibold text-stone-900">
                Photos <span class="font-normal text-stone-500">({{ $gallery->photos->count() }})</span>
            </h2>

            @if ($gallery->photos->isEmpty())
                <p class="rounded-lg border border-dashed border-stone-300 px-4 py-10 text-center text-sm text-stone-500">
                    No photos in this album yet.
                </p>
            @else
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($gallery->photos as $photo)
                        <figure class="group relative overflow-hidden rounded-lg border border-stone-200">
                            <img src="{{ $photo->url }}" alt="{{ $photo->getCaption() ?? '' }}"
                                 class="aspect-square w-full object-cover">

                            <form method="POST"
                                  action="{{ route('admin.galleries.photos.destroy', [$gallery, $photo]) }}"
                                  class="absolute right-1.5 top-1.5 opacity-0 transition group-hover:opacity-100"
                                  onsubmit="return confirm('Remove this photo?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Remove photo"
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-stone-900/80 text-white hover:bg-rose-600">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </form>
                        </figure>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>

@endsection
