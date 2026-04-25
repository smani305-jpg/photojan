<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'PhotoJan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        [x-cloak] { display: none !important; }
    </style>
    {{ $head ?? '' }}
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex">

    <!-- Desktop Sidebar (Luxury Style) -->
    <aside class="hidden md:flex flex-col w-72 h-screen fixed border-r border-gray-100 bg-white pt-10 pb-6 px-6 justify-between z-50">
        <div>
            <!-- Logo (Hub Style) -->
            <a href="{{ route('hub') }}" class="block px-4 mb-12">
                <span class="font-black text-4xl tracking-tighter text-gray-900 group relative">
                    Photo<span class="text-indigo-600">Jan</span>
                    <span class="absolute -bottom-1 left-0 w-8 h-1.5 bg-gradient-to-r from-indigo-500 to-rose-500 rounded-full"></span>
                </span>
            </a>
            
            <nav class="space-y-3">
                <a href="{{ route('hub') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('hub') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100/50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-7 h-7 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('hub') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="text-lg font-black tracking-tight">Home Hub</span>
                </a>
                
                <a href="{{ route('customer.explore') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('customer.explore') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100/50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-7 h-7 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="text-lg font-black tracking-tight">Explore Feed</span>
                </a>

                <a href="{{ route('photographer.create') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('photographer.create') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100/50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-7 h-7 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-lg font-black tracking-tight">Create Listing</span>
                </a>
                
                <a href="{{ route('messages.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group relative {{ request()->routeIs('messages.*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100/50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-7 h-7 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('messages.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span class="text-lg font-black tracking-tight">Messages</span>
                    @if($unreadMessages > 0)
                        <span class="absolute top-4 right-6 px-2 py-0.5 bg-rose-500 text-white text-[10px] font-black rounded-full shadow-sm">
                            {{ $unreadMessages }}
                        </span>
                    @endif
                </a>

                <a href="#" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group text-gray-500 hover:bg-gray-50 hover:text-gray-900">
                    <svg class="w-7 h-7 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="text-lg font-black tracking-tight">Alerts</span>
                    <span class="absolute top-5 right-6 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white"></span>
                </a>
                
                <a href="{{ auth()->user()->role === 'photographer' ? route('photographer.dashboard') : route('customer.profile') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition-all duration-300 group {{ request()->is('photographer/dashboard') || request()->is('customer/profile') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100/50' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <div class="w-8 h-8 rounded-full p-[2px] bg-gradient-to-tr from-indigo-500 to-rose-500 shadow-sm transition-transform group-hover:scale-110">
                        <div class="w-full h-full bg-white rounded-full p-[1px] overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <span class="text-lg font-black tracking-tight">My Profile</span>
                </a>
            </nav>
        </div>

        <div class="space-y-3 px-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center space-x-4 p-4 rounded-2xl text-gray-400 hover:bg-rose-50 hover:text-rose-600 transition-all duration-300 group">
                    <svg class="w-7 h-7 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="text-lg font-black tracking-tight">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="w-full md:ml-64 min-h-screen pt-4 pb-20 md:pb-8 bg-gray-50 flex justify-center">
        {{ $slot }}
    </main>

    <!-- Mobile Bottom Navigation (Luxury Style) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-50 px-4 py-3">
        <div class="bg-white/90 backdrop-blur-2xl border border-white/20 shadow-[0_20px_50px_rgba(0,0,0,0.15)] rounded-[2.5rem] flex justify-between items-center px-6 py-2">
            <!-- Home -->
            <a href="{{ route('hub') }}" class="p-2 transition-all duration-300 {{ request()->routeIs('hub') ? 'text-indigo-600 scale-110' : 'text-gray-400 hover:text-gray-900' }}">
                <svg class="w-8 h-8" fill="{{ request()->routeIs('hub') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </a>
            
            <!-- Explore -->
            <a href="{{ route('customer.explore') }}" class="p-2 transition-all duration-300 {{ request()->routeIs('customer.explore') ? 'text-indigo-600 scale-110' : 'text-gray-400 hover:text-gray-900' }}">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </a>

            <!-- Create Button (Hub Style) -->
            <a href="{{ route('photographer.create') }}" class="relative -mt-12 flex flex-col items-center group">
                <div class="w-16 h-16 rounded-full p-[3px] bg-gradient-to-tr from-indigo-500 via-purple-500 to-rose-500 shadow-[0_15px_30px_rgba(79,70,229,0.3)] transform transition-all duration-500 group-hover:scale-110 group-hover:-translate-y-1 group-active:scale-95">
                    <div class="w-full h-full bg-white rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v12m6-6H6"/></svg>
                    </div>
                </div>
            </a>

            <!-- Messages -->
            <a href="{{ route('messages.index') }}" class="p-2 transition-all duration-300 relative {{ request()->routeIs('messages.*') ? 'text-indigo-600 scale-110' : 'text-gray-400 hover:text-gray-900' }}">
                <svg class="w-8 h-8" fill="{{ request()->routeIs('messages.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                @if($unreadMessages > 0)
                    <span class="absolute top-1 right-1 w-5 h-5 bg-rose-500 text-white text-[10px] font-black rounded-full border-2 border-white flex items-center justify-center shadow-sm">
                        {{ $unreadMessages }}
                    </span>
                @endif
            </a>

            <!-- Profile -->
            <a href="{{ auth()->user()->role === 'photographer' ? route('photographer.dashboard') : route('customer.profile') }}" class="p-1 transition-all duration-300 {{ request()->is('photographer/dashboard') || request()->is('customer/profile') ? 'scale-110' : 'opacity-60' }}">
                <div class="w-9 h-9 rounded-full p-[2px] bg-gradient-to-tr from-indigo-500 to-rose-500 shadow-sm">
                    <div class="w-full h-full bg-white rounded-full p-[2px]">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" class="w-full h-full object-cover rounded-full">
                    </div>
                </div>
            </a>
        </div>
    </div>

</body>
</html>
