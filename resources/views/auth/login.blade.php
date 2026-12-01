<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Welcome back</p>
        <h1 class="mt-2 font-display text-3xl font-bold uppercase tracking-wide text-cream">Log in</h1>
        <p class="mt-2 text-sm text-sage">Sign in to book a tutor or manage your sessions.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-1 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mt-4 block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-sage/40 bg-ink/50 text-accent shadow-sm focus:ring-accent" name="remember">
                <span class="ms-2 text-sm text-sage">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm text-sage underline decoration-sage/40 underline-offset-4 transition hover:text-cream" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <p class="mt-6 border-t border-sage/10 pt-4 text-center text-sm text-sage">
            No account yet?
            <a href="{{ route('register') }}" class="font-semibold text-accent underline underline-offset-4 hover:text-accent/80">Register</a>
        </p>
    </form>
</x-guest-layout>
