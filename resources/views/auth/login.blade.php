<x-guest-layout>
    <a href="/"
        class="underline text-sm text-pink-600 hover:text-pink-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
        &larr; Go Back
    </a>

    <div class="mb-4 text-center">
        <h2 class="text-2xl font-bold text-pink-700">Staff Login</h2>
        <p class="text-sm text-pink-500 mt-1">Please log in to access your dashboard.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-pink-700" />
            <x-text-input id="email"
                class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200 focus:ring-opacity-50"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-600" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-pink-700" />
            <x-text-input id="password"
                class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring focus:ring-pink-200 focus:ring-opacity-50"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-600" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-pink-300 text-pink-600 shadow-sm focus:ring-pink-500" name="remember">
                <span class="ms-2 text-sm text-pink-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            <h1></h1>

            <div class="flex items-center">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-pink-600 hover:text-pink-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3 bg-pink-600 hover:bg-pink-700 focus:ring-pink-500">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>
