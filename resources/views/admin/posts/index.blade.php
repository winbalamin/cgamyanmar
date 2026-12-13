@extends('layouts.admin')

@section('title', 'News')
@section('heading', 'News &amp; announcements')

@section('content')

<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-stone-500">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}</p>
    <a href="{{ route('admin.posts.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
        </svg>
        New post
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-2.5 font-medium">Title</th>
                <th class="hidden px-4 py-2.5 font-medium sm:table-cell">Category</th>
                <th class="px-4 py-2.5 font-medium">Published</th>
                <th class="px-4 py-2.5 font-medium">Status</th>
                <th class="px-4 py-2.5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($posts as $post)
                <tr class="hover:bg-stone-50/70">
                    <td class="px-4 py-3">
                        <div class="font-medium text-stone-900">{{ $post->title_en ?: $post->title_my }}</div>
                        <div class="font-mono text-[11px] text-stone-400">/news/{{ $post->slug }}</div>
                    </td>
                    <td class="hidden px-4 py-3 sm:table-cell">
                        <span class="rounded-full bg-stone-100 px-2 py-0.5 text-[11px] font-medium capitalize text-stone-600">
                            {{ $post->category }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-stone-600">
                        {{ $post->published_at?->format('d M Y') ?: '—' }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium
                            {{ $post->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                            {{ $post->is_published ? 'Live' : 'Draft' }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <a href="{{ route('admin.posts.edit', $post) }}"
                           class="text-xs font-medium text-brand-700 hover:text-brand-800">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline"
                              onsubmit="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ml-3 text-xs font-medium text-rose-600 hover:text-rose-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-sm text-stone-500">No posts yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $posts->links() }}</div>

@endsection
