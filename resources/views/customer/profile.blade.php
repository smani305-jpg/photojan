<x-social-layout>
    <x-slot name="title">{{ $user->name }} - Profile</x-slot>

    <div class="max-w-4xl w-full mx-auto px-6 pt-12 pb-24">
        <!-- Profile Header (Hub Style) -->
        <div class="relative bg-white rounded-[3rem] border border-gray-100 shadow-sm p-10 mb-12 overflow-hidden text-center">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
            
            <div class="relative flex flex-col items-center">
                <!-- Avatar -->
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2.5rem] bg-gradient-to-tr from-yellow-400 via-rose-500 to-indigo-600 p-1.5 mb-6 shadow-2xl rotate-3">
                    <div class="w-full h-full bg-white rounded-[2.2rem] p-1.5 -rotate-3 overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=300&background=random" alt="{{ $user->name }}" class="w-full h-full object-cover rounded-[1.8rem]">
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
                <div class="grid grid-cols-3 gap-4 w-full max-w-md mb-10 mx-auto">
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">{{ $likedPosts->count() }}</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Liked</span>
                    </div>
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">84</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Followers</span>
                    </div>
                    <div class="bg-gray-50/50 rounded-3xl p-4 border border-gray-100">
                        <span class="block text-xl font-black text-gray-900">156</span>
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Following</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4">
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" class="px-8 py-4 bg-white border-2 border-gray-100 rounded-2xl text-[12px] font-black text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                            Edit Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-8 py-4 bg-rose-50 text-rose-600 rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-rose-100 transition">
                                Logout
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tabs & Content -->
        <div x-data="{ activeTab: 'likes' }">
            <!-- Modern Tabs -->
            <div class="flex items-center justify-center space-x-2 mb-10 bg-gray-100/50 p-2 rounded-3xl w-max mx-auto">
                <button @click="activeTab = 'likes'" 
                        :class="activeTab === 'likes' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                        class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path></svg>
                    <span>Liked Works</span>
                </button>
                <button @click="activeTab = 'saved'" 
                        :class="activeTab === 'saved' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-600'"
                        class="px-8 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                    <span>Saved</span>
                </button>
            </div>

            <!-- Grid Content Section -->
            <div class="mt-8">
                <div x-show="activeTab === 'likes'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        @forelse($likedPosts as $post)
                            <div class="group relative aspect-square rounded-[2rem] overflow-hidden bg-gray-100 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500">
                                @php
                                    $media = $post->getFirstMediaUrl('posts');
                                    if(!$media) {
                                        $media = 'https://loremflickr.com/600/600/photography?random=' . $post->id;
                                    }
                                @endphp
                                <img src="{{ $media }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                
                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-6 text-white">
                                    <div class="flex items-center font-black text-sm uppercase tracking-widest"><svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path></svg> {{ $post->likes_count }}</div>
                                    <div class="flex items-center font-black text-sm uppercase tracking-widest"><svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7z"></path></svg> {{ $post->comments_count }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-24 text-center">
                                <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6 text-gray-200">
                                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path></svg>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">No liked works</h3>
                                <p class="text-gray-400 text-sm font-medium mt-1">Explore the feed to find talent!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div x-show="activeTab === 'saved'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="py-24 text-center text-gray-400">
                    <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight">No saved posts</h3>
                </div>
            </div>
        </div>
    </div>
</x-social-layout>
