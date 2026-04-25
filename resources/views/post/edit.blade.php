<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden p-10 md:p-16">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">Edit Capture</h1>
                    <p class="text-gray-500 font-bold tracking-wide">Refine your story and details.</p>
                </div>
                <a href="{{ route('posts.show', $post) }}" class="p-3 bg-gray-50 text-gray-400 rounded-2xl hover:bg-gray-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>

            <form action="{{ route('posts.update', $post) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Preview -->
                    <div class="space-y-6">
                        <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Current Media</label>
                        <div class="aspect-[4/5] rounded-[2rem] overflow-hidden bg-gray-100 shadow-xl">
                            @if($post->hasMedia('posts'))
                                <img src="{{ $post->getFirstMediaUrl('posts') }}" class="w-full h-full object-cover">
                            @elseif($post->hasMedia('reels'))
                                <video src="{{ $post->getFirstMediaUrl('reels') }}" class="w-full h-full object-cover"></video>
                            @endif
                        </div>
                    </div>

                    <!-- Fields -->
                    <div class="space-y-10">
                        <div class="space-y-4">
                            <label for="caption" class="block text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Caption</label>
                            <textarea name="caption" id="caption" rows="5" class="w-full bg-gray-50 border-none rounded-3xl p-6 text-sm font-semibold focus:ring-2 focus:ring-indigo-500 transition shadow-inner" placeholder="Tell the story behind this capture...">{{ old('caption', $post->caption) }}</textarea>
                        </div>

                        <div class="space-y-4">
                            <label for="location" class="block text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Location</label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </span>
                                <input type="text" name="location" id="location" value="{{ old('location', $post->location) }}" class="w-full bg-gray-50 border-none rounded-2xl py-4 pl-14 pr-6 text-sm font-semibold focus:ring-2 focus:ring-indigo-500 transition shadow-inner" placeholder="Where was this taken?">
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-6 bg-indigo-50/50 rounded-3xl border border-indigo-100">
                            <div>
                                <h4 class="text-sm font-black text-indigo-900 mb-1">Allow Comments</h4>
                                <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-widest">Let others interact with your work</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="allow_comments" value="1" {{ old('allow_comments', $post->allow_comments) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-14 h-8 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-gradient-to-tr from-indigo-500 to-purple-600 text-white font-black py-5 rounded-3xl shadow-xl shadow-indigo-100 hover:scale-[1.02] active:scale-[0.98] transition-all tracking-widest uppercase text-xs">Update Capture</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
