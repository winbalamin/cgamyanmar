@extends('layouts.admin')

@section('title', 'Pages')
@section('heading', 'Static pages')

@section('content')

<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-stone-500">{{ $pages->total() }} {{ Str::plural('page', $pages->total()) }}</p>
    <a href="{{ route('admin.pages.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        New page
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-2.5 font-medium">Title</th>
                <th class="hidden px-4 py-2.5 font-medium sm:table-cell">Slug</th>
                <th class="hidden px-4 py-2.5 font-medium sm:table-cell">Order</th>
                <th class="px-4 py-2.5 font-medium">Status</th>
                <th class="px-4 py-2.5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($pages as $page)
                <tr class="hover:bg-stone-50/70">
                    <td class="px-4 py-3">
                        <div class="font-medium text-stone-900">{{ $page->title_en ?: $page->title_my }}</div>
                        <div class="text-[11px] text-stone-400">{{ $page->title_my }}</div>
                    </td>
                    <td class="hidden px-4 py-3 font-mono text-[11px] text-stone-400 sm:table-cell">/pages/{{ $page->slug }}</td>
                    <td class="hidden px-4 py-3 text-stone-600 sm:table-cell">{{ $page->sort_order }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium
                            {{ $page->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                            {{ $page->is_published ? 'Live' : 'Draft' }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        @if ($page->is_published)
                            <a href="{{ route('pages.show', $page) }}" target="_blank"
                               class="text-xs font-medium text-stone-500 hover:text-stone-700">View</a>
                        @endif
                        <a href="{{ route('admin.pages.edit', $page) }}"
                           class="ml-3 text-xs font-medium text-brand-700 hover:text-brand-800">Edit</a>
                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline"
                              onsubmit="return confirm('Delete this page?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ml-3 text-xs font-medium text-rose-600 hover:text-rose-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-sm text-stone-500">No pages yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pages->links() }}</div>

@endsection
