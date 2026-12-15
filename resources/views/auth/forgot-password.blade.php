<x-layouts.app title="Forgot password">
    <x-card title="Forgot your password?">
        <p class="mb-4 text-sm text-slate-600">Enter your email address and we will send you a link to choose a new password.</p>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <x-input name="email" label="Email" type="email" required autofocus autocomplete="username" />

            <button class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Email reset link</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">
            <a href="{{ route('login') }}" class="font-medium text-sky-700 hover:underline">Back to log in</a>
        </p>
    </x-card>
</x-layouts.app>
