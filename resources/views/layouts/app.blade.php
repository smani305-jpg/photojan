<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-[#fbf9f6]">
        <div class="min-h-screen flex flex-col">
            <!-- Premium Universal Nav -->
            <nav class="bg-white border-b border-gray-100 py-4 px-6 md:px-10 flex justify-between items-center shadow-sm relative z-50">
                <div class="flex items-center space-x-2">
                    <div class="uppercase tracking-[0.2em] text-[#2c2b2a] flex flex-col">
                        <a href="{{ route('feed') }}" class="text-xl font-semibold hover:opacity-80 transition" style="font-family: 'Playfair Display', serif;">PhotoJan</a>
                        <span class="text-[9px] text-gray-500 font-bold leading-none mt-1">CREATIVE STUDIO</span>
                    </div>
                </div>

                <div class="flex items-center space-x-6 text-[13px] font-semibold tracking-wide text-gray-600">
                    <a href="{{ route('feed') }}" class="hover:text-black transition">FEED</a>
                    <a href="{{ url('/dashboard') }}" class="hover:text-black transition">DASHBOARD</a>
                    
                    <!-- Advanced Dropdown mapped via AlpineJS -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
                        <div @click="open = ! open" class="flex items-center cursor-pointer hover:text-black hover:border-gray-300 transition space-x-2 border border-gray-200 rounded-full py-1.5 px-4 bg-gray-50 shadow-sm">
                            <span>{{ Auth::user()->name ?? 'User' }}</span>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </div>
                        <div x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 rounded-xl shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-2" style="display: none;">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition">Settings</a>
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 focus:outline-none transition">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-transparent pt-8 pb-2">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow pt-4 pb-12">
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-gray-100 py-8 text-center text-[10px] font-bold text-gray-400 tracking-widest uppercase mt-auto">
                © 2026 PHOTOJAN FROM ANTIGRAVITY · <a href="#" class="hover:text-gray-900 transition ml-2">Terms</a> · <a href="#" class="hover:text-gray-900 transition ml-2">Privacy</a>
            </footer>
        </div>
    </body>
</html>
