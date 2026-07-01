<section>
    <header>
        <p class="text-sm font-semibold text-violet-600">Keamanan</p>
        <h3 class="mt-1 text-xl font-bold text-slate-900">
            Ubah Password
        </h3>
        <p class="mt-1 text-sm leading-6 text-slate-500">
            Gunakan password yang kuat agar akun tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="text-sm font-semibold text-slate-700">Password Saat Ini</label>
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="update_password_password" class="text-sm font-semibold text-slate-700">Password Baru</label>
            <x-text-input id="update_password_password" name="password" type="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-rose-500" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-rose-500" />
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-500"
                >
                    Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>