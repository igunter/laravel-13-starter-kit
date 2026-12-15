<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-900 px-4 font-sans text-slate-100 antialiased">
    <main class="max-w-md text-center">
        <p class="text-7xl font-bold tracking-tight text-sky-400">@yield('code')</p>
        <h1 class="mt-4 text-2xl font-semibold text-white">@yield('title')</h1>
        <p class="mt-2 text-slate-400">@yield('message')</p>

        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ url('/') }}" class="rounded-md bg-sky-500 px-4 py-2 text-sm font-medium text-white hover:bg-sky-400">Go home</a>
            @hasSection('retry')
                <a href="javascript:location.reload()" class="rounded-md bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-600">Try again</a>
            @endif
        </div>
    </main>
</body>
</html>
