<x-social-layout>
    <x-slot name="title">Feed - PhotoJan</x-slot>
    <div class="max-w-lg w-full mt-4 bg-transparent mx-auto lg:max-w-xl">
        <!-- Stories Bar -->
        @if(isset($stories) && $stories->isNotEmpty())
            <div class="mb-8 flex space-x-4 overflow-x-auto pb-4 hide-scrollbar">
                @foreach($stories as $story)
                    <div class="flex-shrink-0 flex flex-col items-center space-y-1 group cursor-pointer">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 p-[2px]">
                            <div class="w-full h-full bg-white rounded-full p-[2px]">
                                @if($story->user->hasMedia('avatar'))
                                    <img src="{{ $story->user->getFirstMediaUrl('avatar') }}" class="w-full h-full rounded-full object-cover border-2 border-white">
                                @else
                                    <div class="w-full h-full rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs uppercase">
                                        {{ substr($story->user->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="text-[10px] font-medium text-gray-600 truncate w-16 text-center">{{ explode(' ', $story->user->name)[0] }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Feed Posts Header -->
        <div class="mb-8 pt-4">
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Your Timeline</h2>
        </div>

        <!-- Feed Posts -->
        <div class="flex flex-col space-y-6 pb-10">
            @forelse($posts as $post)
                @php
                    $weddingImages = [
                        "https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1520854221256-17451cc331bf?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1532712938310-34cb3982ef74?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1606800052052-a08af7148866?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1583939003579-730e3918a45a?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1522673607200-164d1b6ce486?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1469334031218-e382a71b716b?q=80&w=1080&auto=format&fit=crop",
                        "https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=1080&auto=format&fit=crop"
                    ];
                    $fallbackImage = $weddingImages[$post->id % count($weddingImages)];
                    
                    $images = $post->getMedia('posts')->map(fn($m) => $m->getUrl());
                    if($images->isEmpty()) {
                        $images = collect([
                            'https://loremflickr.com/1080/1080/indian-wedding,bridal?random=' . ($post->id * 10 + 1),
                            'https://loremflickr.com/1080/1080/indian-wedding,bridal?random=' . ($post->id * 10 + 2),
                            'https://loremflickr.com/1080/1080/indian-wedding,bridal?random=' . ($post->id * 10 + 3),
                        ]);
                    }
                @endphp
                
                <article x-data="{ 
                            liked: {{ $post->likes->contains('user_id', auth()->id()) ? 'true' : 'false' }}, 
                            likesCount: {{ $post->likes_count }},
                            showCommentInput: false,
                            showModal: false,
                            activeIndex: 0,
                            imagesCount: {{ count($images) }},
                            scrollTo(index, behavior = 'smooth') {
                                if (index < 0 || index >= this.imagesCount) return;
                                this.activeIndex = index;
                                const sliders = [this.$refs.slider, this.$refs.modalSlider];
                                sliders.forEach(container => {
                                    if (container) {
                                        container.scrollTo({
                                            left: container.offsetWidth * index,
                                            behavior: behavior
                                        });
                                    }
                                });
                            },
                            updateActiveIndex() {
                                const container = this.showModal ? this.$refs.modalSlider : this.$refs.slider;
                                if (container) {
                                    this.activeIndex = Math.round(container.scrollLeft / container.offsetWidth);
                                }
                            },
                            toggleLike() {
                                fetch('{{ route('post.like', $post->id) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                }).then(res => res.json()).then(data => {
                                    if (data.status === 'liked') {
                                        this.liked = true;
                                        this.likesCount++;
                                    } else {
                                        this.liked = false;
                                        this.likesCount--;
                                    }
                                })
                            },
                            init() {
                                this.$watch('showModal', value => {
                                    if (value) {
                                        document.body.style.overflow = 'hidden';
                                        this.$nextTick(() => {
                                            this.scrollTo(this.activeIndex, 'auto');
                                        });
                                    } else {
                                        document.body.style.overflow = '';
                                    }
                                });
                            }
                        }" class="bg-white border rounded-[24px] sm:rounded-[32px] border-gray-100 overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_60px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-500">
                    <!-- Post Header -->
                    <div class="flex items-center justify-between p-3 border-b border-gray-50">
                        <a href="{{ route('photographer.profile', $post->user->id) }}" class="flex items-center space-x-3 cursor-pointer group">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" class="w-10 h-10 rounded-full border border-gray-200 group-hover:opacity-80 transition shadow-sm">
                            <div>
                                <h3 class="text-[15px] font-bold text-gray-900 leading-tight group-hover:text-gray-600 transition">{{ $post->user->username ?? \Illuminate\Support\Str::slug($post->user->name) }}</h3>
                                @if($post->location)
                                    <p class="text-xs text-gray-500">{{ $post->location }}</p>
                                @endif
                            </div>
                        </a>
                        <button class="text-gray-900 focus:outline-none">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5zM19.5 14.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5zM4.5 14.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
                        </button>
                    </div>

                    <!-- Post Media Slider -->
                    <div class="w-full aspect-square bg-gray-100 relative group overflow-hidden">
                        <!-- Navigation Arrows -->
                        <template x-if="imagesCount > 1">
                            <div class="absolute inset-0 flex items-center justify-between p-2 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button x-show="activeIndex > 0" @click="scrollTo(activeIndex - 1, 'smooth')" class="bg-white/70 hover:bg-white text-gray-900 rounded-full p-1.5 shadow-md transition transform active:scale-95">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <div x-show="activeIndex === 0"></div>
                                <button x-show="activeIndex < imagesCount - 1" @click="scrollTo(activeIndex + 1, 'smooth')" class="bg-white/70 hover:bg-white text-gray-900 rounded-full p-1.5 shadow-md transition transform active:scale-95">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </template>

                        <!-- Images Area -->
                        <div 
                            x-ref="slider"
                            @scroll.debounce.50ms="updateActiveIndex()"
                            class="flex h-full w-full overflow-x-auto snap-x snap-mandatory hide-scrollbar">
                            @foreach($images as $image)
                                <div class="flex-shrink-0 w-full h-full snap-center overflow-hidden">
                                    <img src="{{ $image }}" loading="lazy" @click="showModal = true; document.body.style.overflow = 'hidden';" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 cursor-pointer">
                                </div>
                            @endforeach
                        </div>

                        <!-- Dots Indicator -->
                        <template x-if="imagesCount > 1">
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex space-x-1.5 z-10">
                                @foreach($images as $index => $image)
                                    <div 
                                        :class="activeIndex === {{ $index }} ? 'bg-indigo-600 scale-125' : 'bg-white/60'"
                                        class="w-1.5 h-1.5 rounded-full transition-all duration-300"></div>
                                @endforeach
                            </div>
                        </template>

                        <!-- Carousel Indicator Icon (Instagram style) -->
                        <template x-if="imagesCount > 1">
                            <div class="absolute top-3 right-3 z-10 bg-black/20 backdrop-blur-sm p-1.5 rounded-md text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"></path>
                                    <path d="M18 3v14H4V3h14m2-2H2v18h18V1z" opacity="0.3"></path>
                                </svg>
                            </div>
                        </template>
                    </div>

                    <!-- Post Actions -->
                    <div class="px-3 pt-3 pb-2">
                        <div class="flex items-center justify-between mb-3 text-gray-900">
                            <div class="flex items-center space-x-4">
                                <button @click="toggleLike()" class="hover:text-gray-500 transition transform active:scale-90">
                                    <svg x-show="!liked" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    <svg x-cloak x-show="liked" class="w-6 h-6 text-red-500" fill="currentColor" stroke="none" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                </button>
                                <button @click="showModal = true; document.body.style.overflow = 'hidden';" class="hover:text-gray-500 transition transform active:scale-90"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></button>
                                <a href="{{ route('messages.show', $post->user->id) }}" class="hover:text-gray-500 transition transform active:scale-90"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg></a>
                            </div>
                        </div>

                        <!-- Likes -->
                        <div class="mb-2 font-semibold text-sm text-gray-900 cursor-pointer hover:underline">
                            <span x-text="likesCount"></span> likes
                        </div>

                        <!-- Caption -->
                        <div class="text-sm text-gray-900 mb-2 leading-snug">
                            <a href="{{ route('photographer.profile', $post->user->id) }}" class="font-semibold cursor-pointer mr-1 hover:text-gray-600">{{ $post->user->username ?? \Illuminate\Support\Str::slug($post->user->name) }}</a>
                            <span>{{ $post->caption }}</span>
                        </div>

                        <!-- Comments Section -->
                        @if($post->comments_count > 0)
                            <div class="text-gray-500 text-sm cursor-pointer mb-2 hover:text-gray-400">View all {{ $post->comments_count }} comments</div>
                            @foreach($post->comments->take(2) as $comment)
                                <div class="text-sm text-gray-900 mb-1 leading-snug">
                                    <a href="{{ route('photographer.profile', $comment->user->id) }}" class="font-semibold cursor-pointer mr-1 hover:text-gray-600">{{ $comment->user->username ?? \Illuminate\Support\Str::slug($comment->user->name) }}</a>
                                    <span>{{ $comment->body }}</span>
                                </div>
                            @endforeach
                        @endif
                        <div class="text-gray-400 text-[10px] uppercase tracking-wide mt-2">{{ $post->created_at->diffForHumans() }}</div>
                    </div>

                    <!-- Add Comment -->
                    <form x-show="showCommentInput" style="display: none;" 
                          x-transition:enter="transition ease-out duration-200"
                          x-transition:enter-start="opacity-0 transform -translate-y-2"
                          x-transition:enter-end="opacity-100 transform translate-y-0"
                          action="{{ route('post.comment', $post->id) }}" method="POST" class="px-3 py-3 border-t border-gray-100 flex items-center space-x-3">
                        @csrf
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <input x-ref="commentInput" type="text" name="body" placeholder="Add a comment..." required class="flex-1 bg-transparent border-none focus:ring-0 text-sm p-0 m-0 outline-none">
                        <button type="submit" class="text-indigo-600 font-semibold text-sm hover:text-indigo-800 disabled:opacity-50">Post</button>
                    </form>

                    <!-- Instagram-style Modal -->
                    <div x-cloak x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80" x-transition>
                        <!-- Click-away layer -->
                        <div class="absolute inset-0" @click="showModal = false"></div>
                        
                        <!-- Modal Content Box -->
                        <div class="relative bg-white lg:rounded-md overflow-hidden flex flex-col md:flex-row w-full max-w-5xl h-[600px] max-h-[90vh] shadow-2xl z-10" @click.stop>
                            <!-- Left: Image Slider Area (Black bg) -->
                            <div class="w-full md:w-[55%] bg-black flex items-center justify-center border-r border-gray-200 shrink-0 relative group">
                                <!-- Navigation Arrows -->
                                <template x-if="imagesCount > 1">
                                    <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 flex items-center justify-between p-4 z-10">
                                        <button x-show="activeIndex > 0" @click="scrollTo(activeIndex - 1, 'smooth')" class="bg-white/10 hover:bg-white/20 text-white rounded-full p-2 transition transform active:scale-95">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <div x-show="activeIndex === 0"></div>
                                        <button x-show="activeIndex < imagesCount - 1" @click="scrollTo(activeIndex + 1, 'smooth')" class="bg-white/10 hover:bg-white/20 text-white rounded-full p-2 transition transform active:scale-95">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                    </div>
                                </template>

                                <!-- Images Scroll -->
                                <div 
                                    x-ref="modalSlider"
                                    @scroll.debounce.50ms="updateActiveIndex()"
                                    class="flex h-full w-full overflow-x-auto snap-x snap-mandatory hide-scrollbar">
                                    @foreach($images as $image)
                                        <div class="flex-shrink-0 w-full h-full snap-center flex items-center justify-center">
                                            <img src="{{ $image }}" class="max-w-full max-h-full object-contain">
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Dots for Modal -->
                                <template x-if="imagesCount > 1">
                                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-1.5 z-10">
                                        @foreach($images as $index => $image)
                                            <div 
                                                :class="activeIndex === {{ $index }} ? 'bg-indigo-500 scale-125' : 'bg-white/30'"
                                                class="w-1.5 h-1.5 rounded-full transition-all duration-300"></div>
                                        @endforeach
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Right: Comments Area -->
                            <div class="w-full md:w-[45%] flex flex-col h-full bg-white relative">
                                <!-- Header -->
                                <a href="{{ route('photographer.profile', $post->user->id) }}" class="flex items-center space-x-3 p-4 border-b border-gray-100 shrink-0 hover:bg-gray-50 transition cursor-pointer">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" class="w-8 h-8 rounded-full border border-gray-200 shadow-sm">
                                    <h3 class="text-sm font-bold text-gray-900">{{ $post->user->username ?? \Illuminate\Support\Str::slug($post->user->name) }}</h3>
                                </a>

                                <!-- Comments Scroll Body -->
                                <div class="flex-1 overflow-y-auto p-4 space-y-5 custom-scrollbar">
                                    <!-- Caption -->
                                    @if($post->caption)
                                    <div class="flex space-x-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" class="w-8 h-8 rounded-full shrink-0 mt-1">
                                        <div class="text-sm mt-1">
                                            <a href="{{ route('photographer.profile', $post->user->id) }}" class="font-bold text-gray-900 mr-1 hover:text-gray-500">{{ $post->user->username ?? \Illuminate\Support\Str::slug($post->user->name) }}</a>
                                            <span class="text-gray-800">{{ $post->caption }}</span>
                                            <div class="text-[11px] text-gray-400 mt-2">{{ $post->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Actual Comments Loop -->
                                    @foreach($post->comments as $comment)
                                    <div class="flex space-x-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=random" class="w-8 h-8 rounded-full shrink-0 mt-1">
                                        <div class="text-sm mt-1">
                                            <a href="{{ route('photographer.profile', $comment->user->id) }}" class="font-bold text-gray-900 mr-1 hover:text-gray-500">{{ $comment->user->username ?? \Illuminate\Support\Str::slug($comment->user->name) }}</a>
                                            <span class="text-gray-800">{{ $comment->body }}</span>
                                            <div class="text-[11px] text-gray-400 mt-2">{{ $comment->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Actions & Input Footer -->
                                <div class="border-t border-gray-100 p-4 shrink-0">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-4 text-gray-900">
                                            <button @click="toggleLike()" class="hover:text-gray-500 transition transform active:scale-90">
                                                <svg x-show="!liked" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                                <svg x-cloak x-show="liked" class="w-6 h-6 text-red-500" fill="currentColor" stroke="none" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                            </button>
                                            <button @click="$refs.modalCommentInput.focus()" class="hover:text-gray-500 transition transform active:scale-90"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></button>
                                            <a href="{{ route('messages.show', $post->user->id) }}" class="hover:text-gray-500 transition transform active:scale-90"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg></a>
                                        </div>
                                    </div>
                                    <div class="mb-2 font-semibold text-sm text-gray-900"><span x-text="likesCount"></span> likes</div>
                                    <div class="text-[10px] text-gray-400 uppercase tracking-wide mb-3">{{ $post->created_at->diffForHumans() }}</div>
                                    
                                    <form action="{{ route('post.comment', $post->id) }}" method="POST" class="flex items-center space-x-3 pt-3 border-t border-gray-100">
                                        @csrf
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <input x-ref="modalCommentInput" type="text" name="body" placeholder="Add a comment..." required class="flex-1 bg-transparent border-none focus:ring-0 text-sm p-0 m-0 outline-none">
                                        <button type="submit" class="text-indigo-600 font-semibold text-sm hover:text-indigo-800 disabled:opacity-50">Post</button>
                                    </form>
                                </div>
                                
                                <!-- Close Button -->
                                <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-800 transition focus:outline-none">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white border rounded-xl p-10 text-center text-gray-500 shadow-sm border-gray-200">
                    <p>No posts visible on your timeline.</p>
                </div>
            @endforelse
        </div>
    </div>

    </div>
</x-social-layout>
