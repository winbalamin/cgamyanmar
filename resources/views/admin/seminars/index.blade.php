@extends('layouts.admin')

@section('title', 'Seminars')
@section('heading', 'Seminars')

@section('content')

<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" class="flex w-full gap-2 sm:w-auto">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search title, speaker or code…"
               class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100 sm:w-72">
        <button type="submit"
                class="shrink-0 rounded-lg border border-stone-300 px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
            Search
        </button>
    </form>

    <a href="{{ route('admin.seminars.create') }}"
       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        New seminar
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-2.5 font-medium">Date</th>
                <th class="px-4 py-2.5 font-medium">Code</th>
                <th class="px-4 py-2.5 font-medium">Title</th>
                <th class="hidden px-4 py-2.5 font-medium md:table-cell">Speaker</th>
                <th class="px-4 py-2.5 text-right font-medium">Att.</th>
                <th class="px-4 py-2.5 font-medium">Status</th>
                <th class="px-4 py-2.5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($seminars as $seminar)
                <tr class="hover:bg-stone-50/70">
                    <td class="whitespace-nowrap px-4 py-3 text-stone-700">{{ $seminar->event_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-stone-500">{{ $seminar->code ?: '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-stone-900">{{ $seminar->title_en ?: $seminar->title_my }}</div>
                        @if ($seminar->title_my && $seminar->title_en)
                            <div class="truncate text-xs text-stone-500" lang="my">{{ $seminar->title_my }}</div>
                        @endif
                    </td>
                    <td class="hidden max-w-[16rem] truncate px-4 py-3 text-stone-600 md:table-cell">
                        {{ $seminar->speaker_en ?: $seminar->speaker_my ?: '—' }}
                    </td>
                    <td class="px-4 py-3 text-right tabular-nums text-stone-700">{{ $seminar->attendees ?: '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium
                            {{ $seminar->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                            {{ $seminar->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <a href="{{ route('admin.seminars.edit', $seminar) }}"
                           class="text-xs font-medium text-brand-700 hover:text-brand-800">Edit</a>
                        <form method="POST" action="{{ route('admin.seminars.destroy', $seminar) }}" class="inline"
                              onsubmit="return confirm('Delete this seminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ml-3 text-xs font-medium text-rose-600 hover:text-rose-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-sm text-stone-500">
                        {{ $search ? 'No seminars match that search.' : 'No seminars yet.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $seminars->links() }}</div>

@endsection
