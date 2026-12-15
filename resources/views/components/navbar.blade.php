@php
    $links = [['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')]];

    if (auth()->check()) {
        $links[] = ['label' => auth()->user()->name, 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard'), 'account' => true];
    } else {
        $links[] = ['label' => 'Log in', 'href' => route('login'), 'active' => request()->routeIs('login')];
        $links[] = ['label' => 'Register', 'href' => route('register'), 'active' => request()->routeIs('register')];
    }
@endphp

<header class="relative z-30 shrink-0 bg-slate-900 text-slate-100">
    {{-- app.js collapses [data-nav-links] into the offcanvas only when they no longer fit. --}}
    <nav class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3" aria-label="Main" data-nav>
        <a href="{{ route('home') }}" class="shrink-0 text-lg font-semibold tracking-tight text-white">{{ config('app.name') }}</a>

        <div class="flex shrink-0 items-center gap-1 whitespace-nowrap" data-nav-links>
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" @class(['rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-800', 'bg-slate-800 text-white' => $link['active'], 'text-slate-300' => ! $link['active'], 'border border-slate-600' => $link['account'] ?? false])>{{ $link['label'] }}</a>
            @endforeach
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-md px-3 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800">Log out</button>
                </form>
            @endauth
        </div>

        <button type="button" class="shrink-0 rounded-md p-2 text-slate-300 hover:bg-slate-800" data-offcanvas-open aria-controls="offcanvas" aria-expanded="false" aria-label="Open menu" hidden>
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </nav>

    {{-- Offcanvas (shown only while the links are collapsed) --}}
    <div id="offcanvas" hidden>
        <div class="fixed inset-0 z-40 bg-black/60" data-offcanvas-close></div>
        <aside class="fixed inset-y-0 right-0 z-50 flex w-72 max-w-[85%] flex-col gap-1 bg-slate-900 p-4 shadow-xl" role="dialog" aria-modal="true" aria-label="Menu">
            <div class="mb-4 flex items-center justify-between">
                <span class="font-semibold text-white">Menu</span>
                <button type="button" class="rounded-md p-2 text-slate-300 hover:bg-slate-800" data-offcanvas-close aria-label="Close menu">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" @class(['rounded-md px-3 py-2 text-base font-medium hover:bg-slate-800', 'bg-slate-800 text-white' => $link['active'], 'text-slate-300' => ! $link['active'], 'border border-slate-600' => $link['account'] ?? false])>{{ $link['label'] }}</a>
            @endforeach
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full rounded-md px-3 py-2 text-left text-base font-medium text-slate-300 hover:bg-slate-800">Log out</button>
                </form>
            @endauth
        </aside>
    </div>
</header>
