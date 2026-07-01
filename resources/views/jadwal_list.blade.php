<x-app-layout>
    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">

                {{-- HEADER --}}
                <section class="relative overflow-hidden rounded-[28px] border border-white/70 bg-[linear-gradient(135deg,#ffffff_0%,#faf5ff_45%,#eef2ff_100%)] px-6 py-6 shadow-sm sm:px-7">
                    <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-violet-200/40 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 h-20 w-20 rounded-full bg-sky-200/30 blur-3xl"></div>

                    <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold text-violet-600">Daftar Jadwal</p>
                            <h2 class="mt-2 text-[2rem] font-bold tracking-tight leading-tight text-slate-900">
                                Jadwal Bimbingan
                            </h2>
                            <p class="mt-2 text-sm leading-7 text-slate-600">
                                Lihat, filter, dan kelola seluruh pengajuan jadwal bimbingan dengan tampilan yang lebih ringkas.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            @if(auth()->user()->role === 'mahasiswa')
                                <a href="{{ route('mahasiswa.jadwal.create') }}" class="btn-primary">
                                    Ajukan Jadwal
                                </a>
                            @endif

                            <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn-outline">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </section>

                {{-- FILTER --}}
                <section class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
                    <form method="GET" action="{{ route(auth()->user()->role . '.jadwal.index') }}" class="grid gap-4 lg:grid-cols-[1fr_auto] lg:items-end">
                        <div class="max-w-xs">
                            <label for="status" class="text-sm font-semibold text-slate-700">
                                Filter Status
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-violet-400 focus:ring-violet-400"
                            >
                                <option value="">-- Semua --</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="btn-primary">
                                Terapkan Filter
                            </button>

                            <a href="{{ route(auth()->user()->role . '.jadwal.index') }}" class="btn-outline">
                                Reset
                            </a>
                        </div>
                    </form>
                </section>

                {{-- TABLE / LIST --}}
                <section class="rounded-[26px] border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-violet-600">Data Jadwal</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900">Daftar Pengajuan</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Total data pada halaman ini: {{ $jadwal->count() }}
                            </p>
                        </div>
                    </div>

                    <div class="hidden lg:block overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr class="border-b border-slate-100">
                                    <th class="px-5 py-4 text-left font-semibold">No</th>
                                    <th class="px-5 py-4 text-left font-semibold">Mahasiswa</th>
                                    <th class="px-5 py-4 text-left font-semibold">Dosen</th>
                                    <th class="px-5 py-4 text-left font-semibold">Topik</th>
                                    <th class="px-5 py-4 text-left font-semibold">Tanggal</th>
                                    <th class="px-5 py-4 text-left font-semibold">Waktu</th>
                                    <th class="px-5 py-4 text-left font-semibold">Status</th>
                                    <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @forelse($jadwal as $index => $item)
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="px-5 py-4 text-slate-500">
                                            {{ $jadwal->firstItem() + $index }}
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-slate-900">
                                            {{ $item->mahasiswa->name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-700">
                                            {{ $item->dosen->name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-700">
                                            <div class="max-w-[240px] truncate">
                                                {{ $item->topik ?: '-' }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-slate-700">
                                            {{ $item->tanggal }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-700">
                                            {{ $item->waktu }}
                                        </td>

                                        <td class="px-5 py-4">
                                            @if($item->status === 'pending')
                                                <span class="badge-warning">Pending</span>
                                            @elseif($item->status === 'disetujui')
                                                <span class="badge-success">Disetujui</span>
                                            @elseif($item->status === 'ditolak')
                                                <span class="badge-danger">Ditolak</span>
                                            @else
                                                <span class="badge-neutral">{{ $item->status }}</span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex flex-wrap items-center justify-center gap-2">
                                                @if(auth()->user()->role === 'dosen' && $item->status === 'pending')
                                                    <form action="{{ route('dosen.jadwal.approve', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                                                            Approve
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('dosen.jadwal.reject', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-rose-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-600">
                                                            Reject
                                                        </button>
                                                    </form>
                                                @elseif(auth()->user()->role === 'mahasiswa')
                                                    @if($item->status === 'pending')
                                                        <form action="{{ route('mahasiswa.jadwal.destroy', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100"
                                                                onclick="return confirm('Yakin mau membatalkan jadwal ini?')"
                                                            >
                                                                Batal
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-slate-400">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-slate-400">-</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-5 py-12 text-center text-sm text-slate-500">
                                            Belum ada data jadwal.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- MOBILE / TABLET CARD LIST --}}
                    <div class="space-y-3 p-4 lg:hidden">
                        @forelse($jadwal as $index => $item)
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $jadwal->firstItem() + $index }}. {{ $item->topik ?: '-' }}
                                        </p>
                                        <div class="mt-2 space-y-1 text-sm text-slate-600">
                                            <p>Mahasiswa: {{ $item->mahasiswa->name ?? '-' }}</p>
                                            <p>Dosen: {{ $item->dosen->name ?? '-' }}</p>
                                            <p>Tanggal: {{ $item->tanggal }}</p>
                                            <p>Waktu: {{ $item->waktu }}</p>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        @if($item->status === 'pending')
                                            <span class="badge-warning">Pending</span>
                                        @elseif($item->status === 'disetujui')
                                            <span class="badge-success">Disetujui</span>
                                        @elseif($item->status === 'ditolak')
                                            <span class="badge-danger">Ditolak</span>
                                        @else
                                            <span class="badge-neutral">{{ $item->status }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    @if(auth()->user()->role === 'dosen' && $item->status === 'pending')
                                        <form action="{{ route('dosen.jadwal.approve', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('dosen.jadwal.reject', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-rose-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-600">
                                                Reject
                                            </button>
                                        </form>
                                    @elseif(auth()->user()->role === 'mahasiswa' && $item->status === 'pending')
                                        <form action="{{ route('mahasiswa.jadwal.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100"
                                                onclick="return confirm('Yakin mau membatalkan jadwal ini?')"
                                            >
                                                Batal
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-8 text-center text-sm text-slate-500">
                                Belum ada data jadwal.
                            </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $jadwal->links() }}
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>