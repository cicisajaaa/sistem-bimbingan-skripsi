<x-guest-layout>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                Selamat datang
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Masuk ke akunmu untuk mengakses sistem bimbingan skripsi.
            </p>
        </div>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600 transition hover:bg-slate-50"
            >
                Register
            </a>
        @endif
    </div>

    <x-auth-session-status class="mb-4 mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-6">
        @csrf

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
                autofocus
                autocomplete="username"
                placeholder="Masukkan email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="text-sm font-semibold text-slate-700">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a
                        class="text-sm text-slate-500 transition hover:text-violet-600"
                        href="{{ route('password.request') }}"
                    >
                        Lupa password?
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-violet-500 focus:ring-violet-500"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-3">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-violet-600 shadow-sm focus:ring-violet-500"
                    name="remember"
                >
                <span class="text-sm text-slate-600">Remember me</span>
            </label>
        </div>

        <div class="pt-2">
            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-3 text-sm font-semibold text-white shadow-[0_12px_24px_rgba(139,92,246,0.22)] transition hover:from-violet-700 hover:to-fuchsia-600"
            >
                Login
            </button>
        </div>
    </form>
</x-guest-layout>