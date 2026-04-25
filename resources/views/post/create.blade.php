<x-social-layout>
    <x-slot name="title">Create New Post - PhotoJan</x-slot>
    
    <div class="max-w-2xl mx-auto px-4 py-12" x-data="editor()">
        <!-- Header -->
        <div class="flex items-center space-x-6 mb-10">
            <a href="{{ route('photographer.create') }}" class="w-12 h-12 flex items-center justify-center rounded-full bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Create New Post</h1>
                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Portfolio Update / Social</p>
            </div>
        </div>

        <form id="post-form" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20">
            @csrf
            <input type="hidden" name="type" x-model="type">

            <!-- Type Selection -->
            <div class="bg-white p-4 rounded-[2rem] border border-gray-100 shadow-sm flex items-center space-x-2">
                <button type="button" @click="type = 'post'; mediaUrls = []; activeIndex = 0" 
                        class="flex-1 py-3 rounded-2xl font-black uppercase tracking-widest text-xs transition-all duration-300"
                        :class="type === 'post' ? 'bg-indigo-600 text-white shadow-lg' : 'bg-transparent text-gray-400 hover:text-gray-600'">
                    Post
                </button>
                <button type="button" @click="type = 'reel'; mediaUrls = []; activeIndex = 0" 
                        class="flex-1 py-3 rounded-2xl font-black uppercase tracking-widest text-xs transition-all duration-300"
                        :class="type === 'reel' ? 'bg-indigo-600 text-white shadow-lg' : 'bg-transparent text-gray-400 hover:text-gray-600'">
                    Reel
                </button>
            </div>

            <!-- Media Upload Section -->
            <div class="bg-white p-8 rounded-[3rem] border border-gray-100 shadow-sm"
                 @dragover.prevent="isHovering = true" 
                 @dragleave.prevent="isHovering = false" 
                 @drop.prevent="isHovering = false; handleFiles($event.dataTransfer.files)">
                
                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-6" x-text="type === 'post' ? 'Upload Photos (Up to 10)' : 'Upload Video'"></label>
                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <!-- Upload Trigger -->
                    <label class="aspect-square rounded-[2rem] border-2 border-dashed border-gray-100 flex flex-col items-center justify-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition group overflow-hidden">
                        <svg class="w-8 h-8 text-gray-300 group-hover:text-indigo-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span class="text-[9px] font-black text-gray-400 mt-2 uppercase tracking-tighter" x-text="type === 'post' ? 'Add Photo' : 'Add Video'"></span>
                        <input type="file" name="media[]" :multiple="type === 'post'" class="hidden" x-ref="mediaInput"
                               :accept="type === 'post' ? 'image/*' : 'video/*'" 
                               @change="handleFiles($event.target.files)">
                    </label>

                    <!-- Previews -->
                    <template x-for="(url, index) in mediaUrls" :key="index">
                        <div class="aspect-square rounded-[2rem] bg-gray-50 overflow-hidden border border-gray-100 shadow-inner relative group">
                            <template x-if="type === 'post'">
                                <img :src="url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="type === 'reel'">
                                <video :src="url" class="w-full h-full object-cover" muted></video>
                            </template>
                            <button type="button" @click="removeMedia(index)" class="absolute top-2 right-2 w-7 h-7 bg-white/90 backdrop-blur shadow-md rounded-full flex items-center justify-center text-red-500 opacity-0 group-hover:opacity-100 transition duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Details Section -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-8">
                <div class="space-y-4">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Caption</label>
                    <textarea name="caption" rows="5" x-model="caption" required placeholder="What's on your mind?..." class="w-full px-7 py-6 rounded-[2rem] border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 placeholder:text-gray-300 resize-none"></textarea>
                    <div class="flex justify-end">
                        <span class="text-[10px] font-black text-gray-300 tracking-widest" x-text="caption.length + ' / 2200'"></span>
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Location</label>
                    <div class="relative">
                        <svg class="absolute left-6 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <input type="text" name="location" placeholder="Add location..." class="w-full pl-16 pr-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                    </div>
                </div>
            </div>

            <!-- Advanced Settings -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between cursor-pointer" @click="advancedOpen = !advancedOpen">
                    <label class="text-xs font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer">Advanced Settings</label>
                    <svg class="w-5 h-5 text-gray-300 transform transition" :class="advancedOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </div>

                <div x-show="advancedOpen" x-transition.origin.top class="space-y-6 pt-4 border-t border-gray-50">
                    <!-- Allow Comments -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <span class="font-black text-sm text-gray-800 uppercase tracking-tight">Allow Comments</span>
                        </div>
                        <input type="hidden" name="allow_comments" :value="allowComments ? '1' : '0'">
                        <button type="button" @click="allowComments = !allowComments" 
                                class="w-14 h-8 rounded-full relative transition-colors duration-300 focus:outline-none p-1"
                                :class="allowComments ? 'bg-indigo-600' : 'bg-gray-200'">
                            <span class="absolute left-1 top-1 bg-white w-6 h-6 rounded-full shadow-md transition-transform duration-300"
                                  :class="allowComments ? 'translate-x-6' : 'translate-x-0'"></span>
                        </button>
                    </div>

                    <!-- Share to Stories -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="font-black text-sm text-gray-800 uppercase tracking-tight">Share to Story</span>
                        </div>
                        <input type="hidden" name="share_as_story" :value="shareStory ? '1' : '0'">
                        <button type="button" @click="shareStory = !shareStory" 
                                class="w-14 h-8 rounded-full relative transition-colors duration-300 focus:outline-none p-1"
                                :class="shareStory ? 'bg-indigo-600' : 'bg-gray-200'">
                            <span class="absolute left-1 top-1 bg-white w-6 h-6 rounded-full shadow-md transition-transform duration-300"
                                  :class="shareStory ? 'translate-x-6' : 'translate-x-0'"></span>
                        </button>
                    </div>

                    <!-- Schedule -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="font-black text-sm text-gray-800 uppercase tracking-tight">Schedule Post</span>
                            </div>
                            <button type="button" @click="scheduled = !scheduled" 
                                    class="w-14 h-8 rounded-full relative transition-colors duration-300 focus:outline-none p-1"
                                    :class="scheduled ? 'bg-indigo-600' : 'bg-gray-200'">
                                <span class="absolute left-1 top-1 bg-white w-6 h-6 rounded-full shadow-md transition-transform duration-300"
                                      :class="scheduled ? 'translate-x-6' : 'translate-x-0'"></span>
                            </button>
                        </div>
                        <div x-show="scheduled" x-transition class="pt-2">
                            <input type="datetime-local" name="scheduled_at" class="w-full px-6 py-4 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-lg text-gray-900">
                        </div>
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 p-8 rounded-[2rem] border border-red-100">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-red-400 mb-3">Fix Errors</label>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-red-600 font-bold">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="pt-10">
                <button type="submit" class="w-full py-7 rounded-[2.5rem] bg-gray-900 text-white font-black text-2xl hover:bg-black transform transition hover:-translate-y-2 shadow-[0_20px_50px_rgba(0,0,0,0.15)] active:scale-95 flex items-center justify-center">
                    Share Post
                    <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        function editor() {
            return {
                type: 'post',
                mediaUrls: [],
                activeIndex: 0,
                isHovering: false,
                caption: '',
                advancedOpen: true,
                allowComments: true,
                shareStory: true,
                scheduled: false,
                handleFiles(files) {
                    if (!files || files.length === 0) return;
                    
                    const newFiles = Array.from(files);
                    if (this.type === 'reel') {
                        this.mediaUrls = [URL.createObjectURL(newFiles[0])];
                    } else {
                        const newUrls = newFiles.map(file => URL.createObjectURL(file));
                        this.mediaUrls = [...this.mediaUrls, ...newUrls].slice(0, 10);
                    }
                },
                removeMedia(index) {
                    this.mediaUrls.splice(index, 1);
                    if (this.mediaUrls.length === 0) {
                        this.$refs.mediaInput.value = '';
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-social-layout>
