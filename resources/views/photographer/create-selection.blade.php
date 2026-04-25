<x-social-layout>
    <x-slot name="title">What would you like to create? - PhotoJan</x-slot>
    
    <div class="max-w-5xl w-full mx-auto px-6 py-12 flex flex-col items-center justify-center min-h-[80vh]">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-3">Choose Action</h1>
            <p class="text-gray-500 font-medium italic">What are you looking to do today?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
            <!-- Sell Card -->
            <a href="{{ route('photographer.sell.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-emerald-400 to-teal-500 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Sell</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Equipment & Gear</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-emerald-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            <!-- Rent Card -->
            <a href="{{ route('photographer.rent.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-amber-400 to-orange-500 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Rent</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Lenses & Accessories</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-amber-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>

            @if(auth()->user()->role === 'photographer')
            <!-- Assistant Card -->
            <a href="{{ route('photographer.assistant.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-sky-400 to-blue-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Assistant</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Hire / Be an Assistant</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-sky-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
            @else
            <!-- Wedding Company Card -->
            <a href="{{ route('photographer.wedding_company.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-rose-400 to-rose-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Wedding Company</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">List your Event Business</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-rose-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
            @endif

            <!-- Post Card -->
            <a href="{{ route('posts.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 flex items-center space-x-6">
                <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-tight">Add Post</h3>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-1">Portfolio Update</p>
                </div>
                <div class="absolute right-8 text-gray-100 group-hover:text-indigo-100 transition-colors">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </div>
            </a>
        </div>

        <div class="mt-12">
            <a href="{{ url()->previous() }}" class="text-sm font-black text-gray-400 uppercase tracking-widest hover:text-gray-900 transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back
            </a>
        </div>
    </div>
</x-social-layout>
