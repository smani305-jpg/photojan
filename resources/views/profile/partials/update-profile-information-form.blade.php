<section>
    <header class="mb-10">
        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-2 text-sm font-bold text-gray-400 uppercase tracking-widest">
            {{ __("Update your account's profile information and identity.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
        @csrf
        @method('patch')

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required autofocus class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Username</label>
            <div class="relative">
                <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 font-bold">@</span>
                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" class="w-full pl-12 pr-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Bio</label>
            <textarea name="bio" id="bio" rows="4" placeholder="Tell the world about yourself..." class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Location (District)</label>
            <div class="relative">
                <select name="location" id="location" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 appearance-none">
                    <option value="">Select District</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->name }}" {{ old('location', $user->location) == $district->name ? 'selected' : '' }}>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('location')" />
        </div>

        @if($user->role === 'photographer')
            <div class="pt-10 border-t border-gray-100 space-y-8">
                <h3 class="text-xl font-black text-indigo-600 tracking-tight uppercase tracking-widest text-xs">{{ __('Business Details') }}</h3>
                
                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Business / Company Name</label>
                    <input type="text" name="business_name" id="business_name" value="{{ old('business_name', $user->business_name) }}" placeholder="e.g. Dream Weddings Studio" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                    <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Business Type</label>
                        <select name="business_type" id="business_type" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 appearance-none">
                            <option value="Individual" {{ old('business_type', $user->business_type) == 'Individual' ? 'selected' : '' }}>Individual Photographer</option>
                            <option value="Studio" {{ old('business_type', $user->business_type) == 'Studio' ? 'selected' : '' }}>Studio</option>
                            <option value="Agency" {{ old('business_type', $user->business_type) == 'Agency' ? 'selected' : '' }}>Photography Agency</option>
                        </select>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Years of Experience</label>
                        <input type="number" name="experience_years" id="experience_years" value="{{ old('experience_years', $user->experience_years) }}" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                        <x-input-error class="mt-2" :messages="$errors->get('experience_years')" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Business Phone</label>
                        <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                        <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
                    </div>

                    <div class="space-y-3">
                        <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Website URL</label>
                        <input type="url" name="website" id="website" value="{{ old('website', $user->website) }}" placeholder="https://..." class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
                        <x-input-error class="mt-2" :messages="$errors->get('website')" />
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Office / Studio Address</label>
                    <textarea name="address" id="address" rows="3" placeholder="Enter full address..." class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">{{ old('address', $user->address) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>
            </div>
        @endif

        <div class="flex items-center gap-6 pt-6">
            <button type="submit" class="px-12 py-5 bg-indigo-600 text-white rounded-[1.5rem] font-black text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 transform active:scale-95">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-black text-emerald-500 uppercase tracking-widest">
                    {{ __('✓ Saved Successfully') }}
                </p>
            @endif
        </div>
    </form>
</section>
