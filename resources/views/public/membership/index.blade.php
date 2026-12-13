@extends('layouts.public')

@section('title', __('ui.membership.title'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.membership') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.membership.title') }}</h1>
        <p class="mt-2 max-w-2xl text-stone-600">{{ __('ui.membership.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    <div class="grid gap-12 lg:grid-cols-5">

        {{-- Benefits --}}
        <aside class="lg:col-span-2">
            <h2 class="font-serif text-xl font-bold text-stone-900">{{ __('ui.membership.benefits') }}</h2>
            <ul class="mt-5 space-y-4">
                @foreach (['b1', 'b2', 'b3', 'b4'] as $key)
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">✓</span>
                        <span class="text-sm leading-relaxed text-stone-700">{{ __("ui.membership.$key") }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 rounded-xl bg-stone-900 p-6 text-stone-300">
                <h3 class="font-serif text-base font-bold text-white">{{ __('ui.home.cpd_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed">{{ __('ui.home.cpd_body') }}</p>
                <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
                   class="mt-4 inline-block rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-400">
                    {{ __('ui.home.cpd_cta') }} ↗
                </a>
            </div>
        </aside>

        {{-- Form --}}
        <div class="lg:col-span-3">
            <div class="rounded-xl border border-stone-200 bg-white p-6 sm:p-8">
                <h2 class="font-serif text-xl font-bold text-stone-900">{{ __('ui.membership.form_title') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ __('ui.membership.intro') }}</p>

                @if (session('status'))
                    <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('membership.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf

                    @include('partials.field', ['name' => 'name', 'label' => __('ui.forms.name'), 'required' => true, 'col' => 2])
                    @include('partials.field', ['name' => 'nrc', 'label' => __('ui.forms.nrc')])
                    @include('partials.field', ['name' => 'degree', 'label' => __('ui.forms.degree')])
                    @include('partials.field', ['name' => 'graduation_year', 'label' => __('ui.forms.graduation_year')])
                    @include('partials.field', ['name' => 'university', 'label' => __('ui.forms.university')])
                    @include('partials.field', ['name' => 'email', 'label' => __('ui.forms.email'), 'type' => 'email', 'required' => true])
                    @include('partials.field', ['name' => 'phone', 'label' => __('ui.forms.phone'), 'required' => true])
                    @include('partials.field', ['name' => 'occupation', 'label' => __('ui.forms.occupation')])
                    @include('partials.field', ['name' => 'organisation', 'label' => __('ui.forms.organisation')])
                    @include('partials.field', ['name' => 'address', 'label' => __('ui.forms.address'), 'col' => 2])
                    @include('partials.field', ['name' => 'message', 'label' => __('ui.forms.message'), 'type' => 'textarea', 'col' => 2])

                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="w-full rounded-lg bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-800 sm:w-auto">
                            {{ __('ui.forms.submit_application') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
