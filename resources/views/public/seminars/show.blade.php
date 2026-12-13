@extends('layouts.public')

@section('title', \Illuminate\Support\Str::limit($seminar->getTitle(), 70))
@section('meta_description', \Illuminate\Support\Str::limit($seminar->getTitle(), 150))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-4xl px-6 py-12">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <a href="{{ route('seminars.index') }}" class="hover:text-stone-800">{{ __('ui.nav.seminars') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ $seminar->event_date->format('d M Y') }}</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            <span class="rounded-full bg-brand-50 px-2.5 py-1 font-medium text-brand-700">{{ $seminar->format }}</span>
            @if ($seminar->code)
                <span class="rounded-full bg-stone-100 px-2.5 py-1 font-mono text-stone-600">{{ $seminar->code }}</span>
            @endif
        </div>

        <h1 class="mt-4 font-serif text-2xl font-bold leading-snug text-stone-900 sm:text-3xl">
            {{ $seminar->getTitle() }}
        </h1>
    </div>
</div>

<div class="mx-auto max-w-4xl px-6 py-12">
    <div class="grid gap-8 sm:grid-cols-3">
        {{-- Details --}}
        <dl class="space-y-4 sm:col-span-2">
            <div>
                <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.common.date') }}</dt>
                <dd class="mt-0.5 font-medium text-stone-900">
                    {{ $seminar->event_date->format('d F Y') }}
                </dd>
            </div>

            @if ($seminar->getSpeaker())
                <div>
                    <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.common.speaker') }}</dt>
                    <dd class="mt-0.5 leading-relaxed text-stone-900">{{ $seminar->getSpeaker() }}</dd>
                </div>
            @endif

            @if ($seminar->cpd_hours)
                <div>
                    <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.common.cpd_hours') }}</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">
                        {{ rtrim(rtrim(number_format((float) $seminar->cpd_hours, 1), '0'), '.') }} {{ __('ui.common.hours') }}
                    </dd>
                </div>
            @endif

            @if ($seminar->attendees)
                <div>
                    <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.common.attendees') }}</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">
                        {{ number_format($seminar->attendees) }} {{ __('ui.common.people') }}
                    </dd>
                </div>
            @endif
        </dl>

        {{-- CPD box --}}
        <aside class="rounded-xl border border-stone-200 bg-white p-5">
            <h2 class="font-serif text-base font-bold text-stone-900">{{ __('ui.home.cpd_title') }}</h2>
            <p class="mt-2 text-xs leading-relaxed text-stone-600">{{ __('ui.seminars.register_note') }}</p>
            <a href="{{ $seminar->register_url }}" target="_blank" rel="noopener"
               class="mt-4 block rounded-lg bg-brand-500 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-brand-600">
                {{ __('ui.common.register') }} ↗
            </a>
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="mt-2 block rounded-lg border border-stone-200 px-4 py-2.5 text-center text-sm font-medium text-stone-700 hover:bg-stone-50">
                {{ __('ui.nav.cpd') }}
            </a>
        </aside>
    </div>

    @if ($seminar->getSummary())
        <div class="prose-cga mt-10 border-t border-stone-200 pt-8 text-stone-700">
            {!! nl2br(e($seminar->getSummary())) !!}
        </div>
    @endif

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="mt-14 border-t border-stone-200 pt-10">
            <h2 class="font-serif text-xl font-bold text-stone-900">{{ __('ui.seminars.related') }}</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <a href="{{ route('seminars.show', $item) }}"
                       class="group rounded-xl border border-stone-200 bg-white p-4 transition hover:border-brand-300 hover:shadow-sm">
                        <div class="text-xs text-stone-500">{{ $item->event_date->format('d M Y') }}</div>
                        <div class="mt-1.5 line-clamp-2 text-sm font-medium text-stone-900 group-hover:text-brand-700">
                            {{ \Illuminate\Support\Str::limit($item->getTitle(), 90) }}
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="mt-10">
        <a href="{{ route('seminars.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
            ← {{ __('ui.seminars.all') }}
        </a>
    </div>
</div>

@endsection
