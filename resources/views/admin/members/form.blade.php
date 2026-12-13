@extends('layouts.admin')

@php($editing = $member->exists)

@section('title', $editing ? 'Edit person' : 'Add person')
@section('heading', $editing ? 'Edit person' : 'Add person')

@section('content')

<form method="POST"
      action="{{ $editing ? route('admin.members.update', $member) : route('admin.members.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Name &amp; role</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'name_my', 'label' => 'Name (Burmese)', 'required' => true, 'value' => $member->name_my])
            @include('partials.field', ['name' => 'name_en', 'label' => 'Name (English)', 'value' => $member->name_en])
            @include('partials.field', ['name' => 'position_my', 'label' => 'Position (Burmese)', 'value' => $member->position_my])
            @include('partials.field', ['name' => 'position_en', 'label' => 'Position (English)', 'value' => $member->position_en])
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            <div>
                <label for="f_category" class="block text-sm font-medium text-stone-700">
                    Category <span class="text-rose-500">*</span>
                </label>
                <select id="f_category" name="category"
                        class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    @foreach (['patron' => 'Patron', 'executive' => 'Executive', 'committee' => 'Committee'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('category', $member->category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            @include('partials.field', ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'value' => $member->sort_order ?? 0])
            @include('partials.field', ['name' => 'phone', 'label' => 'Phone', 'value' => $member->phone])
        </div>

        <div class="mt-4">
            @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $member->email])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Short biography</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'bio_my', 'label' => 'Biography (Burmese)', 'type' => 'textarea', 'value' => $member->bio_my])
            @include('partials.field', ['name' => 'bio_en', 'label' => 'Biography (English)', 'type' => 'textarea', 'value' => $member->bio_en])
        </div>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active))
                   class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
            <span class="text-sm text-stone-700">Show on the public committee page</span>
        </label>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.members.index') }}"
               class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $editing ? 'Save changes' : 'Add person' }}
            </button>
        </div>
    </section>
</form>

@endsection
