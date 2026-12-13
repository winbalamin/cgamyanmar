@extends('layouts.admin')

@php($editing = $report->exists)

@section('title', $editing ? 'Edit annual report' : 'New annual report')
@section('heading', $editing ? 'Edit annual report' : 'New annual report')

@section('content')

<form method="POST" enctype="multipart/form-data"
      action="{{ $editing ? route('admin.reports.update', $report) : route('admin.reports.store') }}"
      class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'year', 'label' => 'Year', 'type' => 'number', 'required' => true,
                'value' => $report->year])
            @include('partials.field', ['name' => 'title_my', 'label' => 'Title (Burmese)', 'required' => true,
                'value' => $report->title_my])
            @include('partials.field', ['name' => 'title_en', 'label' => 'Title (English)', 'value' => $report->title_en])
        </div>

        <div class="mt-4">
            <label for="f_file" class="block text-sm font-medium text-stone-700">
                Report document <span class="text-xs font-normal text-stone-400">(PDF or Word, max 25 MB)</span>
            </label>
            <input id="f_file" type="file" name="file" accept=".pdf,.doc,.docx"
                   class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white text-sm text-stone-700 file:mr-3 file:cursor-pointer file:border-0 file:bg-stone-100 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-stone-700 hover:file:bg-stone-200">
            @error('file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

            @if ($report->file_path)
                <p class="mt-2 text-xs text-stone-500">
                    Current file:
                    <a href="{{ $report->file_url }}" target="_blank" class="font-medium text-brand-700 hover:text-brand-800">
                        {{ basename($report->file_path) }}
                    </a>
                    — uploading a new file replaces it.
                </p>
            @endif
        </div>
    </section>

    <section class="rounded-xl border border-stone-200 bg-white p-5">
        <h2 class="mb-4 text-sm font-semibold text-stone-900">Summary</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @include('partials.field', ['name' => 'summary_my', 'label' => 'Summary (Burmese)', 'type' => 'textarea',
                'value' => $report->summary_my])
            @include('partials.field', ['name' => 'summary_en', 'label' => 'Summary (English)', 'type' => 'textarea',
                'value' => $report->summary_en])
        </div>
    </section>

    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <label class="flex cursor-pointer items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $report->is_published))
                   class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-300">
            <span class="text-sm text-stone-700">Published on the public site</span>
        </label>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reports.index') }}"
               class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                {{ $editing ? 'Save changes' : 'Create report' }}
            </button>
        </div>
    </section>
</form>

@endsection
