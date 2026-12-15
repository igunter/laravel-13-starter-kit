<x-layouts.app title="Log in">
    <x-card title="Log in">
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-input name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-input name="password" label="Password" type="password" required autocomplete="current-password" />

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Remember me
            </label>

            <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Log in</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">
            <a href="{{ route('password.request') }}" class="font-medium text-sky-700 hover:underline">Forgot your password?</a>
        </p>

        <p class="mt-2 text-center text-sm text-slate-600">
            No account? <a href="{{ route('register') }}" class="font-medium text-sky-700 hover:underline">Register</a>
        </p>
    </x-card>
</x-layouts.app>
