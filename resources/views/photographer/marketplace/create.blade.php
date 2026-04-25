<x-social-layout>
    <x-slot name="title">Post Ad for {{ $type === 'assistant' ? 'Assistant' : ($type === 'wedding_company' ? 'Wedding Company' : ucfirst($type)) }} - PhotoJan</x-slot>
    
    <div class="max-w-2xl mx-auto px-4 py-12">
        <div class="flex items-center space-x-6 mb-10">
            <a href="{{ route('photographer.create') }}" class="w-12 h-12 flex items-center justify-center rounded-full bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Post Ad for {{ $type === 'assistant' ? 'Assistant' : ($type === 'wedding_company' ? 'Wedding Company' : ucfirst($type)) }}</h1>
                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Marketplace / {{ in_array($type, ['assistant', 'wedding_company']) ? 'Service' : $type }}</p>
            </div>
        </div>

        <form action="{{ route('photographer.marketplace.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20" x-data="{ images: [], type: '{{ $type }}' }">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            <!-- Image Upload Section -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <label class="block text-sm font-black uppercase tracking-widest text-gray-500 mb-6" x-text="type === 'assistant' || type === 'wedding_company' ? 'Upload Profile / Work Photos' : 'Upload Photos (Up to 5)'"></label>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-4">
                    <label class="aspect-square rounded-3xl border-2 border-dashed border-gray-100 flex flex-col items-center justify-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition group overflow-hidden">
                        <svg class="w-8 h-8 text-gray-300 group-hover:text-indigo-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span class="text-[9px] font-black text-gray-400 mt-2 uppercase tracking-tighter">Add Photo</span>
                        <input type="file" name="images[]" multiple class="hidden" accept="image/*" @change="images = Array.from($event.target.files).map(file => URL.createObjectURL(file))">
                    </label>
                    <template x-for="url in images">
                        <div class="aspect-square rounded-3xl bg-gray-50 overflow-hidden border border-gray-100 shadow-inner">
                            <img :src="url" class="w-full h-full object-cover">
                        </div>
                    </template>
                </div>
            </div>

            <!-- Basic Details -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-8">
                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Ad Title</label>
                    <input type="text" name="title" required placeholder="e.g. Sony A7III with 24-70mm GM" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 placeholder:text-gray-300">
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400" x-text="type === 'assistant' || type === 'wedding_company' ? 'Service Category' : 'Category'"></label>
                    <select name="category" required class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 appearance-none">
                        <template x-if="type !== 'assistant'">
                            <optgroup label="Equipment">
                                <option value="Cameras">Cameras</option>
                                <option value="Lenses">Lenses</option>
                                <option value="Lighting">Lighting</option>
                                <option value="Accessories">Accessories</option>
                                <option value="Studio Equipment">Studio Equipment</option>
                            </optgroup>
                        </template>
                        <template x-if="type === 'assistant'">
                            <optgroup label="Assistant Services">
                                <option value="Lighting Assistant">Lighting Assistant</option>
                                <option value="Second Shooter">Second Shooter</option>
                                <option value="Editor / Retoucher">Editor / Retoucher</option>
                                <option value="Production Assistant">Production Assistant</option>
                                <option value="General Assistant">General Assistant</option>
                            </optgroup>
                        </template>
                        <template x-if="type === 'wedding_company'">
                            <optgroup label="Event Services">
                                <option value="Wedding Planner">Wedding Planner</option>
                                <option value="Event Decorator">Event Decorator</option>
                                <option value="Catering Service">Catering Service</option>
                                <option value="Makeup Artist">Makeup Artist</option>
                                <option value="DJ / Entertainment">DJ / Entertainment</option>
                                <option value="Travel / Logistics">Travel / Logistics</option>
                            </optgroup>
                        </template>
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Description</label>
                    <textarea name="description" rows="5" required :placeholder="type === 'assistant' || type === 'wedding_company' ? 'Describe your services, experience, and availability...' : 'Describe what you are ' + type + 'ing...'" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 placeholder:text-gray-300"></textarea>
                </div>
            </div>

            <!-- Pricing & Condition -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400" x-text="type === 'assistant' || type === 'wedding_company' ? 'Starting Price / Rate (₹)' : 'Price (₹)'"></label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl font-black text-gray-300 group-focus-within:text-indigo-500 transition">₹</span>
                        <input type="number" name="price" required placeholder="0.00" class="w-full pl-12 pr-6 py-6 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-3xl text-gray-900">
                    </div>
                </div>

                <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400" x-text="type === 'assistant' || type === 'wedding_company' ? 'Experience Level' : 'Condition'"></label>
                    <select name="condition" class="w-full px-6 py-6 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-black text-xl text-gray-900 appearance-none">
                        <template x-if="type !== 'assistant'">
                            <optgroup label="Condition">
                                <option value="New">New (Unused)</option>
                                <option value="Like New">Like New</option>
                                <option value="Used - Good">Used - Good</option>
                                <option value="Used - Fair">Used - Fair</option>
                            </optgroup>
                        </template>
                        <template x-if="type === 'assistant' || type === 'wedding_company'">
                            <optgroup label="Experience">
                                <option value="Beginner / Fresher">Beginner / Fresher</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Senior / Professional">Senior / Professional</option>
                                <option value="Expert">Expert</option>
                            </optgroup>
                        </template>
                    </select>
                </div>
            </div>

            <!-- Location & Contact -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm space-y-8">
                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Location</label>
                    <div class="relative">
                        <svg class="absolute left-6 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <input type="text" name="location" placeholder="e.g. Kochi, Kerala" class="w-full pl-16 pr-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Contact Number</label>
                    <div class="relative">
                        <svg class="absolute left-6 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <input type="text" name="contact_number" placeholder="+91 00000 00000" class="w-full pl-16 pr-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                    </div>
                </div>
            </div>

            <div class="pt-10">
                <button type="submit" class="w-full py-7 rounded-[2.5rem] bg-indigo-600 text-white font-black text-2xl hover:bg-indigo-700 transform transition hover:-translate-y-2 shadow-[0_20px_50px_rgba(79,70,229,0.3)] active:scale-95 flex items-center justify-center">
                    Post Ad Now
                    <svg class="w-7 h-7 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </button>
                <p class="text-center text-gray-400 font-bold uppercase text-[9px] tracking-widest mt-6">By posting, you agree to our Terms & Safety Guidelines</p>
            </div>
        </form>
    </div>
</x-social-layout>
