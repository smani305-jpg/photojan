<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Captures') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm rounded-2xl transition-transform hover:scale-[1.02] duration-300">
                        <a href="{{ route('posts.show', $post) }}">
                            @if($post->hasMedia('posts'))
                                <img src="{{ $post->getFirstMediaUrl('posts') }}" class="w-full h-64 object-cover">
                            @elseif($post->hasMedia('reels'))
                                <div class="relative w-full h-64 bg-black flex items-center justify-center">
                                    <svg class="w-12 h-12 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/></svg>
                                    <video src="{{ $post->getFirstMediaUrl('reels') }}" class="absolute inset-0 w-full h-full object-cover"></video>
                                </div>
                            @endif
                        </a>
                        <div class="p-4">
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-6 h-6 rounded-full bg-indigo-100 overflow-hidden">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" class="w-full h-full object-cover">
                                </div>
                                <span class="text-xs font-bold text-gray-600">{{ $post->user->name }}</span>
                            </div>
                            <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $post->caption }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black uppercase tracking-widest text-indigo-400">{{ $post->type }}</span>
                                <div class="flex items-center space-x-3 text-gray-400 text-xs">
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>{{ $post->likes_count ?? 0 }}</span>
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>{{ $post->comments_count ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
