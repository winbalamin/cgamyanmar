<!DOCTYPE html>
<html lang="en" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') &middot; CGA Myanmar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cga-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="min-h-full font-sans text-stone-800 antialiased">

<div x-data="{ sidebar: false }" class="min-h-screen lg:flex">

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full bg-stone-900 text-stone-300 transition-transform lg:static lg:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-16 items-center gap-3 border-b border-stone-800 px-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white p-0.5">
                <img src="{{ asset('images/cga-logo.png') }}" alt="" class="h-full w-full object-contain">
            </span>
            <div class="leading-tight">
                <div class="text-sm font-semibold text-white">CGA Admin</div>
                <div class="text-[11px] text-stone-500">Content manager</div>
            </div>
        </div>

        <nav class="space-y-1 p-3">
            @foreach ([
                ['admin.dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h14V10'],
                ['admin.seminars.index', 'Seminars', 'M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['admin.posts.index', 'News', 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z'],
                ['admin.pages.index', 'Pages', 'M9 12h6m-6 4h6M9 8h6M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['admin.reports.index', 'Annual reports', 'M12 4v12m0 0l-4-4m4 4l4-4M4 20h16'],
                ['admin.milestones.index', 'Milestones', 'M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['admin.members.index', 'Committee', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z'],
                ['admin.galleries.index', 'Gallery', 'M4 16l4-4 4 4 4-6 4 6M4 4h16v16H4z'],
                ['admin.applications.index', 'Applications', 'M9 12h6m-6 4h6M9 8h6M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['admin.messages.index', 'Messages', 'M3 8l9 6 9-6M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z'],
                ['admin.settings.edit', 'Settings', 'M10.3 4.3a2 2 0 013.4 0l.6 1a2 2 0 001.7 1l1.2-.1a2 2 0 011.7 2.9l-.6 1a2 2 0 000 2l.6 1a2 2 0 01-1.7 2.9l-1.2-.1a2 2 0 00-1.7 1l-.6 1a2 2 0 01-3.4 0l-.6-1a2 2 0 00-1.7-1l-1.2.1a2 2 0 01-1.7-2.9l.6-1a2 2 0 000-2l-.6-1a2 2 0 011.7-2.9l1.2.1a2 2 0 001.7-1z'],
            ] as [$route, $label, $path])
                @php($active = request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route)) || request()->routeIs(str_replace('.edit', '.*', $route)))
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                          {{ $active ? 'bg-stone-800 text-white' : 'text-stone-400 hover:bg-stone-800/60 hover:text-stone-100' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                    </svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="absolute bottom-0 w-full border-t border-stone-800 p-3">
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs text-stone-400 hover:bg-stone-800 hover:text-white">
                ↗ View public site
            </a>
        </div>
    </aside>

    {{-- Overlay for mobile sidebar --}}
    <div x-show="sidebar" x-cloak @click="sidebar = false"
         class="fixed inset-0 z-40 bg-stone-900/50 lg:hidden"></div>

    {{-- Main --}}
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-stone-200 bg-white px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <button type="button" @click="sidebar = !sidebar"
                        class="rounded-lg border border-stone-200 p-2 text-stone-600 lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-base font-semibold text-stone-900">@yield('heading', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden text-xs text-stone-500 sm:block">{{ session('cga_admin') }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-medium text-stone-600 hover:bg-stone-50">
                        Sign out
                    </button>
                </form>
            </div>
        </header>

        @if (session('status'))
            <div class="mx-4 mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 sm:mx-6">
                {{ session('status') }}
            </div>
        @endif

        <main class="p-4 sm:p-6">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
