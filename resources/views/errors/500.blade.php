@extends('layouts.public')

@section('title', 'Something went wrong')
@section('meta_description', 'An unexpected error occurred.')

@section('content')
<section class="mx-auto flex max-w-3xl flex-col items-center px-6 py-28 text-center">
    <span class="font-serif text-7xl font-bold text-stone-300">500</span>

    <h1 class="mt-6 text-2xl font-semibold text-stone-900 sm:text-3xl">
        {{ app()->getLocale() === 'my' ? 'ခေတ္တချို့ယွင်းမှု ဖြစ်ပေါ်နေပါသည်' : 'Something went wrong' }}
    </h1>
    <p class="mt-3 max-w-md text-sm leading-relaxed text-stone-600" lang="{{ app()->getLocale() === 'my' ? 'my' : 'en' }}">
        {{ app()->getLocale() === 'my'
            ? 'ခေတ္တချို့ယွင်းမှု ဖြစ်ပေါ်နေပါသည်။ ခဏအကြာတွင် ပြန်လည်ကြိုးစားကြည့်ပါ။'
            : 'An unexpected error occurred on our side. Please try again in a moment.' }}
    </p>

    <a href="{{ route('home') }}"
       class="mt-8 rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">
        {{ app()->getLocale() === 'my' ? 'ပင်မစာမျက်နှာ' : 'Back to home' }}
    </a>
</section>
@endsection
