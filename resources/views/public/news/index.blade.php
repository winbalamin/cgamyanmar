@extends('layouts.public')

@section('title', __('ui.news.title'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.news') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.news.title') }}</h1>
        <p class="mt-2 text-stone-600">{{ __('ui.news.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    @if ($posts->isEmpty())
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-sm text-stone-500">{{ __('ui.news.empty') }}</p>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
        <div class="mt-10">{{ $posts->links() }}</div>
    @endif
</div>

@endsection
