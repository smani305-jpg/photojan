<x-social-layout>
    <div class="max-w-[70rem] w-full mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-20 h-full flex items-center justify-center" x-data="editor()">
        
        <!-- Main Form Card -->
        <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-100 overflow-hidden w-full flex flex-col md:flex-row min-h-[600px] md:h-[650px]">
            
            <!-- Mobile Header (Visible only on small screens) -->
            <div class="md:hidden flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-white sticky top-0 z-20">
                <button type="button" onclick="history.back()" class="text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </button>
                <h2 class="font-bold text-lg">Create new post</h2>
                <button type="submit" form="post-form" class="text-[#515bd4] font-bold hover:text-indigo-800 transition">Share</button>
            </div>

            <!-- Left Section: Media Selection/Preview -->
            <div class="w-full md:w-[55%] bg-gray-50/50 flex flex-col items-center justify-center relative border-r border-gray-100 group">
                
                <!-- Type Selection Tabs (Post / Reel) -->
                <div class="absolute top-6 left-1/2 -translate-x-1/2 bg-gray-100 rounded-full p-1 flex items-center space-x-1 z-10">
                    <button type="button" @click="type = 'post'; mediaUrl = null; $refs.mediaInput.value = ''" 
                            class="px-5 py-1.5 rounded-full text-sm font-semibold transition-all duration-200"
                            :class="type === 'post' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                        Post
                    </button>
                    <button type="button" @click="type = 'reel'; mediaUrl = null; $refs.mediaInput.value = ''" 
                            class="px-5 py-1.5 rounded-full text-sm font-semibold transition-all duration-200"
                            :class="type === 'reel' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                        Reel
                    </button>
                </div>

                <!-- Empty State -->
                <div x-show="mediaUrls.length === 0" 
                     @dragover.prevent="isHovering = true" 
                     @dragleave.prevent="isHovering = false" 
                     @drop.prevent="isHovering = false; handleFiles($event.dataTransfer.files)"
                     class="flex flex-col items-center justify-center p-12 text-center w-full h-full transition-all duration-500 ease-out"
                     :class="isHovering ? 'bg-indigo-50/50 scale-[1.02]' : 'bg-gray-50/50'">
                    
                    <div class="mb-6 relative transition-transform duration-500" :class="isHovering ? 'scale-110' : ''">
                        <div class="absolute inset-0 bg-indigo-200 blur-2xl opacity-20 animate-pulse"></div>
                        <svg class="w-32 h-32 text-indigo-100 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-[#5c3cff] z-20">
                             <svg class="w-10 h-10 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                    </div>

                    <h3 class="text-2xl font-light text-gray-800 tracking-tight" x-text="type === 'post' ? 'Drag photos here' : 'Drag video here'"></h3>
                    <p class="text-xs text-gray-400 mt-2 font-medium tracking-wider uppercase opacity-60" x-text="type === 'post' ? 'High quality PNG or JPG' : 'Vertical MP4 or MOV'"></p>
                    
                    <button type="button" @click="$refs.mediaInput.click()" class="mt-8 px-8 py-3 bg-gradient-to-r from-[#5c3cff] to-[#7c5cff] hover:from-[#4d32d6] hover:to-[#5c3cff] text-white rounded-xl font-bold transition-all duration-300 shadow-[0_10px_20px_rgba(92,60,255,0.2)] hover:shadow-[0_15px_25px_rgba(92,60,255,0.3)] hover:-translate-y-0.5 text-sm uppercase tracking-widest">
                        Choose from Device
                    </button>
                    
                    <!-- Functional Grid -->
                    <div class="mt-12 bg-white/40 backdrop-blur-md border border-white/60 rounded-2xl p-4 w-40 relative group/grid shadow-sm hover:shadow-md transition-shadow duration-300">
                         <div class="grid grid-cols-2 gap-3" @click="$refs.mediaInput.click()">
                             <div class="aspect-square bg-white border border-gray-100 rounded-lg shadow-inner flex items-center justify-center cursor-pointer hover:bg-gray-50 transition-colors">
                                 <svg class="w-4 h-4 text-indigo-300" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                             </div>
                             <div class="aspect-square bg-gray-50 flex items-center justify-center text-gray-400 text-lg border border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-400 hover:text-indigo-400 hover:bg-indigo-50 transition-all">
                                 <span class="font-light">+</span>
                             </div>
                             <div class="aspect-square bg-gray-50 flex items-center justify-center text-gray-400 text-lg border border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-400 hover:text-indigo-400 hover:bg-indigo-50 transition-all">
                                 <span class="font-light">+</span>
                             </div>
                             <div class="aspect-square bg-gray-50 flex items-center justify-center text-gray-400 text-lg border border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-400 hover:text-indigo-400 hover:bg-indigo-50 transition-all">
                                 <span class="font-light">+</span>
                             </div>
                         </div>
                         <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 w-48 text-center transition-all duration-300 group-hover/grid:translate-y-1">
                             <div class="inline-block bg-white/80 backdrop-blur-sm border border-gray-100 text-gray-500 text-[10px] px-4 py-1.5 rounded-full whitespace-nowrap shadow-sm font-semibold tracking-wide">Select multiple photos</div>
                         </div>
                    </div>
                </div>

                 <!-- Preview State (Multi-image Slider) -->
                <div x-show="mediaUrls.length > 0" x-cloak class="w-full h-full relative bg-gray-50 flex items-center justify-center p-6 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent"></div>
                    
                    <div class="relative w-full h-full rounded-2xl overflow-hidden shadow-2xl border border-white bg-white/20 backdrop-blur-sm group/preview">
                        <!-- Navigation Arrows -->
                        <template x-if="type === 'post' && mediaUrls.length > 1">
                            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 flex items-center justify-between px-4 z-20 opacity-0 group-hover/preview:opacity-100 transition-opacity">
                                <button type="button" x-show="activeIndex > 0" @click="activeIndex--" class="bg-white/80 text-gray-800 p-2 rounded-full shadow-lg hover:bg-white transition transform active:scale-90">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <div x-show="activeIndex === 0"></div>
                                <button type="button" x-show="activeIndex < mediaUrls.length - 1" @click="activeIndex++" class="bg-white/80 text-gray-800 p-2 rounded-full shadow-lg hover:bg-white transition transform active:scale-90">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </template>

                        <div class="flex h-full transition-transform duration-500 ease-out" :style="`transform: translateX(-${activeIndex * 100}%)`">
                            <template x-for="(url, index) in mediaUrls" :key="index">
                                <div class="flex-shrink-0 w-full h-full flex items-center justify-center">
                                    <template x-if="type === 'post'">
                                        <img :src="url" class="w-full h-full object-contain">
                                    </template>
                                    <template x-if="type === 'reel'">
                                        <video :src="url" class="w-full h-full object-contain" controls autoplay muted loop></video>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Remove Button (Current Image) -->
                    <button type="button" @click="removeMedia(activeIndex)" 
                            class="absolute top-8 right-8 bg-white/80 hover:bg-red-500 hover:text-white text-gray-800 p-2.5 rounded-full backdrop-blur-xl transition-all duration-300 shadow-xl z-30 border border-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    
                    <!-- Multi-image Indicator -->
                    <div class="absolute bottom-8 right-8 bg-white/80 text-gray-800 px-3 py-1.5 rounded-lg text-xs backdrop-blur-xl z-20 font-bold shadow-lg border border-white flex items-center space-x-2">
                        <svg class="w-3 h-3 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path></svg>
                        <span x-text="type === 'post' ? (activeIndex + 1) + ' / ' + mediaUrls.length : '00:15'"></span>
                    </div>

                    <!-- Dots (for posts) -->
                    <template x-if="type === 'post' && mediaUrls.length > 1">
                        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex space-x-1.5 z-20">
                            <template x-for="(url, index) in mediaUrls" :key="index">
                                <div @click="activeIndex = index" 
                                     :class="activeIndex === index ? 'bg-indigo-600 scale-125' : 'bg-gray-300 scale-100'"
                                     class="w-1.5 h-1.5 rounded-full transition-all duration-300 cursor-pointer"></div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Right Section: Details -->
            <div class="w-full md:w-[45%] flex flex-col bg-white">
                
                <form id="post-form" action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col h-full relative">
                    @csrf
                    <input type="hidden" name="type" x-model="type">
                    <input type="file" id="media" name="media[]" class="hidden" x-ref="mediaInput" multiple
                           :accept="type === 'post' ? 'image/jpeg,image/png,image/gif,image/webp' : 'video/mp4,video/quicktime,video/x-msvideo'" 
                           @change="handleFiles($event.target.files)" />

                    <!-- Desktop Header -->
                    <div class="hidden md:flex items-center justify-between px-6 py-4 border-b border-gray-100 sticky top-0 bg-white z-20">
                        <h2 class="font-bold text-gray-800 text-base">Create new post</h2>
                        <button type="submit" class="text-[#515bd4] font-bold hover:text-indigo-800 transition text-sm">Share</button>
                    </div>

                    <div class="flex-1 overflow-y-auto overflow-x-hidden p-6 space-y-5 custom-scrollbar">
                        
                        <!-- User Info -->
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 rounded-full border border-gray-200 overflow-hidden bg-gray-100 flex-shrink-0">
                                @if(auth()->check())
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=E5531B&color=fff" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex flex-col leading-tight">
                                <span class="font-bold text-sm text-gray-900">{{ auth()->user()->username ?? 'prophotographer' }}</span>
                                <span class="text-xs text-gray-500">{{ auth()->user()->role === 'photographer' ? 'Professional photographer' : 'Customer' }}</span>
                            </div>
                        </div>

                        <!-- Caption & Formatting Box -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden bg-white">
                            <!-- Format Toolbar -->
                            <div class="flex items-center justify-between px-3 py-2 border-b border-gray-100 bg-gray-50/50">
                                <div class="flex items-center space-x-2 text-gray-500">
                                    <button type="button" class="p-1 hover:bg-gray-200 rounded transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></button>
                                    <button type="button" class="p-1 font-serif italic text-sm hover:bg-gray-200 rounded transition font-bold">I</button>
                                    <button type="button" class="p-1 hover:bg-gray-200 rounded transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg></button>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button type="button" class="flex items-center space-x-1 px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded transition">
                                        <span>#</span> <span>Hashtag</span>
                                    </button>
                                    <button type="button" class="flex items-center space-x-1 px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded transition">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span>Tag Person</span>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Caption Input -->
                            <div class="relative">
                                <textarea id="caption" name="caption" rows="5" x-model="caption"
                                          class="w-full border-0 focus:ring-0 px-3 py-3 text-gray-800 placeholder-gray-400 text-sm leading-relaxed resize-none scrollbar-hide focus:outline-none" 
                                          placeholder="Write a caption..."></textarea>
                                
                                <!-- Emojis & Character Count -->
                                <div class="flex items-center justify-between px-3 pb-2 pt-1">
                                    <button type="button" class="text-gray-400 hover:text-gray-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </button>
                                    <span class="text-[10px] text-gray-400 font-medium" x-text="caption.length + '/' + charLimit"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Add Poll Accordion -->
                        <div class="border border-gray-200 rounded-lg bg-white cursor-pointer hover:bg-gray-50 transition p-3 flex justify-between items-center group">
                            <div class="flex items-center space-x-3 text-gray-800 font-semibold text-sm">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                <span>Add Poll</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>

                        <!-- Location -->
                        <div class="flex items-center space-x-3 pb-2 border-b border-gray-100">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <input type="text" name="location" placeholder="Add location" 
                                   class="w-full border-0 focus:ring-0 p-0 text-gray-800 placeholder-gray-400 text-sm focus:outline-none bg-transparent">
                        </div>

                        <!-- Advanced Settings -->
                        <div class="border border-gray-200 rounded-lg bg-white overflow-hidden shadow-sm mt-4">
                            <div class="p-3 bg-gray-50/50 flex justify-between items-center border-b border-gray-100 cursor-pointer" @click="advancedOpen = !advancedOpen">
                                <div class="flex items-center space-x-2 font-semibold text-gray-800 text-sm">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>Advanced Settings</span>
                                </div>
                                <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="advancedOpen ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                            </div>
                            
                            <div x-show="advancedOpen" class="p-3 space-y-4">
                                <!-- Allow Comments -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        <span class="text-sm text-gray-700">Allow Comments</span>
                                    </div>
                                    <input type="hidden" name="allow_comments" :value="allowComments ? '1' : '0'">
                                    <button type="button" @click="allowComments = !allowComments" 
                                            class="w-10 h-5 rounded-full relative transition-colors duration-200 focus:outline-none"
                                            :class="allowComments ? 'bg-[#515bd4]' : 'bg-gray-300'">
                                        <span class="absolute left-1 top-0.5 bg-white w-4 h-4 rounded-full transition-transform duration-200"
                                              :class="allowComments ? 'translate-x-4' : 'translate-x-0'"></span>
                                    </button>
                                </div>
                                
                                <!-- Share to Stories -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="text-sm text-gray-700">Share to Stories</span>
                                    </div>
                                    <input type="hidden" name="share_as_story" :value="shareStory ? '1' : '0'">
                                    <button type="button" @click="shareStory = !shareStory" 
                                            class="w-10 h-5 rounded-full relative transition-colors duration-200 focus:outline-none"
                                            :class="shareStory ? 'bg-[#515bd4]' : 'bg-gray-300'">
                                        <span class="absolute left-1 top-0.5 bg-white w-4 h-4 rounded-full transition-transform duration-200"
                                              :class="shareStory ? 'translate-x-4' : 'translate-x-0'"></span>
                                    </button>
                                </div>

                                <!-- Scheduled Post -->
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <div class="flex items-center space-x-3">
                                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="text-sm text-gray-700">Scheduled Post</span>
                                        </div>
                                    </div>
                                    <button type="button" @click="scheduled = !scheduled" 
                                            class="w-10 h-5 rounded-full relative transition-colors duration-200 focus:outline-none"
                                            :class="scheduled ? 'bg-[#515bd4]' : 'bg-gray-300'">
                                        <span class="absolute left-1 top-0.5 bg-white w-4 h-4 rounded-full transition-transform duration-200"
                                              :class="scheduled ? 'translate-x-4' : 'translate-x-0'"></span>
                                    </button>
                                </div>
                                
                                <div x-show="scheduled" x-cloak class="mt-2 text-xs">
                                     <input type="datetime-local" name="scheduled_at" class="w-full text-xs rounded border border-gray-200 p-2 text-gray-600 focus:ring-[#515bd4] focus:border-[#515bd4]">
                                </div>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="bg-red-50 p-4 rounded-xl border border-red-100">
                                @foreach ($errors->all() as $error)
                                    <p class="text-xs text-red-600 font-medium">{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editor() {
            return {
                type: 'post',
                mediaUrls: [],
                activeIndex: 0,
                isHovering: false,
                caption: '',
                charLimit: 2200,
                advancedOpen: true,
                allowComments: true,
                shareStory: true,
                scheduled: false,
                handleFiles(files) {
                    if (!files || files.length === 0) return;
                    
                    const newFiles = Array.from(files);
                    if (this.type === 'reel') {
                        // For reels, we still take only one
                        this.mediaUrls = [URL.createObjectURL(newFiles[0])];
                        this.activeIndex = 0;
                    } else {
                        // For posts, we allow multiple
                        const newUrls = newFiles.map(file => URL.createObjectURL(file));
                        this.mediaUrls = [...this.mediaUrls, ...newUrls];
                        this.activeIndex = this.mediaUrls.length - 1;
                    }
                },
                removeMedia(index) {
                    this.mediaUrls.splice(index, 1);
                    if (this.activeIndex >= this.mediaUrls.length) {
                        this.activeIndex = Math.max(0, this.mediaUrls.length - 1);
                    }
                    if (this.mediaUrls.length === 0) {
                        this.$refs.mediaInput.value = '';
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 10px; }
    </style>
</x-social-layout>
