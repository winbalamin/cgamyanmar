{{-- Seminar card. $seminar, optional $upcoming. --}}
<article class="group flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white transition hover:border-brand-300 hover:shadow-md">
    <div class="flex items-center justify-between gap-3 border-b border-stone-100 bg-stone-50 px-5 py-3">
        <div class="flex items-baseline gap-2">
            <span class="font-serif text-2xl font-bold text-stone-900">{{ $seminar->event_date->format('d') }}</span>
            <span class="text-xs uppercase tracking-wide text-stone-500">{{ $seminar->event_date->format('M Y') }}</span>
        </div>
        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-medium text-brand-700">
            {{ $seminar->format }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="line-clamp-3 font-semibold leading-snug text-stone-900 group-hover:text-brand-700">
            {{ \Illuminate\Support\Str::limit($seminar->getTitle(), 130) }}
        </h3>

        @if ($seminar->getSpeaker())
            <p class="mt-3 line-clamp-2 text-xs leading-relaxed text-stone-500">
                <span class="font-medium text-stone-600">{{ __('ui.common.speaker') }}:</span>
                {{ \Illuminate\Support\Str::limit($seminar->getSpeaker(), 90) }}
            </p>
        @endif

        <div class="mt-auto flex flex-wrap items-center gap-3 pt-5 text-xs text-stone-500">
            @if ($seminar->cpd_hours)
                <span class="inline-flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    {{ rtrim(rtrim(number_format((float) $seminar->cpd_hours, 1), '0'), '.') }} {{ __('ui.common.hours') }}
                </span>
            @endif
            @if ($seminar->attendees)
                <span class="inline-flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-stone-300"></span>
                    {{ number_format($seminar->attendees) }} {{ __('ui.common.people') }}
                </span>
            @endif
        </div>

        <a href="{{ route('seminars.show', $seminar) }}"
           class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:text-brand-800">
            {{ __('ui.common.read_more') }} →
        </a>
    </div>
</article>
