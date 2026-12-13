@extends('layouts.public')

@section('title', __('ui.seminars.title'))
@section('meta_description', __('ui.seminars.subtitle'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.seminars') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.seminars.title') }}</h1>
        <p class="mt-2 text-stone-600">{{ __('ui.seminars.subtitle') }}</p>

        <dl class="mt-8 flex flex-wrap gap-8">
            <div>
                <dd class="font-serif text-2xl font-bold text-stone-900">{{ number_format($totals['count']) }}</dd>
                <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.seminars.total') }}</dt>
            </div>
            <div>
                <dd class="font-serif text-2xl font-bold text-stone-900">{{ number_format($totals['attendees']) }}</dd>
                <dt class="text-xs uppercase tracking-wide text-stone-500">{{ __('ui.seminars.total_people') }}</dt>
            </div>
        </dl>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">

    {{-- Upcoming --}}
    @if ($upcoming->isNotEmpty() && ! $year)
        <section class="mb-12">
            <h2 class="font-serif text-xl font-bold text-stone-900 sm:text-2xl">{{ __('ui.seminars.upcoming') }}</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                @foreach ($upcoming as $seminar)
                    @include('partials.seminar-card', ['seminar' => $seminar])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Year filter --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-stone-200 pb-4">
        <span class="mr-1 text-xs uppercase tracking-wide text-stone-500">{{ __('ui.common.year') }}</span>
        <a href="{{ route('seminars.index') }}"
           @class([
               'rounded-full px-3 py-1.5 text-sm font-medium transition',
               'bg-stone-900 text-white' => ! $year,
               'bg-stone-100 text-stone-600 hover:bg-stone-200' => (bool) $year,
           ])>{{ __('ui.common.all') }}</a>
        @foreach ($years as $y)
            <a href="{{ route('seminars.index', ['year' => $y]) }}"
               @class([
                   'rounded-full px-3 py-1.5 text-sm font-medium transition',
                   'bg-stone-900 text-white' => (int) $year === (int) $y,
                   'bg-stone-100 text-stone-600 hover:bg-stone-200' => (int) $year !== (int) $y,
               ])>{{ $y }}</a>
        @endforeach
    </div>

    {{-- Archive --}}
    <section class="mt-8">
        @if ($seminars->isEmpty())
            <div class="rounded-xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="text-sm text-stone-500">{{ __('ui.seminars.empty') }}</p>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($seminars as $seminar)
                    @include('partials.seminar-card', ['seminar' => $seminar])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $seminars->links() }}
            </div>
        @endif
    </section>
</div>

@endsection
