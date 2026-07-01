<section class="space-y-6">
    <header>
        <p class="text-sm font-semibold text-rose-600">Zona Berisiko</p>
        <h3 class="mt-1 text-xl font-bold text-slate-900">
            Hapus Akun
        </h3>
        <p class="mt-1 text-sm leading-6 text-slate-500">
            Jika akun dihapus, seluruh data yang terkait akan ikut terhapus secara permanen.
        </p>
    </header>

    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4">
        <p class="text-sm leading-6 text-rose-700">
            Pastikan kamu benar-benar yakin sebelum menghapus akun. Tindakan ini tidak bisa dibatalkan.
        </p>
    </div>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700"
    >
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900">
                Yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Setelah akun dihapus, seluruh data akan terhapus permanen. Masukkan password untuk melanjutkan.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-white"
                    placeholder="Masukkan password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-rose-500" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="btn-outline">
                    Batal
                </button>

                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                    Hapus Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>