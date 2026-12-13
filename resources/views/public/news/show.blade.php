@extends('layouts.public')

@section('title', $post->getTitle())
@section('meta_description', \Illuminate\Support\Str::limit($post->getExcerpt() ?? $post->getTitle(), 150))

@section('content')

<article class="mx-auto max-w-3xl px-6 py-12">
    <nav class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
        <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
        <span>/</span>
        <a href="{{ route('news.index') }}" class="hover:text-stone-800">{{ __('ui.nav.news') }}</a>
    </nav>

    <div class="mt-5 flex items-center gap-2 text-xs">
        <span class="rounded bg-brand-50 px-2 py-0.5 font-medium text-brand-700">{{ $post->category_label }}</span>
        <span class="text-stone-400">{{ ($post->published_at ?? $post->created_at)->format('d F Y') }}</span>
    </div>

    <h1 class="mt-3 font-serif text-3xl font-bold leading-snug text-stone-900">{{ $post->getTitle() }}</h1>

    @if ($post->cover_url)
        <img src="{{ $post->cover_url }}" alt="" class="mt-8 w-full rounded-xl object-cover">
    @endif

    @if ($post->getExcerpt())
        <p class="mt-6 border-l-4 border-brand-400 pl-4 text-lg leading-relaxed text-stone-600">
            {{ $post->getExcerpt() }}
        </p>
    @endif

    <div class="prose-cga mt-8 text-stone-700">
        {!! nl2br(e($post->getBody() ?? '')) !!}
    </div>

    @if ($recent->isNotEmpty())
        <section class="mt-14 border-t border-stone-200 pt-8">
            <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.news.recent') }}</h2>
            <ul class="mt-4 divide-y divide-stone-100">
                @foreach ($recent as $item)
                    <li>
                        <a href="{{ route('news.show', $item) }}" class="group flex items-baseline justify-between gap-4 py-3">
                            <span class="line-clamp-2 text-sm font-medium text-stone-800 group-hover:text-brand-700">
                                {{ $item->getTitle() }}
                            </span>
                            <span class="shrink-0 text-xs text-stone-400">
                                {{ ($item->published_at ?? $item->created_at)->format('d M Y') }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="mt-10">
        <a href="{{ route('news.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">
            ← {{ __('ui.news.title') }}
        </a>
    </div>
</article>

@endsection
