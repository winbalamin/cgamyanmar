@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<div class="grid grid-cols-2 gap-4 lg:grid-cols-6">
    @foreach ([
        ['Seminars', $counts['seminars'], 'stone', 'admin.seminars.index'],
        ['News', $counts['posts'], 'stone', 'admin.posts.index'],
        ['Committee', $counts['members'], 'stone', 'admin.members.index'],
        ['Albums', $counts['galleries'], 'stone', 'admin.galleries.index'],
        ['Applications', $counts['applications'], 'amber', 'admin.applications.index'],
        ['Messages', $counts['messages'], 'rose', 'admin.messages.index'],
    ] as [$label, $value, $tone, $route])
        <a href="{{ route($route) }}" class="rounded-xl border border-stone-200 bg-white p-4 transition hover:border-brand-300 hover:shadow-sm">
            <div class="text-xs uppercase tracking-wide text-stone-500">{{ $label }}</div>
            <div class="mt-1 text-2xl font-semibold text-{{ $tone }}-700">{{ number_format($value) }}</div>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">

    {{-- Recent seminars --}}
    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white">
        <div class="flex items-center justify-between border-b border-stone-100 px-5 py-3">
            <h2 class="text-sm font-semibold text-stone-900">Recent seminars</h2>
            <a href="{{ route('admin.seminars.index') }}" class="text-xs text-brand-700 hover:text-brand-800">All →</a>
        </div>
        <ul class="divide-y divide-stone-100">
            @forelse ($recentSeminars as $seminar)
                <li class="flex items-center gap-3 px-5 py-3">
                    <span class="w-14 shrink-0 text-xs text-stone-500">{{ $seminar->event_date->format('d M Y') }}</span>
                    <span class="min-w-0 flex-1 truncate text-sm text-stone-800">{{ $seminar->title_en ?: $seminar->title_my }}</span>
                    <span class="shrink-0 text-xs text-stone-500">{{ $seminar->attendees ? number_format($seminar->attendees) : '—' }}</span>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-stone-500">No seminars yet.</li>
            @endforelse
        </ul>
    </section>

    {{-- Recent applications --}}
    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white">
        <div class="flex items-center justify-between border-b border-stone-100 px-5 py-3">
            <h2 class="text-sm font-semibold text-stone-900">Membership applications</h2>
            <a href="{{ route('admin.applications.index') }}" class="text-xs text-brand-700 hover:text-brand-800">All →</a>
        </div>
        <ul class="divide-y divide-stone-100">
            @forelse ($recentApplications as $app)
                <li class="flex items-center gap-3 px-5 py-3">
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm text-stone-800">{{ $app->name }}</span>
                        <span class="block truncate text-xs text-stone-500">{{ $app->email }}</span>
                    </span>
                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium
                        {{ $app->status === 'pending' ? 'bg-amber-50 text-amber-700' : ($app->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700') }}">
                        {{ ucfirst($app->status) }}
                    </span>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-stone-500">No applications yet.</li>
            @endforelse
        </ul>
    </section>

    {{-- Recent messages --}}
    <section class="overflow-hidden rounded-xl border border-stone-200 bg-white lg:col-span-2">
        <div class="flex items-center justify-between border-b border-stone-100 px-5 py-3">
            <h2 class="text-sm font-semibold text-stone-900">Contact messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs text-brand-700 hover:text-brand-800">All →</a>
        </div>
        <ul class="divide-y divide-stone-100">
            @forelse ($recentMessages as $message)
                <li class="flex items-start gap-3 px-5 py-3">
                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $message->is_read ? 'bg-stone-200' : 'bg-rose-500' }}"></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-stone-800">{{ $message->subject ?: '(no subject)' }}</span>
                        <span class="block truncate text-xs text-stone-500">{{ $message->name }} · {{ $message->email }}</span>
                    </span>
                    <span class="shrink-0 text-xs text-stone-400">{{ $message->created_at->format('d M') }}</span>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-stone-500">No messages yet.</li>
            @endforelse
        </ul>
    </section>
</div>

@endsection
