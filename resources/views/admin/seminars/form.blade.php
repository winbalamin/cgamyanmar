@extends('layouts.admin')

@php($editing = $seminar->exists)

@section('title', $editing ? 'Edit seminar' : 'New seminar')
@section('heading', $editing ? 'Edit seminar' : 'New seminar')

@section('content')

<form method="POST"
      action="{{ $editing ? route('admin.seminars.update', $seminar) : route('admin.seminars.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Schedule</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'event_date', 'label' => 'Date', 'type' => 'date', 'required' => true,
                'value' => $seminar->event_date?->format('Y-m-d')])
            @include('partials.field', ['name' => 'code', 'label' => 'Code', 'value' => $seminar->code,
                'placeholder' => '202612'])
            @include('partials.field', ['name' => 'format', 'label' => 'Format', 'required' => true,
                'value' => $seminar->format, 'placeholder' => 'Zoom / In-person / Hybrid'])
            @include('partials.field', ['name' => 'cpd_hours', 'label' => 'CPD hours', 'type' => 'number',
                'value' => $seminar->cpd_hours, 'placeholder' => '3'])
            @include('partials.field', ['name' => 'attendees', 'label' => 'Attendees', 'type' => 'number',
                'value' => $seminar->attendees])
            @include('partials.field', ['name' => 'registration_url', 'label' => 'Registration URL',
                'value' => $seminar->registration_url, 'placeholder' => 'https://cpd.cgamyanmar.org/register'])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-1 text-sm font-semibold text-stone-900">Title &amp; speaker</h2>
        <p class="mb-4 text-xs text-stone-500">Fill in both languages — the site falls back to whichever is present.</p>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'value' => $seminar->title_my])
            @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $seminar->title_en])
            @include('partials.field', ['name' => 'speaker_my', 'label' => 'Speaker (Burmese)', 'value' => $seminar->speaker_my])
            @include('partials.field', ['name' => 'speaker_en', 'label' => 'Speaker (English)', 'value' => $seminar->speaker_en])
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Summary</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'summary_my', 'label' => 'Summary (Burmese)', 'type' => 'textarea',
                'value' => $seminar->summary_my])
            @include('partials.field', ['name' => 'summary_en', 'label' => 'Summary (English)', 'type' => 'textarea',
                'value' => $seminar->summary_en])
        </div>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $seminar->is_published))
                   class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
            <span class="text-sm text-stone-700">Published on the public site</span>
        </label>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.seminars.index') }}"
               class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $editing ? 'Save changes' : 'Create seminar' }}
            </button>
        </div>
    </section>
</form>

@endsection
