@props(['title'])

<div class="mx-auto w-full max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <h1 class="mb-6 text-xl font-semibold">{{ $title }}</h1>
    {{ $slot }}
</div>
