{{-- Committee member card. $member. --}}
<div class="group overflow-hidden rounded-xl border border-stone-200 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
    <div class="flex items-center gap-4">
        @if ($member->photo)
            <img src="{{ $member->photo_url }}" alt="{{ $member->getName() }}"
                 class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-stone-100">
        @else
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-stone-100 to-stone-200 font-serif text-lg font-bold text-stone-500">
                {{ $member->initials }}
            </span>
        @endif

        <div class="min-w-0">
            <div class="truncate font-semibold text-stone-900" title="{{ $member->getName() }}">{{ $member->getName() }}</div>
            <div class="mt-0.5 text-xs font-medium text-brand-700">{{ $member->getPosition() }}</div>
        </div>
    </div>

    @if ($member->email)
        <a href="mailto:{{ $member->email }}" class="mt-3 block truncate text-xs text-stone-500 hover:text-stone-800">
            {{ $member->email }}
        </a>
    @endif
</div>
