<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PhotoJan') }} - Feed</title>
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
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex">

    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex flex-col w-64 h-screen fixed border-r border-gray-200 bg-white pt-8 pb-4 px-4 justify-between z-50">
        <div>
            <!-- Logo -->
            <a href="{{ route('feed') }}" class="block px-4 mb-10">
                <span class="font-extrabold text-3xl tracking-tighter" style="font-family: ui-sans-serif, system-ui, sans-serif; background:-webkit-linear-gradient(45deg, #f58529, #dd2a7b, #8134af, #515bd4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">PhotoJan</span>
            </a>
            
            <nav class="space-y-2">
                <a href="{{ route('feed') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-bold group">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="text-lg">Home</span>
                </a>
                
                @if(auth()->user()->role === 'customer')
                <a href="{{ route('customer.explore') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="text-lg">Search</span>
                </a>
                @endif

                @if(auth()->user()->role === 'photographer')
                <a href="{{ route('photographer.discover') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span class="text-lg">Discover</span>
                </a>
                
                <a href="{{ route('post.create') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-lg">Create</span>
                </a>
                @endif
                
                <a href="{{ route('messages.index') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group relative">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span class="text-lg">Messages</span>
                    @php
                        $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadMessages > 0)
                        <span class="absolute top-3 left-7 w-5 h-5 bg-indigo-600 text-white text-[10px] font-bold rounded-full border-2 border-white flex items-center justify-center">
                            {{ $unreadMessages }}
                        </span>
                    @endif
                </a>

                <a href="#" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group relative">
                    <svg class="w-7 h-7 transform group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span class="text-lg">Notifications</span>
                    <span class="absolute top-3 left-7 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </a>
                
                <a href="{{ auth()->user()->role === 'photographer' ? route('photographer.dashboard') : route('profile.edit') }}" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800 group">
                    <div class="w-7 h-7 rounded-full bg-gray-300 overflow-hidden border border-gray-400 group-hover:scale-105 transition">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" class="w-full h-full object-cover">
                    </div>
                    <span class="text-lg">Profile</span>
                </a>
            </nav>
        </div>

        <div class="space-y-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center space-x-4 p-3 rounded-xl hover:bg-gray-100 transition font-medium text-gray-800">
                    <svg class="w-6 h-6 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="text-lg">Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="w-full md:ml-64 min-h-screen pt-4 pb-20 md:pb-8 bg-gray-50 flex justify-center">
        {{ $slot }}
    </main>

    <!-- Mobile Bottom Navigation -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 px-6 py-3 flex justify-between items-center shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('feed') }}" class="text-gray-900 group">
            <svg class="w-8 h-8 transform group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        </a>
        @if(auth()->user()->role === 'customer')
            <a href="{{ route('customer.explore') }}" class="text-gray-900 group">
                <svg class="w-8 h-8 transform group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </a>
        @elseif(auth()->user()->role === 'photographer')
            <a href="{{ route('photographer.discover') }}" class="text-gray-900 group">
                <svg class="w-8 h-8 transform group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            </a>
            <a href="{{ route('post.create') }}" class="text-gray-900 group">
                <svg class="w-8 h-8 transform group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </a>
        @endif
        <a href="{{ auth()->user()->role === 'photographer' ? route('photographer.dashboard') : route('profile.edit') }}" class="text-gray-900">
            <div class="w-8 h-8 rounded-full bg-gray-300 overflow-hidden border border-gray-400">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" class="w-full h-full object-cover">
            </div>
        </a>
    </div>

</body>
</html>
