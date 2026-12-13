@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Contact messages')

@section('content')

<div class="space-y-3">
    @forelse ($messages as $message)
        <article x-data="{ open: false }"
                 class="overflow-hidden rounded-xl border bg-white {{ $message->is_read ? 'border-stone-200' : 'border-brand-200' }}">
            <div class="flex items-start gap-3 px-5 py-3.5">
                <span class="mt-2 h-2 w-2 shrink-0 rounded-full {{ $message->is_read ? 'bg-stone-200' : 'bg-rose-500' }}"></span>

                <div class="min-w-0 flex-1">
                    <h3 class="truncate text-sm font-semibold text-stone-900">{{ $message->subject ?: '(no subject)' }}</h3>
                    <p class="mt-0.5 truncate text-xs text-stone-500">
                        {{ $message->name }} &lt;{{ $message->email }}&gt;
                        @if ($message->phone) · {{ $message->phone }} @endif
                        · {{ $message->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <button type="button" @click="open = !open"
                        class="shrink-0 rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-600 hover:bg-stone-50">
                    <span x-text="open ? 'Hide' : 'Read'">Read</span>
                </button>
            </div>

            <div x-show="open" x-cloak class="border-t border-stone-100 bg-stone-50/60 px-5 py-4">
                <p class="whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $message->message }}</p>

                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-stone-200 pt-3">
                    <form method="POST" action="{{ route('admin.messages.update', $message) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="is_read" value="{{ $message->is_read ? 0 : 1 }}">
                        <button type="submit"
                                class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-white">
                            Mark as {{ $message->is_read ? 'unread' : 'read' }}
                        </button>
                    </form>

                    <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject ?: 'Your message to CGA Myanmar') }}"
                       class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">
                        Reply by email
                    </a>

                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="ml-auto"
                          onsubmit="return confirm('Delete this message?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Delete</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-4 py-16 text-center text-sm text-stone-500">
            No messages yet.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $messages->links() }}</div>

@endsection
