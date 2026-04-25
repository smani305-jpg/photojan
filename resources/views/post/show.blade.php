<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px]">
            <!-- Media Section -->
            <div class="w-full md:w-3/5 bg-black flex items-center justify-center relative">
                @if($post->hasMedia('posts'))
                    <div class="w-full h-full">
                        <img src="{{ $post->getFirstMediaUrl('posts') }}" class="w-full h-full object-contain">
                    </div>
                @elseif($post->hasMedia('reels'))
                    <video src="{{ $post->getFirstMediaUrl('reels') }}" controls class="w-full h-full object-contain"></video>
                @endif
                
                <a href="{{ url()->previous() }}" class="absolute top-6 left-6 p-3 bg-white/20 backdrop-blur-md rounded-2xl text-white hover:bg-white/40 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
            </div>

            <!-- Details Section -->
            <div class="w-full md:w-2/5 flex flex-col">
                <div class="p-8 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-600 p-0.5">
                            <div class="w-full h-full bg-white rounded-[14px] p-0.5 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random" class="w-full h-full object-cover rounded-[12px]">
                            </div>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 leading-tight">{{ $post->user->name }}</h3>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">{{ $post->location ?? 'Unknown Location' }}</p>
                        </div>
                    </div>
                    @if(auth()->id() === $post->user_id)
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="p-2 hover:bg-gray-100 rounded-xl transition">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/></svg>
                            </button>
                            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="{{ route('posts.edit', $post) }}" class="block px-6 py-3 text-sm font-bold text-gray-700 hover:bg-gray-50 transition">Edit Post</a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-6 py-3 text-sm font-bold text-rose-600 hover:bg-rose-50 transition">Delete Post</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="p-8 flex-grow overflow-y-auto max-h-[400px]">
                    <div class="mb-8">
                        <p class="text-gray-700 font-medium leading-relaxed whitespace-pre-wrap">{{ $post->caption }}</p>
                        <p class="mt-4 text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ $post->created_at->format('M d, Y · H:i') }}</p>
                    </div>

                    <!-- Comments Placeholder -->
                    <div class="space-y-6">
                        @foreach($post->comments as $comment)
                            <div class="flex space-x-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=random" class="w-8 h-8 rounded-xl object-cover">
                                <div class="bg-gray-50 rounded-2xl p-4 flex-grow">
                                    <p class="text-xs font-black text-gray-900 mb-1">{{ $comment->user->name }}</p>
                                    <p class="text-sm text-gray-600 font-medium">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="p-8 border-t border-gray-100 bg-gray-50/50">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-6">
                            <form action="{{ route('post.like', $post) }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center space-x-2 group">
                                    <svg class="w-7 h-7 {{ $post->likes->contains('user_id', auth()->id()) ? 'text-rose-500 fill-current' : 'text-gray-400' }} group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    <span class="text-sm font-black text-gray-900">{{ $post->likes->count() }}</span>
                                </button>
                            </form>
                            <div class="flex items-center space-x-2">
                                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span class="text-sm font-black text-gray-900">{{ $post->comments->count() }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('post.comment', $post) }}" method="POST">
                        @csrf
                        <div class="relative">
                            <input type="text" name="content" placeholder="Add a comment..." class="w-full bg-white border-none rounded-2xl py-4 pl-6 pr-16 text-sm font-semibold focus:ring-2 focus:ring-indigo-500 shadow-sm transition">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-indigo-600 font-black text-xs uppercase tracking-widest px-4 py-2 hover:bg-indigo-50 rounded-xl transition">Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
