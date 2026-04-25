<section>
    <header class="mb-10">
        <h2 class="text-2xl font-black text-gray-900 tracking-tight">
            {{ __('Security') }}
        </h2>
        <p class="mt-2 text-sm font-bold text-gray-400 uppercase tracking-widest">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-8">
        @csrf
        @method('put')

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Current Password</label>
            <input type="password" name="current_password" id="update_password_current_password" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">New Password</label>
            <input type="password" name="password" id="update_password_password" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-6 pt-6">
            <button type="submit" class="px-12 py-5 bg-indigo-600 text-white rounded-[1.5rem] font-black text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 transform active:scale-95">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-black text-emerald-500 uppercase tracking-widest">
                    {{ __('✓ Password Updated') }}
                </p>
            @endif
        </div>
    </form>
</section>
