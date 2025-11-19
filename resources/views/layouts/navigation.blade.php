<nav x-data="{ open: false }" class="bg-[#151515]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Left Section: Logo and Name -->
            <div class="shrink-0 flex items-center">
                <a href="/" class="flex items-center">
                    <x-application-logo class="block h-9 w-auto fill-current text-white" />
                    <div class="text-white text-lg font-semibold ml-2">FuturestepJobs</div>
                </a>
            </div>

            <!-- Center Section: Navigation Links -->
            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex flex-grow justify-center">
                @auth
                <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    {{ __('Home') }}
                </x-nav-link>
                <x-nav-link :href="route('jobs.index')" :active="request()->routeIs('jobs.index')">
                    {{ __('Browse Jobs') }}
                </x-nav-link>
                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')">
                    {{ __('Browse Users') }}
                </x-nav-link>
                <x-nav-link :href="route('jobs.create')" :active="request()->routeIs('jobs.create')">
                    {{ __('Post Job') }}
                </x-nav-link>
                <x-nav-link :href="route('profile.show')" :active="request()->routeIs('profile.show')">
                    {{ __('Profile') }}
                </x-nav-link>
                @endauth
                @guest
                <x-nav-link :href="route('Welcome')" :active="request()->routeIs('Welcome')">
                    {{ __('Home') }}
                </x-nav-link>
                <x-nav-link :href="route('help')" :active="request()->routeIs('help')">
                    {{ __('Help Center') }}
                </x-nav-link>
                <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                    {{ __('Contact') }}
                </x-nav-link>
                @endguest
            </div>

            <!-- Right Section: Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 bg-[#1E1E1E]">
                @auth
                <x-dropdown align="right" width="48" contentClasses="py-1 bg-[#1E1E1E]">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-[#151515] hover:text-[#fbbf24] focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name ?? 'Guest' }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#1E1E1E] rounded-md shadow-lg">
                            <x-dropdown-link :href="route('jobs.my')" class="text-white hover:text-[#fbbf24] bg-[#1E1E1E]">
                                {{ __('My Jobs') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('applications.index')" class="text-white hover:text-[#fbbf24] bg-[#1E1E1E]">
                                {{ __('My Applications') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')" class="text-white hover:text-[#fbbf24] bg-[#1E1E1E]">
                                {{ __('Edit Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();" class="text-white hover:text-[#fbbf24] bg-[#1E1E1E]">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
                @endauth
                @guest
                <a href="{{ route('signup') }}" class="text-gray-300 hover:text-yellow-400 transition-colors">Sign up</a>
                <a href="{{ route('signin') }}" class="bg-yellow-400 text-gray-900 px-4 py-2 rounded-md hover:bg-yellow-300 transition-colors font-medium">Sign in</a>
                @endguest
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-[#1E1E1E] focus:outline-none focus:bg-[#1E1E1E] focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6 text-white" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#1E1E1E]">
        <div class="space-y-1">
            @auth
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="px-4 py-2">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('jobs.index')" :active="request()->routeIs('jobs.index')" class="px-4 py-2">
                {{ __('Browse Jobs') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')" class="px-4 py-2">
                {{ __('Browse Users') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('jobs.create')" :active="request()->routeIs('jobs.create')" class="px-4 py-2">
                {{ __('Post Job') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.show')" :active="request()->routeIs('profile.show')" class="px-4 py-2">
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('jobs.my')" :active="request()->routeIs('jobs.my')" class="px-4 py-2">
                {{ __('My Jobs') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.index')" class="px-4 py-2">
                {{ __('My Applications') }}
            </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="mt-1">
            @auth
            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="px-4 py-2">
                    {{ __('Edit Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="px-4 py-2">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
            @endauth
            @guest
            <div class="space-y-1">
                <x-responsive-nav-link :href="route('Welcome')" :active="request()->routeIs('Welcome')" class="px-4 py-2">
                    {{ __('Home') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('help')" :active="request()->routeIs('help')" class="px-4 py-2">
                    {{ __('Help Center') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')" class="px-4 py-2">
                    {{ __('Contact') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('signup')" class="px-4 py-2">
                    {{ __('Sign up') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('signin')" class="px-4 py-2">
                    {{ __('Sign in') }}
                </x-responsive-nav-link>
            </div>
            @endguest
        </div>
    </div>
</nav>
