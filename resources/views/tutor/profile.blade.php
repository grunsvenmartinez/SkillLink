<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Tutor tools</p>
                <h2 class="mt-1 font-display text-3xl font-bold uppercase tracking-wide text-cream">Tutor profile</h2>
            </div>

            <a href="{{ route('tutor.dashboard') }}" class="font-display text-xs font-bold uppercase tracking-[0.2em] text-accent hover:text-accent/80">
                Tutor home
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-5">
        <form method="POST" action="{{ route('tutor.profile.update') }}" class="card lg:col-span-3">
            @csrf
            @method('PUT')

            <p class="eyebrow">What students read</p>
            <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">Your introduction</h3>

            <div class="mt-5">
                <x-input-label for="headline" :value="__('Headline')" />
                <x-text-input id="headline" name="headline" type="text" class="mt-1 block w-full"
                                :value="old('headline', $tutor->headline)"
                                maxlength="120"
                                placeholder="4th year BSIT · Databases and web systems" />
                <p class="mt-1 text-xs text-sage">One line, 120 characters max.</p>
                <x-input-error :messages="$errors->get('headline')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="bio" :value="__('Bio')" />
                <textarea id="bio" name="bio" rows="6" maxlength="1000"
                            class="mt-1 block w-full rounded-lg border-sage/25 bg-ink/50 text-cream placeholder-sage/50 shadow-sm focus:border-accent focus:ring-accent"
                            placeholder="What do you tutor, and how do you run a session?">{{ old('bio', $tutor->bio) }}</textarea>
                <p class="mt-1 text-xs text-sage">1000 characters max.</p>
                <x-input-error :messages="$errors->get('bio')" class="mt-2" />
            </div>

            <div class="mt-6 flex items-center justify-end">
                <x-primary-button>{{ __('Save profile') }}</x-primary-button>
            </div>
        </form>

        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <p class="eyebrow">Preview</p>
                <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-cream">{{ $tutor->name }}</h3>
                <p class="mt-1 text-sm text-mint">{{ $tutor->headline ?: 'No headline yet' }}</p>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-sage">{{ $tutor->bio ?: 'Your bio will appear here.' }}</p>
            </div>

            <div class="card">
                <p class="eyebrow">Account details</p>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between gap-4 border-b border-sage/10 pb-2">
                        <dt class="text-sage">Name</dt>
                        <dd class="text-mint">{{ $tutor->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-sage">Email</dt>
                        <dd class="truncate text-mint">{{ $tutor->email }}</dd>
                    </div>
                </dl>
                <p class="mt-3 text-xs leading-relaxed text-sage">
                    Name, email and password are managed in
                    <a href="{{ route('profile.edit') }}" class="text-accent underline underline-offset-4">account settings</a>.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
