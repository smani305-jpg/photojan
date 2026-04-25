<x-social-layout>
    <x-slot name="title">{{ $type === 'assistant' ? 'Assistant' : ($type === 'wedding_company' ? 'Wedding Company' : ucfirst($type)) }} Ads - PhotoJan</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
            <div class="flex items-center space-x-6">
                <a href="{{ route('hub') }}" class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center text-gray-400 hover:text-indigo-600 transition-all hover:shadow-lg active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-4xl font-black text-gray-900 tracking-tight">
                        @if($type === 'assistant') Assistants
                        @elseif($type === 'wedding_company') Wedding Companies
                        @elseif($type === 'sell') Marketplace
                        @elseif($type === 'rent') Rentals
                        @else {{ ucfirst($type) }}
                        @endif
                    </h1>
                    <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Marketplace / {{ $type }}</p>
                </div>
            </div>
            
            <div class="flex flex-col gap-4 w-full md:max-w-md lg:max-w-lg" x-data="{ 
                query: '{{ request('search') }}', 
                suggestions: [], 
                showSuggestions: false,
                fetchSuggestions() {
                    if (this.query.length < 2) {
                        this.suggestions = [];
                        this.showSuggestions = false;
                        return;
                    }
                    fetch(`/marketplace/suggestions?query=${this.query}&type={{ $type }}`)
                        .then(res => res.json())
                        .then(data => {
                            this.suggestions = data;
                            this.showSuggestions = data.length > 0;
                        });
                }
            }">
                <!-- Search Bar (Row 1) -->
                <form action="{{ route('marketplace.index') }}" method="GET" class="w-full" @click.away="showSuggestions = false">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input type="text" name="search" 
                               x-model="query"
                               @input.debounce.300ms="fetchSuggestions(); if(!showSuggestions) $el.closest('form').submit()"
                               placeholder="Search for {{ str_replace('_', ' ', $type) }}..." 
                               class="pl-16 pr-6 py-4 w-full border-transparent bg-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:bg-white text-sm font-bold transition-all outline-none uppercase tracking-widest text-gray-700 shadow-sm"
                               autocomplete="off">
                        
                        <!-- Suggestions Dropdown -->
                        <div x-show="showSuggestions" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute z-50 left-0 right-0 mt-2 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                            <template x-for="item in suggestions" :key="item">
                                <button type="button" @click="query = item; showSuggestions = false; $nextTick(() => $el.closest('form').submit())" 
                                    class="w-full text-left px-8 py-4 text-[10px] font-black uppercase tracking-widest text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center space-x-4 border-b border-gray-50 last:border-0">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <span x-text="item"></span>
                                </button>
                            </template>
                        </div>

                        <!-- Keep other filters in search -->
                        @if(request('location')) <input type="hidden" name="location" value="{{ request('location') }}"> @endif
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    </div>
                </form>

                <!-- Dropdowns (Row 2) -->
                <form action="{{ route('marketplace.index') }}" method="GET" id="filterForm" class="grid grid-cols-1 gap-4 w-full">
                    <input type="hidden" name="type" value="{{ $type }}">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif

                    <!-- District Filter -->
                    <div class="relative">
                        <select name="location" onchange="this.form.submit()" class="w-full pl-6 pr-12 py-4 text-xs font-black uppercase tracking-widest text-gray-700 border-transparent bg-gray-100 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition appearance-none">
                            <option value="">All Districts</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->name }}" {{ $location == $district->name ? 'selected' : '' }}>{{ $district->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    @if($type === 'rent' || $type === 'sell')
                    <!-- Gear Category Filter -->
                    <div class="relative">
                        <select name="category" onchange="this.form.submit()" class="w-full pl-6 pr-12 py-4 text-xs font-black uppercase tracking-widest text-gray-700 border-transparent bg-gray-100 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition appearance-none">
                            <option value="">All Categories</option>
                            @foreach(['Camera', 'Lens', 'Stand', 'Flash'] as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($items as $item)
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-500 group">
                    <a href="{{ route('photographer.profile', $item->user) }}" class="block">
                        <!-- Image Carousel/Static -->
                        <div class="aspect-[4/3] bg-gray-100 relative overflow-hidden">
                            @if($item->hasMedia('marketplace_images'))
                                <img src="{{ $item->getFirstMediaUrl('marketplace_images') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            
                            @if($type !== 'assistant' && $type !== 'wedding_company')
                            <div class="absolute top-6 right-6 px-4 py-2 rounded-2xl bg-white/90 backdrop-blur-md shadow-sm">
                                <span class="text-xl font-black text-gray-900">₹{{ number_format($item->price) }}</span>
                            </div>
                            @endif

                            <div class="absolute bottom-6 left-6 px-4 py-2 rounded-xl bg-black/20 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-widest">
                                {{ $item->category }}
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="p-8 pb-0">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden border border-gray-100">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($item->user->name) }}&background=random" class="w-full h-full object-cover">
                                </div>
                                <span class="text-sm font-bold text-gray-600">{{ $item->user->name }}</span>
                                <span class="text-gray-300">•</span>
                                <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $item->created_at->diffForHumans() }}</span>
                            </div>

                            <h3 class="text-2xl font-black text-gray-900 leading-tight mb-3 group-hover:text-indigo-600 transition">{{ $item->title }}</h3>
                            <p class="text-gray-500 text-sm font-medium line-clamp-2 mb-6">{{ $item->description }}</p>
                        </div>
                    </a>

                    <div class="p-8 pt-6">
                        <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                            <div class="flex items-center text-gray-400">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                <span class="text-xs font-bold">{{ $item->location ?? 'Kerala' }}</span>
                            </div>
                            
                            <a href="tel:{{ $item->contact_number }}" class="flex items-center space-x-2 text-indigo-600 hover:text-indigo-700 transition">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <span class="text-sm font-black uppercase tracking-widest">Call</span>
                            </a>
                        </div>
                        @if($type === 'assistant' || $type === 'wedding_company' || $type === 'photographer' || $type === 'videographer')
                            @php
                                $busyDates = $item->user->bookings->pluck('event_date')->map(fn($d) => $d->format('Y-m-d'))->toArray();
                                $isBusyToday = in_array(now()->format('Y-m-d'), $busyDates);
                            @endphp
                            <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between" x-data="{ showSchedule: false }">
                                <div class="flex items-center space-x-2">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $isBusyToday ? 'bg-red-400' : 'bg-green-400' }} opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 {{ $isBusyToday ? 'bg-red-500' : 'bg-green-500' }}"></span>
                                    </span>
                                    <span class="text-[10px] font-black uppercase tracking-widest {{ $isBusyToday ? 'text-red-500' : 'text-green-600' }}">
                                        {{ $isBusyToday ? 'Busy Today' : 'Available Today' }}
                                    </span>
                                </div>
                                
                                <button @click="showSchedule = true" class="text-[10px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>View Schedule</span>
                                </button>

                                <!-- Schedule Modal -->
                                <div x-show="showSchedule" 
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm"
                                    @click.away="showSchedule = false"
                                    style="display: none;">
                                    <div class="bg-white rounded-[2.5rem] w-full max-w-sm overflow-hidden shadow-2xl" @click.stop>
                                        <div class="p-8">
                                            <div class="flex items-center justify-between mb-6">
                                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Availability</h3>
                                                <button @click="showSchedule = false" class="text-gray-400 hover:text-gray-600">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>
                                            
                                            <div class="space-y-4">
                                                @forelse($item->user->bookings->take(5) as $booking)
                                                    <div class="flex items-center justify-between p-4 rounded-2xl bg-red-50 border border-red-100/50">
                                                        <div class="flex items-center space-x-3">
                                                            <div class="w-10 h-10 rounded-xl bg-red-500 flex flex-col items-center justify-center text-white font-black text-[10px]">
                                                                <span>{{ $booking->event_date->format('M') }}</span>
                                                                <span class="text-sm -mt-1">{{ $booking->event_date->format('d') }}</span>
                                                            </div>
                                                            <span class="text-xs font-black text-red-700 uppercase tracking-widest">Booked / Busy</span>
                                                        </div>
                                                        <span class="text-[10px] font-bold text-red-400 uppercase tracking-tighter">{{ $booking->event_date->format('l') }}</span>
                                                    </div>
                                                @empty
                                                    <div class="py-12 text-center">
                                                        <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                        </div>
                                                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Fully Available</p>
                                                        <p class="text-[10px] text-gray-300 font-bold mt-1 uppercase tracking-tighter">No busy dates recorded</p>
                                                    </div>
                                                @endforelse
                                            </div>

                                            <button @click="showSchedule = false" class="w-full mt-8 py-4 rounded-2xl bg-gray-900 text-white font-black text-xs uppercase tracking-widest hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                                                Got it
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 rounded-[2rem] bg-gray-50 flex items-center justify-center text-gray-200 mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight">No ads found</h3>
                    <p class="text-gray-400 font-medium mt-2">Be the first to post an ad in this category!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $items->links() }}
        </div>
    </div>
</x-social-layout>
