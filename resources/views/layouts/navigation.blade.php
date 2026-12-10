<nav x-data="{ open: false }" class="border-b border-sage/10 bg-panel">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-8 w-8 text-accent" />
                        <span class="font-display text-lg font-bold uppercase tracking-[0.2em] text-cream">SkillLink</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if (Auth::user()->isStudent())
                        <x-nav-link :href="route('search.index')" :active="request()->routeIs('search.*') || request()->routeIs('tutors.show')">
                            {{ __('Find a tutor') }}
                        </x-nav-link>

                        <x-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')">
                            {{ __('My bookings') }}
                        </x-nav-link>

                        <x-nav-link :href="route('badges.index')" :active="request()->routeIs('badges.*')">
                            {{ __('Badges') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isTutor())
                        <x-nav-link :href="route('tutor.dashboard')" :active="request()->routeIs('tutor.dashboard')">
                            {{ __('Tutor tools') }}
                        </x-nav-link>

                        <x-nav-link :href="route('tutor.availability.index')" :active="request()->routeIs('tutor.availability.*')">
                            {{ __('Availability') }}
                        </x-nav-link>

                        <x-nav-link :href="route('tutor.requests.index')" :active="request()->routeIs('tutor.requests.*')">
                            {{ __('Requests') }}
                        </x-nav-link>

                        <x-nav-link :href="route('tutor.sessions.index')" :active="request()->routeIs('tutor.sessions.*')">
                            {{ __('Sessions') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isStudent() || Auth::user()->isTutor())
                        <x-nav-link :href="route('chats.index')" :active="request()->routeIs('chats.*')">
                            {{ __('Messages') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isAdviser())
                        <x-nav-link :href="route('adviser.report')" :active="request()->routeIs('adviser.*')">
                            {{ __('Activity report') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48" contentClasses="bg-panel border border-sage/15">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-lg border border-sage/20 bg-ink/40 px-3 py-2 text-sm font-medium leading-4 text-mint transition duration-150 ease-in-out hover:border-accent/50 hover:text-cream focus:outline-none">
                            <span class="font-display uppercase tracking-wider">{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4 fill-current text-sage" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-sage/10 px-4 py-2">
                            <p class="text-xs uppercase tracking-[0.2em] text-sage">{{ Auth::user()->role }}</p>
                            <p class="truncate text-sm text-mint">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-sage transition duration-150 ease-in-out hover:bg-ink/60 hover:text-cream focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            @if (Auth::user()->isStudent())
                <x-responsive-nav-link :href="route('search.index')" :active="request()->routeIs('search.*') || request()->routeIs('tutors.show')">
                    {{ __('Find a tutor') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')">
                    {{ __('My bookings') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('badges.index')" :active="request()->routeIs('badges.*')">
                    {{ __('Badges') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isTutor())
                <x-responsive-nav-link :href="route('tutor.dashboard')" :active="request()->routeIs('tutor.dashboard')">
                    {{ __('Tutor tools') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('tutor.availability.index')" :active="request()->routeIs('tutor.availability.*')">
                    {{ __('Availability') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('tutor.requests.index')" :active="request()->routeIs('tutor.requests.*')">
                    {{ __('Requests') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('tutor.sessions.index')" :active="request()->routeIs('tutor.sessions.*')">
                    {{ __('Sessions') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isStudent() || Auth::user()->isTutor())
                <x-responsive-nav-link :href="route('chats.index')" :active="request()->routeIs('chats.*')">
                    {{ __('Messages') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isAdviser())
                <x-responsive-nav-link :href="route('adviser.report')" :active="request()->routeIs('adviser.*')">
                    {{ __('Activity report') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-sage/10 pb-1 pt-4">
            <div class="px-4">
                <div class="font-display text-base uppercase tracking-wider text-cream">{{ Auth::user()->name }}</div>
                <div class="text-sm text-sage">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
