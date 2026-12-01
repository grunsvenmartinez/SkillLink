<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Create account</p>
        <h1 class="mt-2 font-display text-3xl font-bold uppercase tracking-wide text-cream">Register</h1>
        <p class="mt-2 text-sm text-sage">Join SkillLink Campus as a student or as a peer tutor.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-1 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="mt-1 block w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-5">
            <x-input-label :value="__('Register as')" />

            <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <label class="relative block cursor-pointer">
                    <input type="radio" name="role" value="student" class="peer sr-only"
                            @checked(old('role', 'student') === 'student')>
                    <span class="block h-full rounded-xl border border-sage/25 bg-ink/40 p-4 transition duration-150 peer-checked:border-accent peer-checked:bg-accent/10 peer-focus:ring-2 peer-focus:ring-accent/60">
                        <span class="block font-display text-base font-bold uppercase tracking-wider text-cream">Student</span>
                        <span class="mt-1 block text-xs leading-relaxed text-sage">Find a tutor and book sessions.</span>
                    </span>
                </label>

                <label class="relative block cursor-pointer">
                    <input type="radio" name="role" value="tutor" class="peer sr-only"
                            @checked(old('role') === 'tutor')>
                    <span class="block h-full rounded-xl border border-sage/25 bg-ink/40 p-4 transition duration-150 peer-checked:border-accent peer-checked:bg-accent/10 peer-focus:ring-2 peer-focus:ring-accent/60">
                        <span class="block font-display text-base font-bold uppercase tracking-wider text-cream">Tutor</span>
                        <span class="mt-1 block text-xs leading-relaxed text-sage">List subjects and set your availability.</span>
                    </span>
                </label>
            </div>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm text-sage underline decoration-sage/40 underline-offset-4 transition hover:text-cream" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button>
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
