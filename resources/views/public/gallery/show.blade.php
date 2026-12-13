@extends('layouts.public')

@section('title', $gallery->getTitle())

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('gallery.index') }}" class="hover:text-stone-800">{{ __('ui.nav.gallery') }}</a>
        </nav>

        <h1 class="mt-3 font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ $gallery->getTitle() }}</h1>

        <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-stone-500">
            @if ($gallery->event_date)
                <span>{{ $gallery->event_date->format('d F Y') }}</span>
                <span>·</span>
            @endif
            <span>{{ $gallery->photos->count() }} {{ __('ui.gallery.photos') }}</span>
        </div>

        @if ($gallery->getDescription())
            <p class="mt-4 max-w-2xl leading-relaxed text-stone-600">{{ $gallery->getDescription() }}</p>
        @endif
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    @if ($gallery->photos->isEmpty())
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-sm text-stone-500">{{ __('ui.common.no_results') }}</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($gallery->photos as $photo)
                <figure class="group overflow-hidden rounded-xl border border-stone-200 bg-white">
                    <a href="{{ $photo->url }}" target="_blank" rel="noopener" class="block overflow-hidden">
                        <img src="{{ $photo->url }}" alt="{{ $photo->getCaption() ?? $gallery->getTitle() }}"
                             loading="lazy"
                             class="h-64 w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                    </a>
                    @if ($photo->getCaption())
                        <figcaption class="px-4 py-3 text-xs text-stone-600">{{ $photo->getCaption() }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>
    @endif

    <div class="mt-10">
        <a href="{{ route('gallery.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
            ← {{ __('ui.gallery.title') }}
        </a>
    </div>
</div>

@endsection
