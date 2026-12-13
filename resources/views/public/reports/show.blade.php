@extends('layouts.public')

@section('title', $report->getTitle())
@section('meta_description', \Illuminate\Support\Str::limit((string) $report->getSummary(), 150))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('reports.index') }}" class="hover:text-stone-800">{{ __('ui.reports.title') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ $report->year }}</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-start justify-between gap-6">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                    {{ $report->year }}
                </div>
                <h1 class="mt-3 font-serif text-3xl font-bold leading-tight text-stone-900 sm:text-4xl">
                    {{ $report->getTitle() }}
                </h1>
            </div>

            @if ($report->file_url)
                <a href="{{ $report->file_url }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14"/>
                    </svg>
                    {{ __('ui.common.download') }}
                </a>
            @endif
        </div>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    <div class="grid gap-10 lg:grid-cols-3">
        <article class="lg:col-span-2">
            @if ($report->getSummary())
                <div class="prose-cga text-stone-700">
                    {!! nl2br(e($report->getSummary())) !!}
                </div>
            @endif

            <h2 class="mt-10 font-serif text-2xl font-bold text-stone-900">{{ __('ui.reports.contents') }}</h2>
            <ol class="mt-5 space-y-2">
                @foreach ([
                    ['ui.reports.sections.intro', 'about'],
                    ['ui.reports.sections.org', 'about'],
                    ['ui.reports.sections.patrons', 'committee'],
                    ['ui.reports.sections.committee', 'committee'],
                    ['ui.reports.sections.achievements', 'achievements'],
                    ['ui.reports.sections.governance', 'governance'],
                    ['ui.reports.sections.seminars', 'seminars.index'],
                    ['ui.reports.sections.future', 'future-plans'],
                ] as [$label, $target])
                    <li>
                        @php($href = \Illuminate\Support\Facades\Route::has($target) ? route($target) : route('pages.show', $target))
                        <a href="{{ $href }}"
                           class="flex items-center justify-between gap-4 rounded-lg border border-stone-200 bg-white px-4 py-3 text-sm font-medium text-stone-800 hover:border-brand-300 hover:bg-brand-50/40">
                            {{ __($label) }}
                            <span class="text-brand-700">&rsaquo;</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </article>

        <aside class="space-y-5">
            <div class="rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.about.reports') }}</h2>
                @if ($others->isEmpty())
                    <p class="mt-3 text-sm text-stone-500">{{ __('ui.reports.empty') }}</p>
                @else
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ route('reports.show', $other) }}"
                                   class="flex items-center justify-between gap-3 rounded-lg border border-stone-200 px-3 py-2.5 hover:border-brand-300 hover:bg-brand-50/40">
                                    <span class="font-medium text-stone-800">{{ $other->year }} — {{ $other->getTitle() }}</span>
                                    <span class="shrink-0 text-brand-700">&rsaquo;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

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
