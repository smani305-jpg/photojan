<x-social-layout>
    <x-slot name="title">Edit Profile - PhotoJan</x-slot>

    <div class="max-w-3xl mx-auto px-6 py-12">
        <div class="flex items-center space-x-6 mb-12">
            <a href="{{ url()->previous() }}" class="w-12 h-12 flex items-center justify-center rounded-full bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Profile Settings</h1>
                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Manage your account identity</p>
            </div>
        </div>

        <div class="space-y-12 pb-24">
            <!-- Profile Info Section -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Password Section -->
            <div class="bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete Section -->
            <div class="bg-rose-50/50 p-10 rounded-[3rem] border border-rose-100 shadow-sm">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-social-layout>
