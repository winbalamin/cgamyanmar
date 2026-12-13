@extends('layouts.public')

@section('title', __('ui.about.title'))
@section('meta_description', __('ui.about.subtitle'))

@section('content')

{{-- Page header --}}
<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-stone-800">{{ __('ui.nav.home') }}</a>
            <span>/</span>
            <span class="text-stone-700">{{ __('ui.nav.about') }}</span>
        </nav>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900 sm:text-4xl">{{ __('ui.about.title') }}</h1>
        <p class="mt-2 max-w-2xl text-stone-600">{{ __('ui.about.subtitle') }}</p>
    </div>
</div>

<div class="mx-auto max-w-7xl px-6 py-14">
    <div class="grid gap-12 lg:grid-cols-3">

        {{-- Narrative --}}
        <div class="lg:col-span-2">
            <h2 class="font-serif text-2xl font-bold text-stone-900">{{ __('ui.about.history') }}</h2>
            <div class="prose-cga mt-4 text-stone-700">
                @if ($page?->getBody())
                    {!! nl2br(e($page->getBody())) !!}
                @else
                    <p>ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ) ကို ၁၉၅၄ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် စတင်တည်ထောင်ခဲ့ရာ ၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် အသင်းကြီး၏ သက်တမ်းမှာ ၇၃ နှစ် ပြည့်မြောက်ခဲ့ပြီ ဖြစ်ပါသည်။</p>
                    <p>၇၃ နှစ်တာကာလသည် အချိန်ကာလတစ်ခုကို ဖြတ်သန်းခဲ့ခြင်းမျှသာမဟုတ်ဘဲ မျိုးဆက်အဆက်ဆက်၏ ကြိုးပမ်းအားထုတ်မှု၊ ပညာရပ်ဆိုင်ရာ ကတိကဝတ်နှင့် အသင်းသားများ၏ စည်းလုံးညီညွတ်မှုတို့၏ ရလဒ်ဖြစ်ပါသည်။</p>
                    <p>ယနေ့ အသင်းကြီးသည် ဂုဏ်သိက္ခာရှိစွာ ဆက်လက်ရပ်တည်နိုင်ခြင်းမှာ အသင်းကို စတင်တည်ထောင်ခဲ့ကြသော ပုဂ္ဂိုလ်များ၊ ယခင်ကာလများတွင် ဦးဆောင်ခဲ့ကြသော အလုပ်အမှုဆောင်များနှင့် အသင်းသားများအားလုံး၏ ပံ့ပိုးမှုကြောင့် ဖြစ်ပါသည်။</p>
                    <p>၂၀၂၆ ခုနှစ်အတွင်း အသင်းကြီး၏ အဓိကရည်ရွယ်ချက်များဖြစ်သော ဝါဏိဇ္ဇဘာသာရပ်ဆိုင်ရာ ပညာဗဟုသုတများ ပြန့်ပွားတိုးတက်စေရန်၊ ဝါဏိဇ္ဇဘွဲ့ရ အသင်းသားများအချင်းချင်း စည်းလုံးညီညွတ်မှု ပိုမိုခိုင်မာစေရန်၊ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ အပြန်အလှန် ဖလှယ်နိုင်ရန်နှင့် လူမှုကူညီရေးလုပ်ငန်းများတွင် အပြန်အလှန် ပူးပေါင်းဆောင်ရွက်နိုင်ရန် ရည်ရွယ်သည့် လုပ်ငန်းများကို ဆောင်ရွက်ခဲ့ပါသည်။</p>
                @endif
            </div>

            {{-- Milestones --}}
            @if ($milestones->isNotEmpty())
                <h2 class="mt-14 font-serif text-2xl font-bold text-stone-900">{{ __('ui.about.milestones') }}</h2>
                <ol class="mt-6 space-y-0 border-l-2 border-stone-200">
                    @foreach ($milestones as $milestone)
                        <li class="relative pb-8 pl-8 last:pb-0">
                            <span class="absolute -left-[7px] top-1.5 h-3 w-3 rounded-full border-2 border-white bg-brand-500 ring-1 ring-brand-200"></span>
                            <div class="font-mono text-xs font-semibold text-brand-700">{{ $milestone->year }}</div>
                            <div class="mt-1 font-medium text-stone-900">{{ $milestone->getTitle() }}</div>
                            @if ($milestone->getDescription())
                                <p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $milestone->getDescription() }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        {{-- Sidebar: facts --}}
        <aside>
            <div class="rounded-xl border border-stone-200 bg-white p-6">
                <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.about.facts') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    @foreach ($facts as $fact)
                        @php($value = \App\Models\Setting::get($fact['key']))
                        @if ($value)
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-stone-500">{{ $fact['label'][app()->getLocale()] ?? $fact['label']['en'] }}</dt>
                                <dd class="mt-0.5 leading-relaxed text-stone-800">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>

            {{-- More pages --}}
            @if ($pages->isNotEmpty())
                <div class="mt-5 rounded-xl border border-stone-200 bg-white p-6">
                    <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.about.objectives') }}</h2>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($pages as $other)
                            <li>
                                <a href="{{ route('pages.show', $other) }}"
                                   class="flex items-center justify-between gap-3 rounded-lg border border-stone-200 px-3 py-2.5 hover:border-brand-300 hover:bg-brand-50/40">
                                    <span class="min-w-0 truncate font-medium text-stone-800">{{ $other->getTitle() }}</span>
                                    <span class="shrink-0 text-brand-700">&rsaquo;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Annual reports --}}
            <div class="mt-5 rounded-xl border border-stone-200 bg-white p-6">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="font-serif text-lg font-bold text-stone-900">{{ __('ui.about.reports') }}</h2>
                    <a href="{{ route('reports.index') }}" class="text-xs font-medium text-brand-700 hover:text-brand-800">
                        {{ __('ui.common.view_all') }}
                    </a>
                </div>
                @if ($reports->isEmpty())
                    <p class="mt-3 text-sm text-stone-500">{{ __('ui.about.no_reports') }}</p>
                @else
                    <ul class="mt-4 space-y-2">
                        @foreach ($reports as $report)
                            <li>
                                <a href="{{ route('reports.show', $report) }}"
                                   class="flex items-center justify-between gap-3 rounded-lg border border-stone-200 px-3 py-2.5 text-sm hover:border-brand-300 hover:bg-brand-50/40">
                                    <span class="min-w-0">
                                        <span class="block truncate font-medium text-stone-800">{{ $report->getTitle() }}</span>
                                        <span class="text-xs text-stone-500">{{ $report->year }}</span>
                                    </span>
                                    <span class="shrink-0 text-brand-700">&rsaquo;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="mt-5 rounded-xl bg-stone-900 p-6 text-stone-300">
                <h2 class="font-serif text-lg font-bold text-white">{{ __('ui.home.cpd_title') }}</h2>
                <p class="mt-2 text-sm leading-relaxed">{{ __('ui.home.cpd_body') }}</p>
                <a href="{{ config('cga.cpd_url') }}" target="_blank" rel="noopener"
                   class="mt-4 inline-block rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-400">
                    {{ __('ui.home.cpd_cta') }} ↗
                </a>
            </div>
        </aside>
    </div>
</div>

@endsection
