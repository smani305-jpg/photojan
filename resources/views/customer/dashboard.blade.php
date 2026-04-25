<x-social-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        
        <!-- Energetic Welcome Banner -->
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-[2.5rem] p-8 md:p-12 mb-10 shadow-2xl shadow-indigo-200">
            <div class="relative z-10">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-4 tracking-tight">
                    Hello, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                </h1>
                <p class="text-indigo-50 text-lg md:text-xl font-medium max-w-lg leading-relaxed opacity-90">
                    Ready to capture your next big moment? Explore top photographers and manage your bookings all in one place.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('customer.explore') }}" class="px-8 py-3.5 bg-white text-indigo-600 rounded-2xl font-black shadow-lg hover:scale-105 transition-all active:scale-95 uppercase text-sm tracking-wider">
                        Find Photographers
                    </a>
                    <a href="{{ route('messages.index') }}" class="px-8 py-3.5 bg-indigo-500/30 backdrop-blur-md text-white border border-white/20 rounded-2xl font-bold hover:bg-indigo-500/40 transition-all uppercase text-sm tracking-wider">
                        My Chats
                    </a>
                </div>
            </div>
            
            <!-- Abstract Shapes -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-pink-400/20 rounded-full blur-3xl"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Bookings & Activity -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="block text-2xl font-black text-gray-900">{{ $upcomingBookings->count() }}</span>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Upcoming</span>
                    </div>
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-600 mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <span class="block text-2xl font-black text-gray-900">{{ auth()->user()->likes->count() }}</span>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Favorites</span>
                    </div>
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all group col-span-2 sm:col-span-1">
                        <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="block text-2xl font-black text-gray-900">{{ $recentBookings->where('status', 'completed')->count() }}</span>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Completed</span>
                    </div>
                </div>

                <!-- Upcoming Bookings -->
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-8 flex items-center justify-between border-b border-gray-50">
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">Your Schedule</h2>
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-tighter">Live Updates</span>
                    </div>
                    <div class="p-2">
                        @forelse($upcomingBookings as $booking)
                            <div class="p-6 hover:bg-gray-50 transition-all rounded-[2rem] flex items-center group">
                                <div class="w-16 h-16 bg-indigo-100 rounded-2xl overflow-hidden shadow-sm mr-6">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($booking->photographer->name) }}&background=random" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-black text-gray-900">{{ $booking->photographer->name }}</h3>
                                    <div class="flex items-center text-sm text-gray-500 font-medium mt-1">
                                        <svg class="w-4 h-4 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ \Carbon\Carbon::parse($booking->event_date)->format('M d, Y') }}
                                    </div>
                                </div>
                                <a href="{{ route('messages.show', $booking->photographer->id) }}" class="p-3 bg-white border border-gray-100 rounded-2xl text-gray-400 hover:text-indigo-600 hover:border-indigo-100 hover:shadow-sm transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                </a>
                            </div>
                        @empty
                            <div class="p-12 text-center">
                                <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-4 text-gray-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-gray-400 font-bold">No upcoming bookings. Time to explore!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column: Chats & Explore -->
            <div class="space-y-8">
                
                <!-- Recent Chats -->
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-8">
                    <h2 class="text-xl font-black text-gray-900 mb-6 tracking-tight">Recent Chats</h2>
                    <div class="space-y-6">
                        @forelse($recentChats as $chatUser)
                            <a href="{{ route('messages.show', $chatUser->id) }}" class="flex items-center group">
                                <div class="relative">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden shadow-sm group-hover:scale-105 transition-transform">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($chatUser->name) }}&background=random" class="w-full h-full object-cover">
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h4 class="text-sm font-black text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $chatUser->name }}</h4>
                                    <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Photographer</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-gray-400 font-bold">No chats yet.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('messages.index') }}" class="mt-8 block text-center py-3 bg-gray-50 text-indigo-600 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-50 transition-colors">
                        View All Messages
                    </a>
                </div>

                <!-- Explore Card -->
                <div class="bg-indigo-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-black mb-2 leading-tight">Find more talent</h3>
                        <p class="text-indigo-200 text-sm font-medium mb-6">Discover Kerala's best photographers for your next event.</p>
                        <a href="{{ route('customer.explore') }}" class="inline-flex items-center space-x-2 bg-white text-indigo-900 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:scale-105 transition-all">
                            <span>Explore Now</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                    <!-- Decorative Icon -->
                    <div class="absolute -bottom-6 -right-6 text-white/10 group-hover:rotate-12 transition-transform duration-500">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-social-layout>
