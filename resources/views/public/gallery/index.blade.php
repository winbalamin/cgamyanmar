@extends('layouts.public')

@section('title', __('ui.gallery.title'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.gallery') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.gallery.title') }}</h1>
        <p class="mt-2 text-stone-600">{{ __('ui.gallery.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    @if ($galleries->isEmpty())
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-sm text-stone-500">{{ __('ui.gallery.empty') }}</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($galleries as $gallery)
                <a href="{{ route('gallery.show', $gallery) }}"
                   class="group overflow-hidden rounded-xl border border-stone-200 bg-white transition hover:border-brand-300 hover:shadow-md">
                    @if ($gallery->cover_url)
                        <img src="{{ $gallery->cover_url }}" alt="{{ $gallery->getTitle() }}"
                             class="h-52 w-full object-cover transition group-hover:scale-[1.02]">
                    @else
                        <div class="flex h-52 items-center justify-center bg-gradient-to-br from-stone-100 to-stone-50">
                            <span class="font-serif text-4xl font-bold text-stone-300">CGA</span>
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-center gap-2 text-xs text-stone-500">
                            @if ($gallery->event_date)
                                <span>{{ $gallery->event_date->format('d M Y') }}</span>
                                <span>·</span>
                            @endif
                            <span>{{ $gallery->photos->count() }} {{ __('ui.gallery.photos') }}</span>
                        </div>
                        <h2 class="mt-1.5 line-clamp-2 font-semibold text-stone-900 group-hover:text-brand-700">
                            {{ $gallery->getTitle() }}
                        </h2>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-10">{{ $galleries->links() }}</div>
    @endif
</div>

@endsection
