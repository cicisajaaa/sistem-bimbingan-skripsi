<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-white shadow-sm">
                        <span class="text-sm font-bold">B</span>
                    </div>

                    <div class="leading-tight">
                        <p class="text-sm font-bold text-slate-900">Bimbingan Skripsi</p>
                        <p class="text-xs text-slate-500">Sistem pengajuan jadwal</p>
                    </div>
                </a>
            </div>

            <!-- RIGHT DESKTOP -->
            <div class="hidden sm:flex sm:items-center sm:gap-2">
                @if(auth()->user()->role === 'mahasiswa')
                    <x-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('mahasiswa.jadwal.create')" :active="request()->routeIs('mahasiswa.jadwal.create')">
                        Ajukan
                    </x-nav-link>

                    <x-nav-link :href="route('mahasiswa.jadwal.index')" :active="request()->routeIs('mahasiswa.jadwal.index')">
                        Jadwal
                    </x-nav-link>
                @endif

                @if(auth()->user()->role === 'dosen')
                    <x-nav-link :href="route('dosen.dashboard')" :active="request()->routeIs('dosen.dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('dosen.jadwal.index')" :active="request()->routeIs('dosen.jadwal.index')">
                        Jadwal
                    </x-nav-link>
                @endif

                <div class="ml-2">
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                                <div class="text-left leading-tight">
                                    <div class="font-semibold text-slate-900">{{ Auth::user()->name }}</div>
                                    <div class="mt-0.5 text-xs text-slate-500 capitalize">{{ Auth::user()->role }}</div>
                                </div>

                                <svg class="h-4 w-4 fill-current text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                >
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-500 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-slate-200 bg-white sm:hidden">
        <div class="space-y-2 px-4 py-4">
            @if(auth()->user()->role === 'mahasiswa')
                <x-responsive-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('mahasiswa.jadwal.create')" :active="request()->routeIs('mahasiswa.jadwal.create')">
                    Ajukan
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('mahasiswa.jadwal.index')" :active="request()->routeIs('mahasiswa.jadwal.index')">
                    Jadwal
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'dosen')
                <x-responsive-nav-link :href="route('dosen.dashboard')" :active="request()->routeIs('dosen.dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('dosen.jadwal.index')" :active="request()->routeIs('dosen.jadwal.index')">
                    Jadwal
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t border-slate-200 px-4 py-4">
            <div class="font-semibold text-slate-900">{{ Auth::user()->name }}</div>
            <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-2">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>