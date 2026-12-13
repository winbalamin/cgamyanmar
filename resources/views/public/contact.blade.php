@extends('layouts.public')

@section('title', __('ui.contact.title'))

@section('content')

<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.contact') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.contact.title') }}</h1>
        <p class="mt-2 text-stone-600">{{ __('ui.contact.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-12">
    <div class="grid gap-12 lg:grid-cols-5">

        {{-- Details --}}
        <aside class="space-y-5 lg:col-span-2">
            @php
                $loc = app()->getLocale();
                $office = \App\Models\Setting::get('office_address_' . $loc) ?: \App\Models\Setting::get('office_address_en');
                $branch = \App\Models\Setting::get('branch_address_' . $loc) ?: \App\Models\Setting::get('branch_address_en');
                $email  = \App\Models\Setting::get('email', 'info@cgamyanmar.org');
            @endphp

            @if ($office)
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('ui.contact.office') }}</h2>
                    <p class="mt-2 leading-relaxed text-stone-800">{{ $office }}</p>
                </div>
            @endif

            @if ($branch)
                <div class="rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('ui.contact.branch') }}</h2>
                    <p class="mt-2 leading-relaxed text-stone-800">{{ $branch }}</p>
                </div>
            @endif

            <div class="rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('ui.contact.follow') }}</h2>
                <ul class="mt-3 space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-stone-100 text-stone-600">@</span>
                        <a href="mailto:{{ $email }}" class="text-stone-800 hover:text-brand-700">{{ $email }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">CPD</span>
                        <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener" class="text-stone-800 hover:text-brand-700">
                            {{ __('ui.contact.cpd') }} ↗
                        </a>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-stone-100 text-stone-600">V</span>
                        <span class="text-stone-800">{{ \App\Models\Setting::get('viber', 'CGA Viber Channel') }}</span>
                    </li>
                </ul>
            </div>
        </aside>

        {{-- Form --}}
        <div class="lg:col-span-3">
            <div class="rounded-xl border border-stone-200 bg-white p-6 sm:p-8">
                <h2 class="font-serif text-xl font-bold text-stone-900">{{ __('ui.contact.form_title') }}</h2>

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

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    @include('partials.field', ['name' => 'name', 'label' => __('ui.forms.name'), 'required' => true])
                    @include('partials.field', ['name' => 'email', 'label' => __('ui.forms.email'), 'type' => 'email', 'required' => true])
                    @include('partials.field', ['name' => 'phone', 'label' => __('ui.forms.phone')])
                    @include('partials.field', ['name' => 'subject', 'label' => __('ui.forms.subject')])
                    @include('partials.field', ['name' => 'message', 'label' => __('ui.forms.message'), 'type' => 'textarea', 'required' => true, 'col' => 2])

                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="w-full rounded-lg bg-stone-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-800 sm:w-auto">
                            {{ __('ui.forms.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
