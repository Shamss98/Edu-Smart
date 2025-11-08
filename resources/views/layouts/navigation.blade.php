<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50 ">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left side: Logo + Nav Links -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <h1 class="text-2xl font-bold text-blue-600">{{ __('nav.Title') }}</h1>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex space-x-8 sm:ms-10">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('nav.Home') }}
                    </x-nav-link>

                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        {{ __('nav.About') }}
                    </x-nav-link>

                    <x-nav-link :href="route('services')" :active="request()->routeIs('services')">
                        {{ __('nav.Services') }}
                    </x-nav-link>

                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                        {{ __('nav.Contact') }}
                    </x-nav-link>
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="inline-flex items-center gap-1 px-3 py-2 text-sm font-semibold text-gray-600 hover:text-blue-400 transition">
                            <span>{{ __('nav.Categories') }}</span>
                            <svg class="w-4 h-4 mt-[1px]" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-700 z-50">
                            <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.index')"
                                class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-300 hover:text-white transition">
                                {{ __('nav.Categories') }}
                            </x-nav-link>
                            <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.index')"
                                class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-300 hover:text-white transition">
                                {{ __('nav.Courses') }}
                            </x-nav-link>
                        </div>
                    </div>

                </div>
                <!-- Language Switcher -->
                <div class="flex items-center gap-3  px-3 py-2   ">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="px-3 py-1.5 rounded-full text-sm font-medium text-gray-700
                {{ app()->getLocale() == 'en'
                    ? 'bg-blue-600 text-white shadow-md'
                    : 'text-gray-400 hover:bg-gray-200 dark:text-gray-700 dark:hover:bg-gray-400' }}">
                        English
                    </a>

                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="px-3 py-1.5 rounded-full text-sm font-medium transition
                {{ app()->getLocale() == 'ar'
                    ? 'bg-blue-600 text-white shadow-md'
                    : 'text-gray-700 hover:bg-gray-200 dark:text-gray-700 dark:hover:bg-gray-400' }}">
                        العربية
                    </a>
                </div>
                <!-- Language Switcher -->
            </div>




            <!-- Right side: User Menu -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                @auth
                    @if (Auth::user()->image)
                        <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Profile Image"
                            class="w-8 h-8 rounded-full object-cover border border-gray-300">
                    @else
                        <img src="{{ asset('images/default-avatar.png') }}" alt="Default Image"
                            class="w-8 h-8 rounded-full object-cover border border-gray-300">
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md hover:text-gray-700 transition">
                                <div>{{ Auth::user()->name }}</div>
                                <svg class="ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('nav.Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('nav.Logout') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex space-x-4">
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Login</a>
                        <a href="{{ route('register') }}"
                            class="text-gray-600 hover:text-blue-600 font-medium">Register</a>
                    </div>
                @endauth
            </div>


            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <!-- Links -->
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ __('About') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('services')" :active="request()->routeIs('services')">
                {{ __('Services') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                {{ __('Contact') }}
            </x-responsive-nav-link>
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open"
                    class="inline-flex items-center gap-1 px-3 py-2 text-sm font-semibold text-gray-600 hover:text-blue-400 transition">
                    <span>{{ __('nav.Categories') }}</span>
                    <svg class="w-4 h-4 mt-[1px]" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- القائمة المنسدلة -->
                <div x-show="open" @click.away="open = false" x-transition
                    class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-700 z-50">
                    <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.index')"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-300 hover:text-white transition">
                        {{ __('nav.Categories') }}
                    </x-nav-link>
                    <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.index')"
                        class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-300 hover:text-white transition">
                        {{ __('nav.Courses') }}
                    </x-nav-link>
                </div>
            </div>

        </div>

        <!-- User Info -->
        @auth
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-3 border-t border-gray-200">
                <x-responsive-nav-link :href="route('login')">
                    {{ __('Login') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">
                    {{ __('Register') }}
                </x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>
