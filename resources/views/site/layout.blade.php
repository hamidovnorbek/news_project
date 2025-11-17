<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Welcome') - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-gray-900">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                </div>

                <!-- Main Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}"
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('/') ? 'text-blue-600 bg-blue-50' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('news.index') }}"
                       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('news.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                        News
                    </a>

                    @if(isset($menus) && $menus->count() > 0)
                        @foreach($menus as $menu)
                            @include('site.components.menu-item', ['menu' => $menu])
                        @endforeach
                    @endif
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button"
                            class="text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600"
                            x-data="{ open: false }"
                            @click="open = !open">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="md:hidden" x-data="{ open: false }" x-show="open" x-transition>
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-gray-50">
                <a href="{{ url('/') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-100 {{ request()->is('/') ? 'text-blue-600 bg-blue-50' : '' }}">
                    Home
                </a>
                <a href="{{ route('news.index') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-100 {{ request()->routeIs('news.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                    News
                </a>

                @if(isset($menus) && $menus->count() > 0)
                    @foreach($menus as $menu)
                        @include('site.components.mobile-menu-item', ['menu' => $menu])
                    @endforeach
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">{{ config('app.name') }}</h3>
                    <p class="text-gray-300">Your trusted source for the latest news and updates.</p>
                </div>

                <div>
                    <h4 class="text-md font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="{{ url('/') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white">News</a></li>
                        @if(isset($menus) && $menus->count() > 0)
                            @foreach($menus->take(3) as $menu)
                                <li>
                                    <a href="{{ $menu->url ?: route('menu.show', $menu->slug) }}"
                                       class="hover:text-white">{{ $menu->title }}</a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <div>
                    <h4 class="text-md font-semibold mb-4">Contact</h4>
                    <p class="text-gray-300">
                        Built with Laravel<br>
                        Admin Panel Available
                    </p>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
