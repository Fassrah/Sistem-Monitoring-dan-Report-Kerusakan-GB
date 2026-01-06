<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-bold text-red-600">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Silakan unduh data yang ingin Anda simpan sebelum menghapus akun ini.') }}
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center px-6 py-3 bg-white border-2 border-red-100 rounded-xl font-bold text-xs text-red-600 uppercase tracking-widest hover:bg-red-50 hover:border-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
    >
        {{ __('Hapus Akun Saya') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-white rounded-[2rem]">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-900 text-center mb-4">
                {{ __('Apakah Anda yakin ingin menghapus akun?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-500 text-center mb-8">
                {{ __('Setelah akun dihapus, semua data akan hilang permanen. Masukkan password Anda untuk konfirmasi bahwa Anda ingin menghapus akun ini secara permanen.') }}
            </p>

            <div class="mb-6">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-red-500 focus:ring-red-500 py-3 px-4 text-gray-800 text-center"
                    placeholder="{{ __('Masukkan Password Anda') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-center" />
            </div>

            <div class="flex justify-center gap-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 bg-gray-100 border border-transparent rounded-xl font-bold text-xs text-gray-600 uppercase tracking-widest hover:bg-gray-200 transition ease-in-out duration-150">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="px-6 py-3 bg-red-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-red-500/30">
                    {{ __('Ya, Hapus Akun') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>