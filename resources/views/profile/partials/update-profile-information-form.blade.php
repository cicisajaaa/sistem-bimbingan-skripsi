<section>
    <header>
        <p class="text-sm font-semibold text-violet-600">Informasi Profil</p>
        <h3 class="mt-1 text-xl font-bold text-slate-900">
            Detail Akun
        </h3>
        <p class="mt-1 text-sm leading-6 text-slate-500">
            Perbarui nama dan email akun yang kamu gunakan di sistem.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="text-sm font-semibold text-slate-700">Nama</label>
            <x-text-input id="name" name="name" type="text" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-rose-500" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
            <x-text-input id="email" name="email" type="email" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2 text-rose-500" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3">
                    <p class="text-sm text-amber-800">
                        Email kamu belum terverifikasi.
                        <button form="send-verification" class="ml-1 font-medium underline hover:no-underline">
                            Kirim ulang email verifikasi
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-emerald-600">
                            Link verifikasi baru sudah dikirim ke email kamu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-500"
                >
                    Perubahan tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>