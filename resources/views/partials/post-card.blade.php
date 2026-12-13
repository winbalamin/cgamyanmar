{{-- News card. $post. --}}
<article class="group flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white transition hover:border-brand-300 hover:shadow-md">
    @if ($post->cover_url)
        <img src="{{ $post->cover_url }}" alt="" class="h-44 w-full object-cover">
    @else
        <div class="flex h-44 items-center justify-center bg-gradient-to-br from-stone-100 to-stone-50">
            <span class="font-serif text-3xl font-bold text-stone-300">{{ $post->category === 'announcement' ? '!' : 'CGA' }}</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-[11px] uppercase tracking-wide">
            <span class="rounded bg-brand-50 px-2 py-0.5 font-medium text-brand-700">{{ $post->category_label }}</span>
            <span class="text-stone-400">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</span>
        </div>

        <h3 class="mt-2.5 line-clamp-2 font-semibold leading-snug text-stone-900 group-hover:text-brand-700">
            {{ $post->getTitle() }}
        </h3>

        @if ($post->getExcerpt())
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ $post->getExcerpt() }}</p>
        @endif

        <a href="{{ route('news.show', $post) }}" class="mt-auto pt-4 text-sm font-medium text-brand-700 hover:text-brand-800">
            {{ __('ui.common.read_more') }} →
        </a>
    </div>
</article>
