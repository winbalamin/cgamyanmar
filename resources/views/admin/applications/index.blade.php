@extends('layouts.admin')

@section('title', 'Applications')
@section('heading', 'Membership applications')

@section('content')

<div class="mb-4 flex flex-wrap items-center gap-2">
    @php($tabs = ['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])
    @foreach ($tabs as $value => $label)
        <a href="{{ route('admin.applications.index', array_filter(['status' => $value])) }}"
           class="rounded-full px-3 py-1.5 text-xs font-medium transition
                  {{ (string) $status === (string) $value
                      ? 'bg-stone-900 text-white'
                      : 'border border-stone-300 text-stone-600 hover:bg-stone-50' }}">
            {{ $label }}
            @if ($value === 'pending' && $pending)
                <span class="ml-1 rounded-full bg-amber-400 px-1.5 text-[10px] font-bold text-amber-950">{{ $pending }}</span>
            @endif
        </a>
    @endforeach
</div>

<div class="space-y-3">
    @forelse ($applications as $application)
        <article x-data="{ open: false }" class="overflow-hidden rounded-xl border border-stone-200 bg-white">
            <div class="flex flex-wrap items-center gap-3 px-5 py-3.5">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <h3 class="truncate text-sm font-semibold text-stone-900">{{ $application->name }}</h3>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium
                            {{ $application->status === 'pending' ? 'bg-amber-50 text-amber-700' : ($application->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700') }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                    <p class="mt-0.5 truncate text-xs text-stone-500">
                        {{ $application->email }}
                        @if ($application->phone) · {{ $application->phone }} @endif
                        · {{ $application->created_at->format('d M Y') }}
                    </p>
                </div>

                <button type="button" @click="open = !open"
                        class="shrink-0 rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-medium text-stone-600 hover:bg-stone-50">
                    <span x-text="open ? 'Hide' : 'Review'">Review</span>
                </button>
            </div>

            <div x-show="open" x-cloak class="border-t border-stone-100 bg-stone-50/60 px-5 py-4">
                <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
                    @foreach ([
                        'NRC' => $application->nrc,
                        'Degree' => $application->degree,
                        'Graduated' => $application->graduation_year,
                        'University' => $application->university,
                        'Occupation' => $application->occupation,
                        'Organisation' => $application->organisation,
                        'Address' => $application->address,
                    ] as $label => $value)
                        @if (filled($value))
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-stone-400">{{ $label }}</dt>
                                <dd class="text-stone-700">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>

                @if (filled($application->message))
                    <div class="mt-4">
                        <dt class="text-xs uppercase tracking-wide text-stone-400">Message</dt>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $application->message }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-end gap-3">
                        <div>
                            <label class="block text-xs uppercase tracking-wide text-stone-400">Status</label>
                            <select name="status"
                                    class="mt-1 rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
                                @foreach (['pending', 'approved', 'rejected'] as $value)
                                    <option value="{{ $value }}" @selected($application->status === $value)>{{ ucfirst($value) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-[16rem] flex-1">
                            <label class="block text-xs uppercase tracking-wide text-stone-400">Internal note</label>
                            <input type="text" name="admin_note" value="{{ $application->admin_note }}"
                                   placeholder="Visible to admins only"
                                   class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        </div>

                        <button type="submit"
                                class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                            Save
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" class="mt-3 border-t border-stone-200 pt-3"
                      onsubmit="return confirm('Delete this application permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Delete application</button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-stone-300 bg-white px-4 py-16 text-center text-sm text-stone-500">
            No applications{{ $status ? ' with that status' : '' }} yet.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $applications->links() }}</div>

@endsection
