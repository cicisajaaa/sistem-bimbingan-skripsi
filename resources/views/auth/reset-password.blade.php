<x-guest-layout>
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-violet-600">
            Bimbingan Skripsi
        </p>
        <h2 class="mt-4 text-5xl font-bold tracking-tight text-slate-900">
            Reset password
        </h2>
        <p class="mt-3 max-w-sm text-sm leading-7 text-slate-600">
            Masukkan password baru untuk melanjutkan akses ke sistem bimbingan skripsi.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-10 space-y-6">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                Email
            </label>
            <x-text-input
                id="email"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="email"
                name="email"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                Password baru
            </label>
            <x-text-input
                id="password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Masukkan password baru"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                Konfirmasi password
            </label>
            <x-text-input
                id="password_confirmation"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password baru"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-500" />
        </div>

        <div class="pt-2">
            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-3 text-sm font-semibold text-white shadow-[0_12px_24px_rgba(139,92,246,0.22)] transition hover:from-violet-700 hover:to-fuchsia-600"
            >
                Simpan password baru
            </button>
        </div>

        <div class="flex items-center justify-between border-t border-slate-200 pt-6 text-sm">
            <span class="text-slate-500">Kembali ke halaman masuk</span>
            <a
                href="{{ route('login') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                Masuk
            </a>
        </div>
    </form>
</x-guest-layout>