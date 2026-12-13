@extends('layouts.public')

@section('title', __('ui.committee.title'))
@section('meta_description', __('ui.committee.subtitle'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.committee') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.committee.title') }}</h1>
        <p class="mt-2 text-stone-600">{{ __('ui.committee.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl space-y-14 px-6 py-14">

    {{-- Patrons --}}
    @if ($patrons->isNotEmpty())
        <section>
            <div class="flex items-center gap-3">
                <h2 class="font-serif text-xl font-bold text-stone-900 sm:text-2xl">{{ __('ui.committee.patrons') }}</h2>
                <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-600">
                    {{ $patrons->count() }}
                </span>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($patrons as $member)
                    @include('partials.member-card', ['member' => $member])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Executive office bearers --}}
    @if ($executives->isNotEmpty())
        <section>
            <div class="flex items-center gap-3">
                <h2 class="font-serif text-xl font-bold text-stone-900 sm:text-2xl">{{ __('ui.committee.executives') }}</h2>
                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">
                    {{ $executives->count() }}
                </span>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($executives as $member)
                    @include('partials.member-card', ['member' => $member])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Committee members --}}
    @if ($members->isNotEmpty())
        <section>
            <div class="flex items-center gap-3">
                <h2 class="font-serif text-xl font-bold text-stone-900 sm:text-2xl">{{ __('ui.committee.members') }}</h2>
                <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-600">
                    {{ $members->count() }}
                </span>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($members as $member)
                    @include('partials.member-card', ['member' => $member])
                @endforeach
            </div>
        </section>
    @endif
</div>

@endsection
