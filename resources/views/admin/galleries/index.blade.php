@extends('layouts.admin')

@section('title', 'Gallery')
@section('heading', 'Photo gallery')

@section('content')

<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-stone-500">{{ $galleries->total() }} {{ Str::plural('album', $galleries->total()) }}</p>
    <a href="{{ route('admin.galleries.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        New album
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($galleries as $gallery)
        <div class="group overflow-hidden rounded-xl border border-stone-200 bg-white">
            <div class="aspect-[16/10] bg-stone-100">
                @php($cover = $gallery->photos->first())
                @if ($cover)
                    <img src="{{ $cover->url }}" alt="" class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-center justify-center text-xs text-stone-400">No photos yet</div>
                @endif
            </div>

            <div class="p-4">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="min-w-0 flex-1 truncate text-sm font-semibold text-stone-900">
                        {{ $gallery->title_en ?: $gallery->title_my }}
                    </h3>
                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium
                        {{ $gallery->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                        {{ $gallery->is_published ? 'Live' : 'Draft' }}
                    </span>
                </div>

                <p class="mt-1 text-xs text-stone-500">
                    {{ $gallery->event_date?->format('d M Y') ?: 'No date' }}
                    · {{ $gallery->photos_count }} {{ Str::plural('photo', $gallery->photos_count) }}
                </p>

                <div class="mt-3 flex items-center gap-3 border-t border-stone-100 pt-3">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}"
                       class="text-xs font-medium text-brand-700 hover:text-brand-800">Manage</a>
                    <a href="{{ route('gallery.show', $gallery) }}" target="_blank"
                       class="text-xs font-medium text-stone-500 hover:text-stone-700">View ↗</a>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" class="ml-auto"
                          onsubmit="return confirm('Delete this album and all its photos?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="sm:col-span-2 lg:col-span-3 rounded-xl border border-dashed border-stone-300 bg-white px-4 py-16 text-center text-sm text-stone-500">
            No albums yet. Create one to start uploading photos.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $galleries->links() }}</div>

@endsection
