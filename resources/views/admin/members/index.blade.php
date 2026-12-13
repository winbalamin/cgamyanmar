@extends('layouts.admin')

@section('title', 'Committee')
@section('heading', 'Committee &amp; members')

@section('content')

<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex flex-wrap gap-2">
        @php($tabs = ['' => 'All', 'patron' => 'Patrons', 'executive' => 'Executive', 'committee' => 'Committee'])
        @foreach ($tabs as $value => $label)
            <a href="{{ route('admin.members.index', array_filter(['category' => $value])) }}"
               class="rounded-full px-3 py-1.5 text-xs font-medium transition
                      {{ (string) $category === (string) $value
                          ? 'bg-stone-900 text-white'
                          : 'border border-stone-300 text-stone-600 hover:bg-stone-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <a href="{{ route('admin.members.create') }}"
       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        Add person
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-2.5 font-medium">Name</th>
                <th class="px-4 py-2.5 font-medium">Position</th>
                <th class="hidden px-4 py-2.5 font-medium sm:table-cell">Category</th>
                <th class="px-4 py-2.5 text-center font-medium">Order</th>
                <th class="px-4 py-2.5 font-medium">Status</th>
                <th class="px-4 py-2.5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($members as $member)
                <tr class="hover:bg-stone-50/70">
                    <td class="px-4 py-3">
                        <div class="font-medium text-stone-900">{{ $member->name_en ?: $member->name_my }}</div>
                        @if ($member->name_my && $member->name_en)
                            <div class="text-xs text-stone-500" lang="my">{{ $member->name_my }}</div>
                        @endif
                    </td>
                    <td class="max-w-[18rem] truncate px-4 py-3 text-stone-600">
                        {{ $member->position_en ?: $member->position_my ?: '—' }}
                    </td>
                    <td class="hidden px-4 py-3 sm:table-cell">
                        <span class="rounded-full bg-stone-100 px-2 py-0.5 text-[11px] font-medium capitalize text-stone-600">
                            {{ $member->category }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center tabular-nums text-stone-500">{{ $member->sort_order }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium
                            {{ $member->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                            {{ $member->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <a href="{{ route('admin.members.edit', $member) }}"
                           class="text-xs font-medium text-brand-700 hover:text-brand-800">Edit</a>
                        <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="inline"
                              onsubmit="return confirm('Remove this person?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ml-3 text-xs font-medium text-rose-600 hover:text-rose-700">Remove</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-sm text-stone-500">Nobody in this list yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $members->links() }}</div>

@endsection
