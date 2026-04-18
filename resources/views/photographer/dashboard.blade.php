<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $user->name }} - Photography Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Using Playfair Display for the serif headers like the image -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-white text-gray-900 font-sans antialiased">
    
    <!-- Top Nav (Cream colored) -->
    <nav class="bg-[#f5ece5] py-6 px-8 flex justify-between items-center shadow-sm">
        <div class="flex flex-col uppercase tracking-widest text-[#2c2b2a]">
            <!-- Serif Logo Font -->
            <span class="text-[28px] font-normal leading-none" style="font-family: 'Playfair Display', serif;">{{ $user->name }}</span>
            <span class="text-[10px] font-semibold tracking-[0.3em] mt-1 text-gray-600">/ PHOTOGRAPHY</span>
        </div>
        <div class="hidden md:flex items-center space-x-8 text-[13px] font-medium text-[#4a4947]">
            <a href="{{ route('feed') }}" class="hover:text-black transition">Home</a>
            <a href="#" class="hover:text-black transition text-black border-b border-black pb-1">Portfolio</a>
            <a href="#" class="hover:text-black transition">About</a>
            <a href="#" class="hover:text-black transition">Blog</a>
            <a href="#" class="hover:text-black transition">Contact</a>
            <a href="{{ route('profile.edit') }}" class="hover:text-black transition ml-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-[1000px] mx-auto px-4 sm:px-6 py-12">
        
        <h1 class="text-center text-3xl tracking-wide text-[#2c2b2a] mb-12" style="font-family: 'Playfair Display', serif;">PROFILE</h1>

        <div class="flex flex-col md:flex-row items-center justify-center md:space-x-20 mb-16">
            <!-- Profile Image -->
            <div class="flex-shrink-0 mb-8 md:mb-0">
                <div class="w-48 h-48 rounded-full bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 p-[3px]">
                    <div class="w-full h-full bg-white rounded-full p-[3px]">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=random" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="flex flex-col items-center md:items-start max-w-md">
                
                <div class="flex items-center space-x-4 mb-2">
                    <h2 class="text-[22px] font-normal text-gray-900">{{ '@' . ($user->username ?? \Illuminate\Support\Str::slug($user->name)) }}</h2>
                    <a href="{{ route('profile.edit') }}" class="text-gray-900 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </a>
                    <button class="text-gray-900 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M6 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm12 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm-6 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    </button>
                </div>

                <p class="font-bold text-gray-900 text-[14px] mb-1">
                    {{ $user->name }} <span class="font-normal text-gray-700">| Visual Storyteller</span>
                </p>

                <!-- Rating and Price Display -->
                <div class="flex items-center space-x-4 mb-3">
                    <div class="flex items-center">
                        @php $rating = round($user->reviews_avg_rating ?? 5); @endphp
                        <div class="flex space-x-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-gray-400 ml-1">({{ number_format($user->reviews_avg_rating ?? 5, 1) }})</span>
                    </div>
                    @if($user->role === 'photographer')
                        <div class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full uppercase tracking-tighter">
                            Starts at ₹{{ number_format($user->starting_price ?? 15000) }}
                        </div>
                    @endif
                </div>


                <div class="flex space-x-8 text-[14px] mb-4 text-gray-900">
                    <div><span class="font-bold">1,248</span> posts</div>
                    <div><span class="font-bold">15.6k</span> followers</div>
                    <div><span class="font-bold">912</span> following</div>
                </div>

                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full mb-4">
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="flex-1 text-center py-[5px] px-4 bg-transparent border border-gray-300 rounded text-[14px] font-semibold hover:bg-gray-50 transition">
                            Edit Profile
                        </a>
                    @else
                        <a href="{{ route('messages.show', $user->id) }}" class="flex-1 text-center py-[5px] px-4 bg-[#515bd4] text-white border border-[#515bd4] rounded text-[14px] font-semibold hover:bg-indigo-700 transition">
                            Message
                        </a>
                    @endif
                </div>


                <div class="text-[14px] text-gray-900 leading-[1.4] max-w-[360px]">
                    <p>Based in {{ $user->location ?? 'London' }} 🇬🇧 | {{ $user->bio ?? 'Capturing moments in natural light ✨ | Weddings, Portraits & Travel | Booking inquiries via email or website. 👇' }}</p>
                    <p>Link: <a href="#" class="text-[#00376b] font-semibold hover:underline">{{ \Illuminate\Support\Str::slug($user->name) }}photo.com/links</a></p>
                </div>
            </div>
        </div>

        <div x-data="{ activeTab: 'captures' }">
            
            <!-- Custom Instagram-style Tabs -->
            <div class="flex justify-center items-center border-t border-gray-200 uppercase tracking-widest text-[12px] font-bold mt-4 mb-4">
                <button @click="activeTab = 'captures'" 
                        :class="activeTab === 'captures' ? 'text-gray-900 border-gray-900' : 'text-gray-400 border-transparent hover:text-gray-600'"
                        class="px-6 py-4 flex items-center space-x-2 border-t transition-colors focus:outline-none">
                    <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2l2 2h8a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Captures</span>
                </button>
                <button @click="activeTab = 'reels'" 
                        :class="activeTab === 'reels' ? 'text-gray-900 border-gray-900' : 'text-gray-400 border-transparent hover:text-gray-600'"
                        class="px-6 py-4 flex items-center space-x-2 border-t transition-colors focus:outline-none ml-4 md:ml-10">
                    <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path></svg>
                    <span>Reels</span>
                </button>
            </div>

            <!-- Image Grid (Captures) -->
            <div x-show="activeTab === 'captures'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 gap-1 md:gap-7">
            @forelse($user->posts as $post)
                @php
                    $weddingImages = [
                        "https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1520854221256-17451cc331bf?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1532712938310-34cb3982ef74?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1606800052052-a08af7148866?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1583939003579-730e3918a45a?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1522673607200-164d1b6ce486?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1469334031218-e382a71b716b?q=80&w=800&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=800&auto=format&fit=crop"
                    ];
                    $fallbackImage = $weddingImages[$post->id % count($weddingImages)];
                    
                    $mediaItems = $post->getMedia('posts');
                    $hasMultiple = $mediaItems->count() > 1 || ($mediaItems->isEmpty() && true); // Fallback always has 3-5 images now based on logic
                    $imageUrl = $post->getFirstMediaUrl('posts') ?: $fallbackImage;
                @endphp
                <div class="relative aspect-square group cursor-pointer bg-gray-100 mb-1 md:mb-0">
                    <img src="{{ $imageUrl }}" class="w-full h-full object-cover">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-200 flex items-center justify-center space-x-6 text-white font-bold">
                        <div class="flex items-center space-x-2 drop-shadow-md">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            <span class="text-lg">{{ $post->likes()->count() }}</span>
                        </div>
                        <div class="flex items-center space-x-2 drop-shadow-md">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M21.99 4c0-1.1-.89-2-1.99-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4-.01-18zM18 14H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>
                            <span class="text-lg">{{ $post->comments()->count() }}</span>
                        </div>
                    </div>
                    <!-- Multiple images icon typical of instagram -->
                    @if($hasMultiple)
                    <div class="absolute top-2 right-2">
                        <svg class="w-4 h-4 text-white drop-shadow-md opacity-90" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"></path><path d="M18 3v14H4V3h14m2-2H2v18h18V1z" opacity="0.3"></path></svg>
                    </div>
                    @endif
                </div>
            @empty
                <div class="col-span-5 py-20 text-center text-gray-500 font-semibold">
                    No captures physically exist for this user yet.
                </div>
            @endforelse
            </div>

            <!-- Video Grid (Reels) -->
            <div x-cloak x-show="activeTab === 'reels'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="grid grid-cols-3 sm:grid-cols-4 gap-1 md:gap-7">
                
                <!-- Dummy Reel 1 -->
                <div class="relative aspect-[9/16] group cursor-pointer bg-gray-900 rounded-md overflow-hidden">
                    <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                        <source src="https://cdn.pixabay.com/video/2020/05/25/40141-424785461_tiny.mp4" type="video/mp4">
                    </video>
                    <div class="absolute bottom-3 left-3 flex items-center text-white text-sm font-bold drop-shadow-md">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> 12.4k
                    </div>
                </div>

                <!-- Dummy Reel 2 -->
                <div class="relative aspect-[9/16] group cursor-pointer bg-gray-900 rounded-md overflow-hidden">
                    <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                        <source src="https://cdn.pixabay.com/video/2021/08/25/86241-592880017_tiny.mp4" type="video/mp4">
                    </video>
                    <div class="absolute bottom-3 left-3 flex items-center text-white text-sm font-bold drop-shadow-md">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> 8.2k
                    </div>
                </div>
                
                <!-- Dummy Reel 3 -->
                <div class="relative aspect-[9/16] group cursor-pointer bg-gray-900 rounded-md overflow-hidden">
                    <video autoplay loop muted playsinline class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                        <source src="https://cdn.pixabay.com/video/2022/11/01/137357-767073797_tiny.mp4" type="video/mp4">
                    </video>
                    <div class="absolute bottom-3 left-3 flex items-center text-white text-sm font-bold drop-shadow-md">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> 45.1k
                    </div>
                </div>

            </div>
        </div>

    </main>
</body>
</html>
