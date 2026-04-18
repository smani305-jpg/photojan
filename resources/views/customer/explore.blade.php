<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight leading-tight">
                {{ __('Explore Talent') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl p-8 border border-gray-100">
                
                <!-- Search & Filters -->
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12 gap-6">
                    <div class="flex-1">
                        <h3 class="text-4xl font-extrabold text-gray-900 tracking-tight">Discover Photographers</h3>
                        <p class="text-gray-500 mt-2 font-medium">Connect with the top professional talent in Kerala.</p>
                    </div>
                    
                    <form action="{{ route('customer.explore') }}" method="GET" class="flex flex-col sm:flex-row w-full lg:w-auto gap-3">
                        <!-- Category Select -->
                        <div class="relative group min-w-[180px]">
                            <select name="category" onchange="this.form.submit()" 
                                    class="block w-full px-5 py-3.5 text-sm border-gray-200 focus:ring-2 focus:ring-indigo-500 rounded-2xl bg-gray-50 text-gray-700 font-bold shadow-sm appearance-none cursor-pointer">
                                <option value="">Every Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Select -->
                        <div class="relative group min-w-[150px]">
                            <select name="max_price" onchange="this.form.submit()" 
                                    class="block w-full px-5 py-3.5 text-sm border-gray-200 focus:ring-2 focus:ring-indigo-500 rounded-2xl bg-gray-50 text-gray-700 font-bold shadow-sm appearance-none cursor-pointer">
                                <option value="">Any Price</option>
                                <option value="5000" {{ request('max_price') == '5000' ? 'selected' : '' }}>Under ₹5k</option>
                                <option value="10000" {{ request('max_price') == '10000' ? 'selected' : '' }}>Under ₹10k</option>
                                <option value="25000" {{ request('max_price') == '25000' ? 'selected' : '' }}>Under ₹25k</option>
                                <option value="50000" {{ request('max_price') == '50000' ? 'selected' : '' }}>Under ₹50k</option>
                            </select>
                        </div>

                        <!-- Location Select -->
                        <div class="relative group min-w-[180px]">
                            <select name="location" onchange="this.form.submit()" 
                                    class="block w-full px-5 py-3.5 text-sm border-gray-200 focus:ring-2 focus:ring-indigo-500 rounded-2xl bg-gray-50 text-gray-700 font-bold shadow-sm appearance-none cursor-pointer">
                                <option value="">Everywhere</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->name }}" {{ request('location') == $district->name ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Search Box -->
                        <div class="relative flex-grow sm:min-w-[300px]">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search by name or style..." 
                                   class="pl-11 pr-24 py-3.5 w-full border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 bg-gray-50 text-sm font-medium shadow-sm transition-all focus:bg-white">
                            <button type="submit" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);" 
                                    class="absolute right-1 top-1 bottom-1 text-white px-6 rounded-xl font-bold text-xs uppercase tracking-widest hover:opacity-90 transition shadow-lg active:scale-95">
                                Find
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Photographer Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    @foreach($photographers as $photographer)
                    <!-- Card -->
                    <div x-data="{ openInquiry: false }" class="group bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <!-- Portfolio Header -->
                        <div class="h-40 relative border-b border-gray-50 overflow-hidden">
                            @php
                                $latestPost = $photographer->posts->first();
                                $imageUrl = $latestPost ? $latestPost->getFirstMediaUrl('posts') : null;
                                
                                // Determine specialization keyword
                                $isWildlife = str_contains(strtolower($photographer->bio), 'wildlife') || str_contains(strtolower($photographer->bio), 'nature');
                                $isWedding = str_contains(strtolower($photographer->bio), 'wedding') || str_contains(strtolower($photographer->bio), 'bridal');
                            @endphp
                            
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 filter blur-[2px] opacity-40">
                                <div class="absolute inset-0 bg-gradient-to-b from-white/20 to-white/90"></div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center"></div>
                            @endif

                            <!-- Floating Badge -->
                            @if($isWedding || $isWildlife)
                            <div class="absolute top-4 left-4 z-20">
                                <span class="px-3 py-1 bg-white/80 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm {{ $isWildlife ? 'text-green-600' : 'text-pink-600' }}">
                                    {{ $isWildlife ? 'Wildlife Expert' : 'Wedding Expert' }}
                                </span>
                            </div>
                            @endif

                            <!-- Message Button -->
                            <button @click="openInquiry = true" 
                                    class="absolute top-4 right-4 z-20 p-2 bg-white/80 backdrop-blur-md rounded-xl text-indigo-600 shadow-sm hover:bg-white hover:scale-110 transition active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </button>
                        </div>

                        <!-- Profile Section -->
                        <div class="px-6 pb-8 text-center -mt-16 relative z-10">
                            <!-- Large Avatar -->
                            <div class="mx-auto w-24 h-24 bg-white rounded-3xl p-1 shadow-xl border border-white mb-4 transform transition-transform duration-500 group-hover:scale-105 group-hover:rotate-3">
                                @if($photographer->hasMedia('avatar'))
                                    <img src="{{ $photographer->getFirstMediaUrl('avatar') }}" alt="{{ $photographer->name }}" class="w-full h-full object-cover rounded-[1.2rem]">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 rounded-[1.2rem] flex items-center justify-center text-white font-bold text-3xl uppercase shadow-inner">
                                        {{ substr($photographer->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>

                            <h4 class="text-xl font-extrabold text-gray-900 tracking-tight">{{ $photographer->name }}</h4>
                            
                            <!-- Rating -->
                            <div class="flex items-center justify-center space-x-1 mt-1 mb-1">
                                @php $rating = round($photographer->reviews_avg_rating ?? 5); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                                <span class="text-xs font-bold text-gray-400 ml-1">({{ number_format($photographer->reviews_avg_rating ?? 5, 1) }})</span>
                            </div>

                            <p class="text-xs font-bold text-indigo-500 uppercase tracking-widest mb-4">Starts at ₹{{ number_format($photographer->starting_price ?? 15000) }}</p>
                            
                            <!-- Stats Row -->
                            <div class="flex items-center justify-center space-x-6 mb-6 border-y border-gray-50 py-3">
                                <div class="text-center">
                                    <span class="block text-sm font-extrabold text-gray-900">{{ $photographer->posts_count ?? 0 }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Posts</span>
                                </div>
                                <div class="w-px h-6 bg-gray-100"></div>
                                <div class="text-center">
                                    <span class="block text-sm font-extrabold text-gray-900">{{ $photographer->likes_count ?? 0 }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Likes</span>
                                </div>
                            </div>

                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-6 min-h-[40px] italic">"{{ $photographer->bio ?? 'Ready to capture your next big moment.' }}"</p>
                            
                            <div class="flex items-center justify-center text-xs text-gray-400 font-bold mb-6">
                                <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                {{ $photographer->location ?? 'Kerala, India' }}
                            </div>
                            
                            <a href="{{ route('photographer.profile', $photographer) }}" 
                               class="group/btn relative inline-flex items-center justify-center w-full py-3.5 px-6 font-bold text-white transition-all duration-300 rounded-2xl overflow-hidden shadow-lg hover:shadow-indigo-200">
                                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 transition-all duration-300 group-hover/btn:scale-105"></div>
                                <span class="relative flex items-center">
                                    View Portfolio 
                                    <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </span>
                            </a>
                        </div>

                        <!-- Inquiry Modal -->
                        <template x-if="openInquiry">
                            <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                                <div @click.away="openInquiry = false" class="bg-white rounded-[2.5rem] w-full max-w-md shadow-2xl p-8 overflow-hidden relative">
                                    <div class="absolute top-0 right-0 p-4">
                                        <button @click="openInquiry = false" class="text-gray-400 hover:text-gray-900 transition p-2">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>

                                    <div class="text-center mb-8">
                                        <div class="mx-auto w-20 h-20 bg-indigo-50 rounded-3xl flex items-center justify-center text-indigo-600 mb-4">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <h3 class="text-2xl font-extrabold text-gray-900">Contact {{ explode(' ', $photographer->name)[0] }}</h3>
                                        <p class="text-sm font-medium text-gray-500 mt-2 text-center">Check availability for your event date</p>
                                    </div>

                                    <form action="{{ route('messages.store') }}" method="POST" class="space-y-6">
                                        @csrf
                                        <input type="hidden" name="receiver_id" value="{{ $photographer->id }}">
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Event Date</label>
                                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}"
                                                   class="w-full px-5 py-3.5 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-700 shadow-sm transition">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Your Message</label>
                                            <textarea name="content" rows="4" required placeholder="Hi {{ explode(' ', $photographer->name)[0] }}! I'm interested in booking you for my event. Are you available?"
                                                      class="w-full px-5 py-3.5 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-indigo-500 font-medium text-gray-700 shadow-sm transition"></textarea>
                                        </div>

                                        <button type="submit" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);"
                                                class="w-full py-4 text-white font-bold rounded-2xl shadow-xl hover:shadow-indigo-200 transition-all active:scale-95 transform">
                                            Send Inquiry
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                    @endforeach
                    
                    @if($photographers->isEmpty())
                        <div class="col-span-full text-center py-20 text-gray-500">
                            No photographers found matching your search.
                        </div>
                    @endif
                    
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>
