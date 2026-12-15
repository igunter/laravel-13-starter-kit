<x-layouts.app title="Register">
    <x-card title="Create an account">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <x-input name="name" label="Name" required autofocus autocomplete="name" />
            <x-input name="email" label="Email" type="email" required autocomplete="username" />
            <x-input name="password" label="Password" type="password" required autocomplete="new-password" />
            <x-input name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" />

            <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Register</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">
            Already registered? <a href="{{ route('login') }}" class="font-medium text-sky-700 hover:underline">Log in</a>
        </p>
    </x-card>
</x-layouts.app>
