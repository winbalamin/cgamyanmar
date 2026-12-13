@extends('layouts.admin')

@php($editing = $post->exists)

@section('title', $editing ? 'Edit post' : 'New post')
@section('heading', $editing ? 'Edit post' : 'New post')

@section('content')

<form method="POST"
      action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'required' => true, 'value' => $post->title_my])
            @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $post->title_en])
            @include('partials.field', ['name' => 'slug', 'label' => 'Slug', 'value' => $post->slug,
                'placeholder' => 'Leave blank to generate from the title'])
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label for="f_category" class="block text-sm font-medium text-stone-700">Category</label>
                <select id="f_category" name="category"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    @foreach (['news' => 'News', 'announcement' => 'Announcement', 'achievement' => 'Achievement'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('category', $post->category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            @include('partials.field', ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'date',
                'value' => $post->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Excerpt</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'excerpt_my', 'label' => 'Excerpt (Burmese)', 'type' => 'textarea', 'value' => $post->excerpt_my])
            @include('partials.field', ['name' => 'excerpt_en', 'label' => 'Excerpt (English)', 'type' => 'textarea', 'value' => $post->excerpt_en])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-1 text-sm font-semibold text-stone-900">Body</h2>
        <p class="mb-4 text-xs text-stone-500">Plain text or Markdown-style paragraphs — blank lines become new paragraphs.</p>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'body_my', 'label' => 'Body (Burmese)', 'type' => 'textarea', 'value' => $post->body_my])
            @include('partials.field', ['name' => 'body_en', 'label' => 'Body (English)', 'type' => 'textarea', 'value' => $post->body_en])
        </div>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))
                   class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
            <span class="text-sm text-stone-700">Published on the public site</span>
        </label>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.posts.index') }}"
               class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $editing ? 'Save changes' : 'Create post' }}
            </button>
        </div>
    </section>
</form>

@endsection
