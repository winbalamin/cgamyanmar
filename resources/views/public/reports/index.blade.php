@extends('layouts.public')

@section('title', __('ui.reports.title'))
@section('meta_description', __('ui.reports.subtitle'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.reports.title') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.reports.title') }}</h1>
        <p class="mt-2 max-w-2xl text-stone-600">{{ __('ui.reports.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    @if ($reports->isEmpty())
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
            <p class="text-sm text-stone-500">{{ __('ui.reports.empty') }}</p>
        </div>
    @else
        <div class="space-y-5">
            @foreach ($reports as $report)
                <article class="flex flex-col gap-5 rounded-2xl border border-stone-200 bg-white p-6 sm:flex-row sm:items-center sm:p-8">
                    <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-xl bg-stone-900 text-white">
                        <span class="font-serif text-xl font-bold">{{ $report->year }}</span>
                        <span class="text-[10px] uppercase tracking-wider text-stone-400">{{ __('ui.reports.year_label') }}</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 class="font-serif text-xl font-bold text-stone-900">
                            <a href="{{ route('reports.show', $report) }}" class="hover:text-brand-700">
                                {{ $report->getTitle() }}
                            </a>
                        </h2>
                        @if ($report->getSummary())
                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ $report->getSummary() }}</p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-3">
                        <a href="{{ route('reports.show', $report) }}"
                           class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            {{ __('ui.common.read_more') }}
                        </a>
                        @if ($report->file_url)
                            <a href="{{ $report->file_url }}" target="_blank" rel="noopener"
                               class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                                {{ __('ui.common.download') }}
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

@endsection
