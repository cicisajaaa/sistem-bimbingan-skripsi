<x-guest-layout>
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-violet-600">
            Bimbingan Skripsi
        </p>
        <h2 class="mt-4 text-5xl font-bold tracking-tight text-slate-900">
            Daftar
        </h2>
        <p class="mt-3 max-w-sm text-sm leading-7 text-slate-600">
            Buat akun baru untuk mengakses sistem bimbingan skripsi.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-10 space-y-6">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                Nama
            </label>
            <x-text-input
                id="name"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                Email
            </label>
            <x-text-input
                id="email"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Masukkan email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                Role
            </label>
            <select
                id="role"
                name="role"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-violet-500 focus:ring-violet-500"
                required
            >
                <option value="">Pilih role</option>
                <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="dosen" {{ old('role') === 'dosen' ? 'selected' : '' }}>Dosen</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                Password
            </label>
            <x-text-input
                id="password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Masukkan password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                Konfirmasi Password
            </label>
            <x-text-input
                id="password_confirmation"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-500" />
        </div>

        <div class="pt-2">
            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-3 text-sm font-semibold text-white shadow-[0_12px_24px_rgba(139,92,246,0.22)] transition hover:from-violet-700 hover:to-fuchsia-600"
            >
                Daftar
            </button>
        </div>

        <div class="flex items-center justify-between border-t border-slate-200 pt-6 text-sm">
            <span class="text-slate-500">Sudah punya akun?</span>
            <a
                href="{{ route('login') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                Masuk
            </a>
        </div>
    </form>
</x-guest-layout>