<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-black text-rose-600 tracking-tight">
            {{ __('Danger Zone') }}
        </h2>

        <p class="mt-2 text-sm font-bold text-gray-400 uppercase tracking-widest">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-8 py-4 bg-rose-50 text-rose-600 border border-rose-100 rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-rose-100 transition shadow-sm"
    >{{ __('Delete Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10 bg-white rounded-[3rem]">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-4">
                {{ __('Confirm Deletion') }}
            </h2>

            <p class="text-gray-500 font-medium italic leading-relaxed mb-8">
                {{ __('Are you sure? This action cannot be undone. Please enter your password to confirm.') }}
            </p>

            <div class="space-y-3">
                <label class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Password</label>
                <input type="password" name="password" id="password" placeholder="Confirm with password" class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 transition font-semibold text-lg text-gray-900">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-10 flex items-center justify-end space-x-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-8 py-4 text-[12px] font-black text-gray-400 uppercase tracking-widest hover:text-gray-900 transition">
                    {{ __('Cancel') }}
                </button>

                <button type="submit" class="px-10 py-4 bg-rose-600 text-white rounded-2xl text-[12px] font-black uppercase tracking-widest hover:bg-rose-700 transition shadow-lg shadow-rose-100">
                    {{ __('Permanently Delete') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
