@extends('layouts.public')

@section('title', $page->getTitle())
@section('meta_description', $page->meta_description ?: __('ui.about.subtitle'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ $page->getTitle() }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ $page->getTitle() }}</h1>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    <div class="grid gap-10 lg:grid-cols-3">
        <article class="lg:col-span-2">
            <div class="prose-cga text-stone-700">
                {!! nl2br(e($page->getBody() ?? '')) !!}
            </div>
        </article>

        <aside class="space-y-5">
            @if ($pages->isNotEmpty())
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.about.title') }}</h2>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($pages as $other)
                            <li>
                                <a href="{{ route('pages.show', $other) }}"
                                   class="flex items-center justify-between gap-3 rounded-lg border border-stone-200 px-3 py-2.5 hover:border-brand-300 hover:bg-brand-50/40">
                                    <span class="min-w-0 truncate font-medium text-stone-800">{{ $other->getTitle() }}</span>
                                    <span class="shrink-0 text-brand-700">&rsaquo;</span>
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ route('reports.index') }}"
                               class="flex items-center justify-between gap-3 rounded-lg border border-stone-200 px-3 py-2.5 hover:border-brand-300 hover:bg-brand-50/40">
                                <span class="min-w-0 truncate font-medium text-stone-800">{{ __('ui.about.reports') }}</span>
                                <span class="shrink-0 text-brand-700">&rsaquo;</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            <div class="rounded-xl bg-stone-900 p-6 text-stone-300">
                <h2 class="font-serif text-lg font-bold text-white">{{ __('ui.home.cpd_title') }}</h2>
                <p class="mt-2 text-sm leading-relaxed">{{ __('ui.home.cpd_body') }}</p>
                <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
                   class="mt-4 inline-block rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-400">
                    {{ __('ui.home.cpd_cta') }} &rarr;
                </a>
            </div>
        </aside>
    </div>
</div>

@endsection
