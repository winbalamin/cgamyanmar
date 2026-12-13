@extends('layouts.public')

@section('title', __('ui.nav.home'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden bg-stone-900">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(245,158,11,0.18),transparent_60%)]"></div>
    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-500/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6 py-20 sm:py-28">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/10 px-3 py-1 text-xs font-medium tracking-wide text-brand-300">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                {{ \App\Models\Setting::get('founded_date', __('ui.home.hero_eyebrow')) }}
            </span>

            <h1 class="mt-6 font-serif text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                {{ \App\Models\Setting::get('hero_title_' . app()->getLocale(), __('ui.home.hero_title')) }}
            </h1>

            <p class="mt-6 max-w-2xl text-base leading-relaxed text-stone-300 sm:text-lg">
                {{ \App\Models\Setting::get('hero_lead_' . app()->getLocale(), __('ui.home.hero_lead')) }}
            </p>

            <div class="mt-9 flex flex-wrap items-center gap-3">
                <a href="{{ route('seminars.index') }}"
                   class="rounded-lg bg-brand-500 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600">
                    {{ __('ui.home.hero_cta') }}
                </a>
                <a href="{{ route('membership.index') }}"
                   class="rounded-lg border border-stone-700 px-6 py-3 text-sm font-semibold text-stone-200 transition hover:border-stone-500 hover:text-white">
                    {{ __('ui.home.hero_cta2') }}
                </a>
            </div>
        </div>

        {{-- Stat strip --}}
        <dl class="mt-16 grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-stone-800 bg-stone-800 lg:grid-cols-4">
            @foreach ([
                ['stats_members', number_format((int) $stats['members'])],
                ['stats_seminars', number_format($stats['seminars'])],
                ['stats_years', (string) max(1, now()->year - (int) $stats['since'])],
                ['stats_patrons', number_format($stats['patrons'])],
            ] as [$label, $value])
                <div class="bg-stone-900 px-5 py-6">
                    <dd class="font-serif text-3xl font-bold text-brand-400">{{ $value }}</dd>
                    <dt class="mt-1 text-xs uppercase tracking-wider text-stone-500">{{ __("ui.home.$label") }}</dt>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- Upcoming seminars --}}
<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ __('ui.home.upcoming') }}</h2>
            <p class="mt-1 text-sm text-stone-500">{{ __('ui.seminars.subtitle') }}</p>
        </div>
        <a href="{{ route('seminars.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
            {{ __('ui.common.view_all') }} →
        </a>
    </div>

    @if ($upcoming->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
            <p class="text-sm text-stone-500">{{ __('ui.home.upcoming_empty') }}</p>
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="mt-4 inline-block rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800">
                {{ __('ui.home.cpd_cta') }}
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($upcoming as $seminar)
                @include('partials.seminar-card', ['seminar' => $seminar, 'upcoming' => true])
            @endforeach
        </div>
    @endif
</section>

{{-- About + recent seminars --}}
<section class="bg-white py-16">
    <div class="mx-auto grid max-w-7xl gap-14 px-6 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ __('ui.home.about_title') }}</h2>
            <p class="mt-4 leading-relaxed text-stone-600">
                {{ \App\Models\Setting::get('about_body_' . app()->getLocale(), __('ui.home.about_body')) }}
            </p>

            <ul class="mt-6 space-y-3">
                @foreach ([
                    ['ui.home.about_cta', 'about'],
                    ['ui.nav.committee', 'committee'],
                    ['ui.nav.membership', 'membership.index'],
                ] as [$label, $route])
                    <li>
                        <a href="{{ route($route) }}" class="group flex items-center gap-2 text-sm font-medium text-stone-700 hover:text-brand-700">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-50 text-brand-600 transition group-hover:bg-brand-100">→</span>
                            {{ __($label) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-3">
            <div class="flex items-end justify-between gap-3">
                <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ __('ui.home.recent') }}</h2>
            </div>

            <div class="mt-6 divide-y divide-stone-100">
                @forelse ($recent as $seminar)
                    <a href="{{ route('seminars.show', $seminar) }}" class="group flex gap-5 py-4">
                        <div class="flex w-16 shrink-0 flex-col items-center rounded-lg bg-stone-50 py-2">
                            <span class="font-serif text-xl font-bold text-stone-900">{{ $seminar->event_date->format('d') }}</span>
                            <span class="text-[10px] uppercase tracking-wide text-stone-500">{{ $seminar->event_date->format('M Y') }}</span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="line-clamp-2 font-medium text-stone-900 group-hover:text-brand-700">
                                {{ \Illuminate\Support\Str::limit($seminar->getTitle(), 110) }}
                            </h3>
                            <p class="mt-1 text-xs text-stone-500">
                                {{ \Illuminate\Support\Str::limit($seminar->getSpeaker(), 70) }}
                                @if ($seminar->attendees)
                                    · {{ number_format($seminar->attendees) }} {{ __('ui.common.people') }}
                                @endif
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="py-8 text-sm text-stone-500">{{ __('ui.common.no_results') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- CPD callout --}}
<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-stone-900 via-stone-900 to-brand-900 px-8 py-12 sm:px-12">
        <div class="flex flex-wrap items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="font-serif text-2xl font-bold text-white sm:text-3xl">{{ __('ui.home.cpd_title') }}</h2>
                <p class="mt-3 leading-relaxed text-stone-300">{{ __('ui.home.cpd_body') }}</p>
            </div>
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="shrink-0 rounded-lg bg-brand-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-900/40 transition hover:bg-brand-400">
                {{ __('ui.home.cpd_cta') }} ↗
            </a>
        </div>
    </div>
</section>

{{-- Leadership --}}
@if ($leadership->isNotEmpty())
    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ __('ui.home.leadership') }}</h2>
                <a href="{{ route('committee') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
                    {{ __('ui.common.view_all') }} →
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($leadership as $member)
                    @include('partials.member-card', ['member' => $member])
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- News --}}
@if ($posts->isNotEmpty())
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">{{ __('ui.home.news') }}</h2>
            <a href="{{ route('news.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
                {{ __('ui.common.view_all') }} →
            </a>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-3">
            @foreach ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </section>
@endif

@endsection
