<x-layouts.app title="Verify email">
    <x-card title="Verify your email address">
        <p class="mb-4 text-sm text-slate-600">
            Thanks for signing up! Please click the link we emailed to <strong>{{ auth()->user()->email }}</strong> to verify your address. If you did not receive it, we can send another.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Resend verification email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <button class="text-sm font-medium text-sky-700 hover:underline">Log out</button>
        </form>
    </x-card>
</x-layouts.app>
