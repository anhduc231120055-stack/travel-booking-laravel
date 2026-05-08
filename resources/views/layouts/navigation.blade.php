<nav x-data="{ open: false }" class="app-navbar">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 justify-between gap-4">
            <div class="flex min-w-0 items-center gap-5 lg:gap-8">
                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('home') }}" class="text-base font-semibold tracking-[0.22em] text-slate-950 lg:text-lg">
                        ADN TRAVEL
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('home') }}" class="nav-pill {{ request()->routeIs('home') ? 'nav-pill-active' : '' }}">
                        Trang chu
                    </a>
                    <a href="{{ route('tours.index') }}" class="nav-pill {{ request()->routeIs('tours.*') ? 'nav-pill-active' : '' }}">
                        Tours
                    </a>
                    <a href="{{ route('dashboard') }}" class="nav-pill {{ request()->routeIs('dashboard') || request()->routeIs('bookings.*') ? 'nav-pill-active' : '' }}">
                        My dashboard
                    </a>
                    @if (Auth::user()->isAdmin())
                        <x-dropdown align="left" width="56" contentClasses="bg-white/95 p-2 backdrop-blur">
                            <x-slot name="trigger">
                                <button class="nav-pill {{ request()->routeIs('admin.*') ? 'nav-pill-active' : '' }}">
                                    Quan tri
                                    <svg class="ms-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Dashboard</a>
                                <a href="{{ route('admin.tours.index') }}" class="mt-1 block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.tours.*') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Tours</a>
                                <a href="{{ route('admin.bookings.index') }}" class="mt-1 block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.bookings.*') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Bookings</a>
                                <a href="{{ route('admin.payments.index') }}" class="mt-1 block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.payments.*') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Payments</a>
                                <a href="{{ route('admin.reviews.index') }}" class="mt-1 block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.reviews.*') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Reviews</a>
                                <a href="{{ route('admin.users.index') }}" class="mt-1 block rounded-2xl px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('admin.users.*') ? 'bg-slate-950 text-white hover:bg-slate-900 hover:text-white' : '' }}">Users</a>
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden md:flex md:items-center md:ms-4">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white/90 px-3 py-2 text-sm font-medium leading-4 text-slate-700 shadow-sm transition duration-150 ease-in-out hover:border-slate-300 hover:text-slate-950 focus:outline-none lg:px-4 lg:py-2.5">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">
                                {{ Str::of(Auth::user()->name)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->join('') }}
                            </div>
                            <div class="hidden text-left lg:block">
                                <p class="font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs uppercase tracking-[0.18em] text-slate-400">{{ Auth::user()->role }}</p>
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Dang xuat
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white/90 p-2 text-slate-500 transition duration-150 ease-in-out hover:bg-slate-100 hover:text-slate-700 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/60 bg-white/95 shadow-[0_20px_40px_-30px_rgba(15,23,42,0.28)] md:hidden">
        <div class="space-y-1 px-4 pb-3 pt-3">
            <p class="mobile-menu-label">Dieu huong</p>
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Trang chu
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tours.index')" :active="request()->routeIs('tours.*')">
                Tours
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('bookings.*')">
                My dashboard
            </x-responsive-nav-link>

            @if (Auth::user()->isAdmin())
                <p class="mobile-menu-label">Quan tri</p>
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tours.index')" :active="request()->routeIs('admin.tours.*')">
                    Tours
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')">
                    Bookings
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                    Payments
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')">
                    Reviews
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    Users
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-slate-200 px-4 pb-3 pt-4">
            <div class="px-4">
                <div class="font-medium text-base text-slate-900">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Dang xuat
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
