<x-social-layout>
    <x-slot name="title">Discover PhotoJan</x-slot>
    
    <div class="max-w-5xl w-full mx-auto px-6 py-12 flex flex-col items-center justify-center min-h-[80vh]">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-black text-gray-900 tracking-tight mb-2">Welcome, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
            <p class="text-gray-400 font-medium italic text-lg uppercase tracking-widest text-[10px]">Discover your world today</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
            <!-- 1. Schedule Card (Photographers Only) -->
            @if(auth()->user()->role === 'photographer')
            <a href="{{ route('photographer.schedule') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-rose-400 to-pink-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Schedule</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Manage Your Dates</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-rose-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
            @endif

            <!-- 2. Wedding Company Card -->
            <a href="{{ route('marketplace.index', ['type' => 'wedding_company']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-rose-400 to-rose-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Wedding Company</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Hire Event Specialists</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-rose-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            <!-- 3. Photographer Card -->
            <a href="{{ route('customer.explore') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Photographer</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Discover Portfolios</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-indigo-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            <!-- 4. Videographer Card -->
            <a href="{{ route('customer.explore', ['category' => 'Videography']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-indigo-600 to-blue-700 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Videographer</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Cinematic Stories</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-indigo-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            <!-- 4. Assistant Card (Photographers Only) -->
            @if(auth()->user()->role === 'photographer')
            <a href="{{ route('marketplace.index', ['type' => 'assistant']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-sky-400 to-blue-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Assistant</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Hire Assistant Photographers</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-sky-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
            @endif

            <!-- 5. Rent Card -->
            <a href="{{ route('marketplace.index', ['type' => 'rent']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-amber-400 to-orange-500 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Rent</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Lenses & Gear</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-amber-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            <!-- 6. Buy Card -->
            <a href="{{ route('marketplace.index', ['type' => 'sell']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-emerald-400 to-teal-500 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Buy</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Equipment & Gear</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-emerald-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
        </div>
    </div>
</x-social-layout>
