<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                {{ __('Discover Inspiration') }}
            </h2>
            <a href="{{ route('photographer.dashboard') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition px-4 py-2 hover:bg-indigo-50 rounded-lg">&larr; Back to Profile</a>
        </div>
    </x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-12 text-center md:text-left flex flex-col md:flex-row md:items-end justify-between border-b border-gray-100 pb-10">
                <div class="flex-1">
                    <h3 class="text-indigo-500 font-bold tracking-widest text-xs uppercase mb-2">Explore feed</h3>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Search for Inspiration</h1>
                    <p class="text-gray-500 mt-2 font-medium">Find the best photographers and work from your area.</p>
                </div>
                
                <div class="mt-8 md:mt-0 flex flex-col sm:flex-row gap-3 items-center">
                    <!-- Location Filter Form -->
                    <form action="{{ route('photographer.discover') }}" method="GET" id="filterForm" class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-indigo-500 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <select name="location" onchange="this.form.submit()" 
                                class="block w-full sm:w-64 pl-11 pr-10 py-3 text-base border-0 focus:ring-2 focus:ring-indigo-500 rounded-2xl bg-gray-50 text-gray-700 font-bold shadow-sm hover:shadow-md transition-all appearance-none cursor-pointer">
                            <option value="">All Districts (Kerala)</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->name }}" {{ request('location') == $district->name ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </form>

                    <div class="flex space-x-2">
                        <button class="px-5 py-3 bg-gray-900 text-white text-sm font-bold rounded-2xl shadow-lg hover:bg-gray-800 hover:-translate-y-0.5 transition active:scale-95">Trending</button>
                    </div>
                </div>
            </div>

            @if($posts->isEmpty())
                <div class="text-center text-gray-500 py-20 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50">
                    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-bold text-gray-900">No posts found</h3>
                    <p class="mt-1 text-sm text-gray-500">Check back later when other photographers have uploaded their work.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($posts as $index => $post)
                        @php
                            // Making some dynamic sizing for masonry feel
                            $spanClasses = 'aspect-square';
                            if ($index % 5 === 0) {
                                $spanClasses = 'md:col-span-2 md:row-span-2 aspect-auto';
                            } elseif ($index % 3 === 0) {
                                $spanClasses = 'aspect-[4/5]';
                            }
                            
                            // Mocking an image for each post
                            $imageId = $post->id + 320;
                            $imageUrl = "https://picsum.photos/id/{$imageId}/800/800";
                        @endphp
                        
                        <div class="group relative {{ $spanClasses }} bg-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300">
                            <!-- Image -->
                            <img src="{{ $imageUrl }}" loading="lazy" alt="Post by {{ $post->user->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out select-none">
                            
                            <!-- Location badge (if available) -->
                            @if($post->location)
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm text-xs font-bold text-gray-800 px-3 py-1 rounded-full shadow-sm flex items-center opacity-0 group-hover:opacity-100 transition duration-300">
                                <svg class="w-3 h-3 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $post->location }}
                            </div>
                            @endif

                            <!-- Gradient Overlay & Info -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                                
                                <div class="flex items-center justify-between transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full border-2 border-white/50 overflow-hidden shadow-lg bg-gray-100 flex-shrink-0">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" alt="{{ $post->user->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="text-left">
                                            <p class="text-white font-bold text-sm leading-tight drop-shadow-md">{{ $post->user->name }}</p>
                                            <p class="text-gray-300 text-xs font-semibold tracking-wide drop-shadow-md">
                                                {{ $post->user->username ? '@'.$post->user->username : 'Photographer' }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <!-- Interaction Icons -->
                                    <div class="flex space-x-3 text-white">
                                        <button class="hover:text-pink-500 transition"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></button>
                                    </div>
                                </div>
                                
                                @if($post->caption)
                                    <p class="text-white/80 text-sm mt-4 line-clamp-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 border-t border-white/20 pt-3">{{ $post->caption }}</p>
                                @endif
                                
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
