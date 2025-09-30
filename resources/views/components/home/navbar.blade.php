<nav class="relative z-50 h-16 sm:h-20 md:h-24 select-none" x-data="{ showMenu: false }">
    <div
        class="container flex relative justify-between items-center mx-auto h-full font-medium border-b border-gray-200 px-4 sm:px-4 md:px-2 lg:px-0"
    >
        <!-- Logo Section -->
        <div class="flex justify-start items-center w-auto h-full">
            <a href="/" class="flex items-center py-2 space-x-2 font-extrabold text-gray-900">
                <span
                    class="flex justify-center items-center w-6 h-6 sm:w-8 sm:h-8 text-white bg-gray-900 rounded-full"
                >
                    <svg
                        class="w-auto h-3 sm:h-5 -translate-y-px"
                        viewBox="0 0 69 66"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="m31.2 12.2-3.9 12.3-13.4.5-13.4.5 10.7 7.7L21.8 41l-3.9 12.1c-2.2 6.7-3.8 12.4-3.6 12.5.2.2 5-3 10.6-7.1 5.7-4.1 10.9-7.2 11.5-6.8.6.4 5.3 3.8 10.5 7.5 5.2 3.8 9.6 6.6 9.8 6.4.2-.2-1.4-5.8-3.6-12.5l-3.9-12.2 8.5-6.2c14.7-10.6 14.8-9.6-.4-9.7H44.2L40 12.5C37.7 5.6 35.7 0 35.5 0c-.3 0-2.2 5.5-4.3 12.2Z"
                            fill="currentColor"
                        />
                    </svg>
                </span>
                <span class="text-lg sm:text-xl">LOGO</span>
            </a>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center justify-center flex-1">
            <div class="flex items-center space-x-6 lg:space-x-8">
                <x-home.nav-link href="/" :active="request()->is('/')">Home</x-home.nav-link>
                <x-home.nav-link href="/blog" :active="request()->is('blog')">Blog</x-home.nav-link>
                <x-home.nav-link href="/about" :active="request()->is('about')">About</x-home.nav-link>
                <x-home.nav-link href="/contact" :active="request()->is('contact')">Contact</x-home.nav-link>
            </div>
        </div>

        <!-- Desktop Auth/Profile -->
        <div class="hidden md:flex items-center space-x-4">
            @auth
                <!-- Profile Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center px-4 py-2 text-gray-700 hover:text-black transition-colors"
                    >
                        <img
                            src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/default-avatar.jpg') }}"
                            alt="{{ Auth::user()->name }}"
                            class="w-8 h-8 rounded-full mr-2"
                        >
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-20"
                    >
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>   
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-black transition-colors">Sign In</a>
                <a
                    href="{{ route('register') }}"
                    class="px-6 py-3 text-sm font-medium text-white bg-gray-900 rounded-full hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-800 transition-colors"
                >
                    Sign Up
                </a>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button
            @click="showMenu = !showMenu"
            class="md:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 transition-colors"
        >
            <svg
                class="w-6 h-6 text-gray-700"
                x-show="!showMenu"
                fill="none"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >
                <path d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg
                class="w-6 h-6 text-gray-700"
                x-show="showMenu"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                ></path>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div
        class="md:hidden"
        x-show="showMenu"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
    >
        <div class="absolute top-full left-0 w-full bg-white border-b border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <!-- Navigation Links -->
                <div class="space-y-3">
                    <x-home.nav-link href="/" :active="request()->is('/')" class="block py-2 text-lg font-medium">Home</x-home.nav-link>
                    <x-home.nav-link href="/blog" :active="request()->is('blog')" class="block py-2 text-lg font-medium">Blog</x-home.nav-link>
                    <x-home.nav-link href="/about" :active="request()->is('about')" class="block py-2 text-lg font-medium">About</x-home.nav-link>
                    <x-home.nav-link href="/contact" :active="request()->is('contact')" class="block py-2 text-lg font-medium">Contact</x-home.nav-link>
                </div>

                <!-- Auth / Profile (Mobile) -->
                <div class="mt-4 border-t border-gray-100 space-y-3">
                    @auth
                        <!-- Dropdown Profile (Mobile) -->
                        <div x-data="{ open: false }" class="relative">
                            <button
                                @click="open = !open"
                                class="flex items-center w-full py-3 px-4 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
                            >
                                <img
                                    src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/default-avatar.jpg') }}"
                                    alt="{{ Auth::user()->name }}"
                                    class="w-8 h-8 rounded-full mr-2"
                                >
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="ml-auto w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown menu (mobile) -->
                            <div
                                x-show="open"
                                @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-20"
                            >
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="block w-full py-3 text-center text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Sign In</a>
                        <a href="{{ route('register') }}" class="block w-full py-3 text-center text-white bg-gray-900 rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-800 transition-colors">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>
