<x-guest-layout>
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-violet-600">
            Bimbingan Skripsi
        </p>
        <h2 class="mt-4 text-5xl font-bold tracking-tight text-slate-900">
            Lupa password
        </h2>
        <p class="mt-3 max-w-sm text-sm leading-7 text-slate-600">
            Masukkan email yang terdaftar. Kami akan mengirimkan link untuk mengatur ulang password akunmu.
        </p>
    </div>

    <x-auth-session-status class="mb-4 mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-10 space-y-6">
        @csrf

        <div>
            <label for="email" class="text-sm font-semibold text-slate-700">
                Email
            </label>
            <x-text-input
                id="email"
                class="mt-3 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-slate-800 placeholder:text-slate-400 shadow-sm transition focus:border-violet-400 focus:ring-violet-400"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                placeholder="Masukkan email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500" />
        </div>

        <div class="pt-2">
            <button
                type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-4 py-3.5 text-sm font-semibold text-white shadow-[0_14px_30px_rgba(139,92,246,0.18)] transition hover:from-violet-700 hover:to-fuchsia-600"
            >
                Kirim link reset password
            </button>
        </div>

        <div class="flex items-center justify-between border-t border-slate-200 pt-6 text-sm">
            <span class="text-slate-500">Sudah ingat password?</span>
            <a
                href="{{ route('login') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                Kembali ke login
            </a>
        </div>
    </form>
</x-guest-layout>