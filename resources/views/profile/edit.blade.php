<x-app-layout>
    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">

                {{-- HERO --}}
                <section class="relative overflow-hidden rounded-[28px] border border-white/70 bg-[linear-gradient(135deg,#ffffff_0%,#faf5ff_45%,#eef2ff_100%)] px-6 py-6 shadow-sm sm:px-7">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-violet-200/40 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 h-20 w-20 rounded-full bg-sky-200/30 blur-3xl"></div>

                    <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold text-violet-600">Profile</p>
                            <h2 class="mt-2 text-[2rem] font-bold tracking-tight leading-tight text-slate-900">
                                Pengaturan Akun
                            </h2>
                            <p class="mt-2 text-sm leading-7 text-slate-600">
                                Kelola informasi akun, ubah password, dan atur keamanan akunmu dari satu halaman.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn-outline">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </section>

                {{-- CONTENT --}}
                <section class="grid gap-4 xl:grid-cols-[1.15fr_0.85fr]">
                    <div class="space-y-4">
                        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            @include('profile.partials.update-profile-information-form')
                        </div>

                        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>