<!DOCTYPE html>
<html lang="en" class="h-full bg-stone-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · CGA Myanmar Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center p-6">

<div class="w-full max-w-sm">
    <div class="mb-8 text-center">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 font-serif text-xl font-bold text-white shadow-lg">CGA</span>
        <h1 class="mt-4 font-serif text-xl font-bold text-white">CGA Myanmar</h1>
        <p class="mt-1 text-xs text-stone-500">Content management</p>
    </div>

    <form method="POST" action="{{ route('admin.login.attempt') }}"
          class="rounded-2xl bg-white p-6 shadow-xl">
        @csrf

        <h2 class="text-base font-semibold text-stone-900">Sign in</h2>
        <p class="mt-1 text-xs text-stone-500">Administrator access only.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-5">
            <label for="email" class="block text-xs font-medium text-stone-600">Email</label>
            <input id="email" name="email" type="email" required autofocus
                   value="{{ old('email') }}"
                   class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
        </div>

        <div class="mt-4">
            <label for="password" class="block text-xs font-medium text-stone-600">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1.5 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-100">
        </div>

        <button type="submit"
                class="mt-6 w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">
            Sign in
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-stone-600">
        <a href="{{ route('home') }}" class="hover:text-stone-400">← Back to site</a>
    </p>
</div>

</body>
</html>
