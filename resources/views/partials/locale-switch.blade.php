{{-- Language switcher. $tone: 'light' on white backgrounds, 'dark' on the top bar. --}}
@php($current = app()->getLocale())
<div class="inline-flex items-center rounded-full border p-0.5 text-xs font-semibold
            {{ ($tone ?? 'light') === 'dark' ? 'border-stone-700 bg-stone-800' : 'border-stone-200 bg-stone-100' }}">
    @foreach (config('cga.locales') as $code => $meta)
        <a href="{{ route('locale.switch', $code) }}"
           @class([
               'rounded-full px-2.5 py-1 transition',
               'bg-white text-stone-900 shadow-sm' => $code === $current && ($tone ?? 'light') !== 'dark',
               'bg-amber-500 text-white' => $code === $current && ($tone ?? 'light') === 'dark',
               'text-stone-500 hover:text-stone-900' => $code !== $current && ($tone ?? 'light') !== 'dark',
               'text-stone-400 hover:text-white' => $code !== $current && ($tone ?? 'light') === 'dark',
           ])
           hreflang="{{ $code }}">{{ $meta['short'] }}</a>
    @endforeach
</div>
