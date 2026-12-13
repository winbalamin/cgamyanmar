@extends('layouts.admin')

@php($editing = $page->exists)

@section('title', $editing ? 'Edit page' : 'New page')
@section('heading', $editing ? 'Edit page' : 'New page')

@section('content')

<form method="POST"
      action="{{ $editing ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'required' => true, 'value' => $page->title_my])
            @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $page->title_en])
            @include('partials.field', ['name' => 'slug', 'label' => 'Slug', 'value' => $page->slug,
                'placeholder' => 'Leave blank to generate from the title'])
            @include('partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $page->sort_order])
        </div>

        @include('partials.field', ['name' => 'meta_description', 'label' => 'Meta description',
            'value' => $page->meta_description, 'col' => 2,
            'placeholder' => 'Used as the search-engine description for this page'])
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-1 text-sm font-semibold text-stone-900">Body</h2>
        <p class="mb-4 text-xs text-stone-500">Plain text - blank lines become new paragraphs on the public page.</p>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'body_my', 'label' => 'Body (Burmese)', 'type' => 'textarea', 'value' => $page->body_my])
            @include('partials.field', ['name' => 'body_en', 'label' => 'Body (English)', 'type' => 'textarea', 'value' => $page->body_en])
        </div>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))
                   class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
            <span class="text-sm text-stone-700">Published on the public site</span>
        </label>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pages.index') }}"
               class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $editing ? 'Save changes' : 'Create page' }}
            </button>
        </div>
    </section>
</form>

@endsection
