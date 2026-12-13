@extends('layouts.admin')

@php($editing = $milestone->exists)

@section('title', $editing ? 'Edit milestone' : 'New milestone')
@section('heading', $editing ? 'Edit milestone' : 'New milestone')

@section('content')

<form method="POST"
      action="{{ $editing ? route('admin.milestones.update', $milestone) : route('admin.milestones.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'year', 'label' => 'Year', 'required' => true,
                'value' => $milestone->year, 'placeholder' => '1954'])
            @include('partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number',
                'value' => $milestone->sort_order])
            @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'required' => true,
                'value' => $milestone->title_my])
            @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $milestone->title_en])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Description</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'description_my', 'label' => 'Description (Burmese)', 'type' => 'textarea',
                'value' => $milestone->description_my])
            @include('partials.field', ['name' => 'description_en', 'label' => 'Description (English)', 'type' => 'textarea',
                'value' => $milestone->description_en])
        </div>
    </section>

    <section class="flex items-center justify-end gap-3 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <a href="{{ route('admin.milestones.index') }}"
           class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
            Cancel
        </a>
        <button type="submit"
                class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            {{ $editing ? 'Save changes' : 'Create milestone' }}
        </button>
    </section>
</form>

@endsection
