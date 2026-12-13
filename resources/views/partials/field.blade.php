{{--
    Reusable form field.
    $name, $label, optional $type (text|email|textarea|number), $required, $col (1|2), $value, $placeholder
--}}
@php
    $type = $type ?? 'text';
    $col = $col ?? 1;
    $id = 'f_' . str_replace(['[', ']'], ['_', ''], $name);
    $base = 'mt-1.5 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 transition';
    $state = $errors->has($name)
        ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-100'
        : 'border-stone-300 focus:border-brand-400 focus:ring-brand-100';
@endphp

<div @class(['sm:col-span-2' => $col === 2])>
    <label for="{{ $id }}" class="block text-sm font-medium text-stone-700">
        {{ $label }}
        @if (! empty($required))
            <span class="text-rose-500">*</span>
        @else
            <span class="text-xs font-normal text-stone-400">({{ __('ui.forms.optional') }})</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="5"
                  class="{{ $base }} {{ $state }}"
                  placeholder="{{ $placeholder ?? '' }}">{{ old($name, $value ?? '') }}</textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
               value="{{ old($name, $value ?? '') }}"
               @if (! empty($required)) required @endif
               class="{{ $base }} {{ $state }}"
               placeholder="{{ $placeholder ?? '' }}">
    @endif

    @error($name)
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>
