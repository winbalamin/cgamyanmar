@extends('layouts.admin')

@section('title', 'Settings')
@section('heading', 'Site settings')

@section('content')

<form method="POST" action="{{ route('admin.settings.update') }}" class="mx-auto max-w-4xl space-y-6">
    @csrf @method('PUT')

    @foreach ($groups as $key => $group)
        <section class="rounded-xl border border-stone-200 bg-white p-5">
            <div class="mb-4 flex items-baseline justify-between gap-3 border-b border-stone-100 pb-3">
                <h2 class="text-sm font-semibold text-stone-900">{{ $group['label']['en'] }}</h2>
                <span class="text-xs text-stone-400" lang="my">{{ $group['label']['my'] }}</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($group['fields'] as $fieldKey => $labels)
                    @php($isLong = str_contains($fieldKey, 'address') || str_contains($fieldKey, 'lead') || str_contains($fieldKey, 'title'))
                    @include('partials.field', [
                        'name'        => $fieldKey,
                        'label'       => $labels['en'],
                        'type'        => $isLong ? 'textarea' : 'text',
                        'value'       => $settings[$fieldKey] ?? '',
                    ])
                @endforeach
            </div>
        </section>
    @endforeach

    <section class="flex items-center justify-end gap-3 rounded-xl border border-stone-200 bg-white px-5 py-4">
        <a href="{{ route('admin.dashboard') }}"
           class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
            Cancel
        </a>
        <button type="submit"
                class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            Save settings
        </button>
    </section>
</form>

@endsection
