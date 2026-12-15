<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-dvh flex-col overflow-hidden bg-slate-50 font-sans text-slate-900 antialiased">
    <x-navbar />

    {{-- Only this area scrolls, so the scrollbar sits below the header and never shifts it. --}}
    <div class="flex flex-1 flex-col overflow-y-auto">
        <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">
            <x-flash />

            {{ $slot }}
        </main>

        <x-footer />
    </div>
</body>
</html>
