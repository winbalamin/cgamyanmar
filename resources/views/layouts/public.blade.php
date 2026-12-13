<!DOCTYPE html>
<html lang="{{ config('cga.locales')[app()->getLocale()]['html'] ?? 'en' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') · @endif{{ __('ui.site.short') }}</title>
    <meta name="description" content="@yield('meta_description', __('ui.site.tagline'))">

    <link rel="icon" type="image/png" href="{{ asset('images/cga-logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">

{{-- Top bar --}}
<div class="hidden bg-stone-900 text-stone-300 lg:block">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-2 text-xs">
        <div class="flex items-center gap-6">
            <span>{{ __('ui.site.name') }}</span>
            <span class="text-stone-600">|</span>
            <a href="mailto:{{ \App\Models\Setting::get('email', 'info@cgamyanmar.org') }}" class="hover:text-white">
                {{ \App\Models\Setting::get('email', 'info@cgamyanmar.org') }}
            </a>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="rounded-full bg-amber-500/15 px-3 py-1 font-medium text-amber-300 hover:bg-amber-500/25">
                {{ __('ui.nav.cpd') }} ↗
            </a>
            @include('partials.locale-switch', ['tone' => 'dark'])
        </div>
    </div>
</div>

{{-- Main navigation --}}
<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 12"
        class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur transition-shadow"
        :class="scrolled ? 'shadow-sm' : ''">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
            <img src="{{ asset('images/cga-logo.png') }}" alt="{{ __('ui.site.short') }}"
                 class="h-11 w-11 rounded-lg object-contain">
            <span class="hidden flex-col leading-tight sm:flex">
                <span class="text-sm font-semibold text-stone-900">{{ __('ui.site.short') }}</span>
                <span class="text-[11px] text-stone-500">{{ __('ui.site.tagline') }}</span>
            </span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-1 lg:flex">
            @foreach ([
                ['home', 'ui.nav.home'],
                ['about', 'ui.nav.about'],
                ['committee', 'ui.nav.committee'],
                ['seminars.index', 'ui.nav.seminars'],
                ['news.index', 'ui.nav.news'],
                ['gallery.index', 'ui.nav.gallery'],
                ['membership.index', 'ui.nav.membership'],
                ['contact.index', 'ui.nav.contact'],
            ] as [$route, $label])
                @php($active = request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route)))
                <a href="{{ route($route) }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition
                          {{ $active ? 'bg-stone-100 text-stone-900' : 'text-stone-600 hover:bg-stone-50 hover:text-stone-900' }}">
                    {{ __($label) }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <div class="lg:hidden">@include('partials.locale-switch', ['tone' => 'light'])</div>
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="hidden rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800 sm:inline-block">
                {{ __('ui.nav.cpd') }}
            </a>
            <button type="button" @click="open = !open"
                    class="rounded-lg border border-stone-200 p-2 text-stone-600 hover:bg-stone-50 lg:hidden"
                    :aria-expanded="open" aria-label="Menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition.origin.top class="border-t border-stone-200 bg-white lg:hidden">
        <div class="mx-auto grid max-w-7xl gap-1 px-4 py-3">
            @foreach ([
                ['home', 'ui.nav.home'],
                ['about', 'ui.nav.about'],
                ['committee', 'ui.nav.committee'],
                ['seminars.index', 'ui.nav.seminars'],
                ['news.index', 'ui.nav.news'],
                ['gallery.index', 'ui.nav.gallery'],
                ['membership.index', 'ui.nav.membership'],
                ['contact.index', 'ui.nav.contact'],
            ] as [$route, $label])
                <a href="{{ route($route) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    {{ __($label) }}
                </a>
            @endforeach
            <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
               class="mt-1 rounded-lg bg-amber-500 px-3 py-2.5 text-center text-sm font-semibold text-white">
                {{ __('ui.nav.cpd') }} ↗
            </a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="mt-20 bg-stone-900 text-stone-400">
    <div class="mx-auto max-w-7xl px-6 py-14">
        <div class="grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white p-1">
                        <img src="{{ asset('images/cga-logo.png') }}" alt="" class="h-full w-full object-contain">
                    </span>
                    <div>
                        <div class="font-semibold text-white">{{ __('ui.site.name') }}</div>
                        <div class="text-xs text-stone-500">{{ __('ui.site.tagline') }}</div>
                    </div>
                </div>
                <p class="mt-5 max-w-md text-sm leading-relaxed">{{ __('ui.footer.address') }}</p>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('ui.footer.links') }}</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ([
                        ['about', 'ui.nav.about'],
                        ['committee', 'ui.nav.committee'],
                        ['seminars.index', 'ui.nav.seminars'],
                        ['news.index', 'ui.nav.news'],
                        ['gallery.index', 'ui.nav.gallery'],
                        ['reports.index', 'ui.reports.title'],
                    ] as [$route, $label])
                        <li><a href="{{ route($route) }}" class="hover:text-white">{{ __($label) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('ui.footer.contact') }}</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>
                        <a href="mailto:{{ \App\Models\Setting::get('email', 'info@cgamyanmar.org') }}" class="hover:text-white">
                            {{ \App\Models\Setting::get('email', 'info@cgamyanmar.org') }}
                        </a>
                    </li>
                    <li><a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener" class="hover:text-white">{{ __('ui.nav.cpd') }} ↗</a></li>
                    <li><a href="{{ route('membership.index') }}" class="hover:text-white">{{ __('ui.nav.membership') }}</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white">{{ __('ui.nav.contact') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-3 border-t border-stone-800 pt-6 text-xs text-stone-500">
            <span>&copy; {{ date('Y') }} {{ __('ui.site.name') }}. {{ __('ui.footer.rights') }}</span>
            <a href="{{ route('admin.dashboard') }}" class="hover:text-stone-300">{{ __('ui.nav.admin') }}</a>
        </div>
    </div>
</footer>

</body>
</html>
