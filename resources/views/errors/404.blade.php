@extends('layouts.public')

@section('title', 'Page not found')
@section('meta_description', 'The page you were looking for could not be found.')

@section('content')
<section class="mx-auto flex max-w-3xl flex-col items-center px-6 py-28 text-center">
    <span class="font-serif text-7xl font-bold text-amber-500">404</span>

    <h1 class="mt-6 text-2xl font-semibold text-stone-900 sm:text-3xl">
        {{ app()->getLocale() === 'my' ? 'စာမျက်နှာ မတွေ့ပါ' : 'Page not found' }}
    </h1>
    <p class="mt-3 max-w-md text-sm leading-relaxed text-stone-600" lang="{{ app()->getLocale() === 'my' ? 'my' : 'en' }}">
        {{ app()->getLocale() === 'my'
            ? 'သင်ရှာဖွေနေသော စာမျက်နှာကို ရှာမတွေ့ပါ။ လိပ်စာ မှန်ကန်မှုကို ပြန်စစ်ကြည့်ပါ သို့မဟုတ် ပင်မစာမျက်နှာမှ ဆက်လက်ကြည့်ရှုပါ။'
            : 'The page you were looking for has moved or no longer exists. Check the address, or head back to the home page.' }}
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('home') }}"
           class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">
            {{ app()->getLocale() === 'my' ? 'ပင်မစာမျက်နှာ' : 'Back to home' }}
        </a>
        <a href="{{ route('contact.index') }}"
           class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
            {{ app()->getLocale() === 'my' ? 'ဆက်သွယ်ရန်' : 'Contact us' }}
        </a>
    </div>
</section>
@endsection
