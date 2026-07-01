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
                            <p class="text-sm font-semibold text-violet-600">Panel Mahasiswa</p>
                            <h2 class="mt-2 text-[2.1rem] font-bold tracking-tight leading-tight text-slate-900">
                                Selamat datang, {{ auth()->user()->name }}
                            </h2>
                            <p class="mt-2 text-sm leading-7 text-slate-600">
                                Ajukan jadwal bimbingan, pantau status, dan lihat riwayat pengajuan dari satu dashboard yang lebih ringkas.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('mahasiswa.jadwal.create') }}" class="btn-primary">
                                Ajukan Jadwal
                            </a>
                            <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline">
                                Daftar Jadwal
                            </a>
                        </div>
                    </div>
                </section>

                {{-- STATS --}}
                <section class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="h-1.5 w-14 rounded-full bg-violet-500"></div>
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Pengajuan</p>
                                <p class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ $totalPengajuan }}</p>
                            </div>
                            <span class="badge-neutral">Total</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Total pengajuan bimbingan yang sudah kamu buat.
                        </p>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="h-1.5 w-14 rounded-full bg-emerald-500"></div>
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Disetujui</p>
                                <p class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ $totalDisetujui }}</p>
                            </div>
                            <span class="badge-success">OK</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Pengajuan yang sudah disetujui dosen pembimbing.
                        </p>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="h-1.5 w-14 rounded-full bg-amber-500"></div>
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Pending</p>
                                <p class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ $totalPending }}</p>
                            </div>
                            <span class="badge-warning">Menunggu</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Pengajuan yang masih menunggu konfirmasi dosen.
                        </p>
                    </div>
                </section>

                {{-- MAIN CONTENT --}}
                <section class="grid gap-4 xl:grid-cols-[1.7fr_0.9fr]">
                    {{-- LEFT --}}
                    <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-violet-600">Aktivitas Terbaru</p>
                                <h3 class="mt-1 text-xl font-bold text-slate-900">Riwayat Pengajuan</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tiga pengajuan terbaru yang perlu kamu cek.
                                </p>
                            </div>

                            <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="mt-4 space-y-3">
                            @forelse($jadwalTerbaru as $item)
                                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-4 transition hover:bg-white hover:shadow-sm">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">
                                                {{ $item->topik ?: '-' }}
                                            </p>
                                            <p class="mt-1 truncate text-sm text-slate-600">
                                                Dosen: {{ $item->dosen->name ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="shrink-0 text-right">
                                            @if($item->status === 'pending')
                                                <span class="badge-warning">Pending</span>
                                            @elseif($item->status === 'disetujui')
                                                <span class="badge-success">Disetujui</span>
                                            @elseif($item->status === 'ditolak')
                                                <span class="badge-danger">Ditolak</span>
                                            @else
                                                <span class="badge-neutral">{{ $item->status }}</span>
                                            @endif

                                            <p class="mt-2 text-xs text-slate-500">{{ $item->tanggal }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-4 text-sm text-slate-500">
                                    Belum ada aktivitas terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- RIGHT --}}
                    <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-violet-600">Aksi Cepat</p>
                        <h3 class="mt-1 text-xl font-bold text-slate-900">Navigasi Utama</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Shortcut menu yang paling sering dipakai.
                        </p>

                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('mahasiswa.jadwal.create') }}" class="btn-primary w-full">
                                Buka Form Pengajuan
                            </a>
                            <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline w-full">
                                Lihat Daftar Jadwal
                            </a>
                        </div>

                        <div class="mt-6 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4">
                            <p class="text-sm font-semibold text-slate-900">Ringkasan</p>
                            <div class="mt-3 space-y-3 text-sm text-slate-600">
                                <div class="flex items-center justify-between">
                                    <span>Total pengajuan</span>
                                    <span class="font-semibold text-slate-900">{{ $totalPengajuan }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Total disetujui</span>
                                    <span class="font-semibold text-slate-900">{{ $totalDisetujui }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Total pending</span>
                                    <span class="font-semibold text-slate-900">{{ $totalPending }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>