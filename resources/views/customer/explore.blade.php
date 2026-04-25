<x-social-layout>
    <x-slot name="title">Explore Talent - PhotoJan</x-slot>
    <x-slot name="head">
        <style>
            .hide-scrollbar::-webkit-scrollbar { display: none; }
            .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
            
            /* Flatpickr Custom Theme */
            .flatpickr-calendar {
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: blur(10px);
                border-radius: 2rem !important;
                border: 1px solid #f3f4f6 !important;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1) !important;
                padding: 10px;
                font-family: inherit !important;
            }
            .flatpickr-day.selected {
                background: #4f46e5 !important;
                border-color: #4f46e5 !important;
                border-radius: 12px !important;
            }
            .flatpickr-day:hover {
                background: #f5f3ff !important;
                border-radius: 12px !important;
            }
            .flatpickr-months .flatpickr-month {
                color: #111827 !important;
                fill: #111827 !important;
            }
            .flatpickr-current-month .flatpickr-monthDropdown-months {
                font-weight: 900 !important;
                text-transform: uppercase;
                letter-spacing: 0.1em;
            }
            .flatpickr-weekday {
                font-weight: 900 !important;
                color: #9ca3af !important;
                font-size: 10px !important;
                text-transform: uppercase;
            }
        </style>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    </x-slot>

    <div class="max-w-6xl w-full mx-auto px-4 py-8">
        <!-- Header Section (Marketplace Style) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
            <div class="flex items-center space-x-6">
                <a href="{{ route('hub') }}" class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center text-gray-400 hover:text-indigo-600 transition-all hover:shadow-lg active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-4xl font-black text-gray-900 tracking-tight">Explore Talent</h1>
                    <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Discovery / Photographers</p>
                </div>
            </div>
            
            <div class="flex flex-col gap-6 w-full">
                <!-- Search Bar (Full Width) -->
                <form action="{{ route('customer.explore') }}" method="GET" x-data="{}" class="w-full">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               @input.debounce.500ms="$el.closest('form').submit()"
                               placeholder="Search photographers by name, username or bio..." 
                               class="pl-16 pr-6 py-4 w-full border-transparent bg-gray-50 rounded-[2rem] focus:ring-4 focus:ring-indigo-500/10 focus:bg-white text-sm font-bold transition-all outline-none uppercase tracking-widest text-gray-700 shadow-sm">
                        
                        <!-- Keep other filters in search -->
                        @if(request('availability')) <input type="hidden" name="availability" value="{{ request('availability') }}"> @endif
                        @if(request('date')) <input type="hidden" name="date" value="{{ request('date') }}"> @endif
                        @if(request('location')) <input type="hidden" name="location" value="{{ request('location') }}"> @endif
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    </div>
                </form>

                <!-- Filters Form (2 per row Grid Style) -->
                <form action="{{ route('customer.explore') }}" method="GET" id="searchForm" class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    <!-- Row 1: Availability & Date -->
                    <div class="flex items-center gap-4">
                        <!-- Availability Toggle -->
                        <div class="flex p-1 bg-gray-100 rounded-2xl flex-1">
                            <label class="flex-1">
                                <input type="radio" name="availability" value="" @click="showDate = false; $nextTick(() => $el.closest('form').submit())" {{ !request('availability') ? 'checked' : '' }} class="hidden peer">
                                <div class="py-2.5 text-[10px] font-black uppercase tracking-widest text-center cursor-pointer rounded-xl transition-all duration-300 peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:shadow-md text-gray-400">
                                    All Talent
                                </div>
                            </label>
                            <label class="flex-1">
                                <input type="radio" name="availability" value="available" @click="showDate = true; if(!{{ request('date') ? 'true' : 'false' }}) $nextTick(() => $el.closest('form').submit())" {{ request('availability') === 'available' ? 'checked' : '' }} class="hidden peer">
                                <div class="py-2.5 text-[10px] font-black uppercase tracking-widest text-center cursor-pointer rounded-xl transition-all duration-300 peer-checked:bg-green-500 peer-checked:text-white peer-checked:shadow-md text-gray-400">
                                    Available
                                </div>
                            </label>
                        </div>

                        <!-- Date Picker (Flatpickr) -->
                        <div x-show="showDate" x-transition class="relative flex-1">
                            <input type="text" id="datePicker" name="date" value="{{ request('date', date('Y-m-d')) }}" 
                                   class="w-full pl-12 pr-6 py-3.5 rounded-2xl border-gray-100 bg-white shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-xs uppercase tracking-widest text-gray-700 min-w-[180px]">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 pointer-events-none text-indigo-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Location & Category -->
                    <div class="flex items-center gap-4">
                        <!-- Location Select -->
                        <div class="relative flex-1">
                            <select name="location" onchange="this.form.submit()" class="w-full pl-6 pr-12 py-3.5 rounded-2xl border-gray-100 bg-white shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-xs uppercase tracking-widest text-gray-700 appearance-none">
                                <option value="">All Districts</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->name }}" {{ request('location') == $district->name ? 'selected' : '' }}>{{ $district->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="relative flex-1">
                            <select name="category" onchange="this.form.submit()" class="w-full pl-6 pr-12 py-3.5 rounded-2xl border-gray-100 bg-white shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-xs uppercase tracking-widest text-gray-700 appearance-none">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Photographer Grid (Marketplace Style) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($photographers as $photographer)
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-500 group relative">
                    <a href="{{ route('photographer.profile', $photographer) }}" class="block">
                        <!-- Profile Portrait -->
                        <div class="aspect-[4/3] bg-gray-100 relative overflow-hidden">
                            @php
                                $imageUrl = $photographer->getFirstMediaUrl('profile_photos');
                                if(!$imageUrl) {
                                    // Fallback to a high-quality professional human portrait
                                    $imageUrl = 'https://i.pravatar.cc/800?u=' . $photographer->id;
                                }
                            @endphp
                            <img src="{{ $imageUrl }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            
                            <div class="absolute bottom-6 left-6 px-4 py-2 rounded-xl bg-black/20 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-widest flex items-center space-x-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                <span>{{ $photographer->location ?? 'Kerala' }}</span>
                            </div>
                        </div>

                        <div class="p-8 pb-0">
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 rounded-2xl overflow-hidden border-2 border-indigo-50 shadow-sm">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($photographer->name) }}&background=random&size=200" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-gray-900 tracking-tight">{{ $photographer->name }}</h3>
                                        <div class="flex items-center space-x-2">
                                            <div class="flex text-yellow-400">
                                                @php $rating = round($photographer->reviews_avg_rating ?? 5); @endphp
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3 h-3 {{ $i <= $rating ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                @endfor
                                            </div>
                                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $photographer->posts_count }} Posts</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="p-8 pt-6">
                        <div class="flex gap-4">
                            <a href="{{ route('photographer.profile', $photographer) }}" class="flex-1 py-4 rounded-2xl bg-gray-900 text-white font-black text-[10px] uppercase tracking-widest hover:bg-gray-800 transition shadow-lg text-center">
                                View Portfolio
                            </a>
                            <button class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-100 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-gray-200">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">No photographers found</h3>
                    <p class="text-gray-500 font-medium">Try adjusting your filters or search terms.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datePicker", {
                dateFormat: "Y-m-d",
                minDate: "today",
                disableMobile: "true",
                onChange: function(selectedDates, dateStr, instance) {
                    instance.element.closest('form').submit();
                }
            });
        });
    </script>
</x-social-layout>

