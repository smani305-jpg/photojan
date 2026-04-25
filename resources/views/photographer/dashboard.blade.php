<x-social-layout>
    <x-slot name="title">{{ $user->name }} - Profile</x-slot>

    <div class="max-w-4xl w-full mx-auto px-6 pt-12 pb-24">
        <!-- Profile Header (Hub Style) -->
        <div class="relative bg-white rounded-[3rem] border border-gray-100 shadow-sm p-10 mb-12 overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
            
            <div class="relative flex flex-col items-center text-center">
                <!-- Avatar -->
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full bg-gradient-to-tr from-indigo-500 via-purple-500 to-rose-500 p-1.5 mb-6 shadow-2xl">
                    <div class="w-full h-full bg-white rounded-full p-1.5">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=random" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                    </div>
                </div>

                <!-- Identity -->
                <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">{{ $user->name }}</h1>
                <p class="text-indigo-600 font-black uppercase text-[10px] tracking-[0.3em] mb-4">
                    {{ '@' . ($user->username ?? \Illuminate\Support\Str::slug($user->name)) }}
                </p>
                
                @if($user->bio)
                    <p class="text-gray-500 font-medium italic text-lg max-w-xl mb-8 leading-relaxed">
                        "{{ $user->bio }}"
                    </p>
                @endif

                <!-- Stats Grid (Hub-like Cards) -->
                <div class="grid grid-cols-3 gap-4 w-full max-w-md mb-10">
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">{{ $user->posts->count() }}</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Posts</span>
                    </div>
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">15.6k</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Followers</span>
                    </div>
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">912</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Following</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4">
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="px-8 py-4 bg-white border-2 border-gray-100 rounded-2xl text-[12px] font-black text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                            Edit Profile
                        </a>
                        <a href="{{ route('photographer.schedule') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                            Schedule
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-8 py-4 bg-rose-50 text-rose-600 rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-rose-100 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('messages.show', $user->id) }}" class="px-10 py-4 bg-indigo-600 text-white rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                            Message
                        </a>
                        <button class="p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tabs & Content -->
        <div x-data="{ activeTab: 'captures' }">
            <!-- Modern Tabs -->
            <div class="flex items-center justify-center space-x-2 mb-10 bg-gray-100/50 p-2 rounded-3xl w-max mx-auto">
                <button @click="activeTab = 'captures'" 
                        :class="activeTab === 'captures' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                        class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Captures</span>
                </button>
                <button @click="activeTab = 'reels'" 
                        :class="activeTab === 'reels' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                        class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Reels</span>
                </button>
            </div>

            <!-- Feed Area -->
            <div class="max-w-lg mx-auto flex flex-col space-y-12">
                <!-- Captures Feed -->
                <div x-show="activeTab === 'captures'" class="space-y-12">
                    @forelse($user->posts as $post)
                        @php
                            $images = $post->getMedia('posts')->map(fn($m) => $m->getUrl());
                            if($images->isEmpty()) {
                                $images = collect(['https://loremflickr.com/1080/1080/photography?random=' . $post->id]);
                            }
                        @endphp
                        
                        <article x-data="{ 
                                    liked: {{ $post->likes->contains('user_id', auth()->id()) ? 'true' : 'false' }}, 
                                    likesCount: {{ $post->likes_count }},
                                    toggleLike() {
                                        fetch('{{ route('post.like', $post->id) }}', {
                                            method: 'POST',
                                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                        }).then(res => res.json()).then(data => {
                                            if (data.status === 'liked') { this.liked = true; this.likesCount++; } 
                                            else { this.liked = false; this.likesCount--; }
                                        })
                                    }
                                }" class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-500">
                            
                            <!-- Media -->
                            <div class="aspect-square bg-gray-50 relative group">
                                <div class="flex h-full w-full overflow-x-auto snap-x snap-mandatory hide-scrollbar">
                                    @foreach($images as $image)
                                        <div class="flex-shrink-0 w-full h-full snap-center">
                                            <img src="{{ $image }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($images) > 1)
                                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-1.5">
                                        @foreach($images as $i => $img)
                                            <div class="w-1.5 h-1.5 rounded-full {{ $i === 0 ? 'bg-indigo-600' : 'bg-white/60' }}"></div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-8">
                                <div class="flex items-center space-x-5 mb-6">
                                    <button @click="toggleLike()" class="transition transform active:scale-125">
                                        <svg x-show="!liked" class="w-8 h-8 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        <svg x-cloak x-show="liked" class="w-8 h-8 text-rose-500" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                    </button>
                                    <button class="text-gray-900 hover:text-indigo-600 transition">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    </button>
                                </div>
                                
                                <div class="font-black text-sm text-gray-900 mb-2 uppercase tracking-widest"><span x-text="likesCount"></span> Likes</div>
                                
                                @if($post->caption)
                                    <p class="text-gray-600 text-base font-medium leading-relaxed mb-4">
                                        <span class="font-black text-gray-900 mr-2 uppercase tracking-tighter text-xs">{{ $user->name }}</span>
                                        {{ $post->caption }}
                                    </p>
                                @endif
                                
                                <div class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em]">{{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        </article>
                    @empty
                        <div class="py-24 text-center">
                            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">No captures yet</h3>
                            <p class="text-gray-400 text-sm font-medium mt-1 italic">Start building your portfolio!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Reels Feed (Same Style) -->
                <div x-cloak x-show="activeTab === 'reels'" class="space-y-12">
                    <!-- Dummy Reels with new style -->
                    @foreach([1, 2] as $i)
                        <article class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-500">
                            <div class="aspect-[4/5] bg-black relative">
                                <video autoplay loop muted playsinline class="w-full h-full object-cover">
                                    <source src="https://cdn.pixabay.com/video/2020/05/25/40141-424785461_tiny.mp4" type="video/mp4">
                                </video>
                                <div class="absolute top-8 right-8">
                                    <div class="w-10 h-10 rounded-full bg-black/20 backdrop-blur-md flex items-center justify-center text-white">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="p-8">
                                <div class="flex items-center space-x-5 mb-6">
                                    <button class="text-gray-900"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button>
                                    <button class="text-gray-900"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></button>
                                </div>
                                <div class="font-black text-sm text-gray-900 uppercase tracking-widest mb-2">12.4k Likes</div>
                                <p class="text-gray-600 text-base font-medium italic">Behind the scenes at the grand wedding shoot! ✨</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-social-layout>
