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
                            <p class="text-sm font-semibold text-violet-600">Ajukan Jadwal</p>
                            <h2 class="mt-2 text-[2rem] font-bold tracking-tight leading-tight text-slate-900">
                                Form Pengajuan Bimbingan
                            </h2>
                            <p class="mt-2 text-sm leading-7 text-slate-600">
                                Pilih dosen, tentukan tanggal dan waktu, lalu tulis topik bimbingan yang ingin kamu ajukan.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline">
                                Lihat Daftar Jadwal
                            </a>
                            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-outline">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </section>

                {{-- MAIN FORM --}}
                <section class="grid gap-4 xl:grid-cols-[1.45fr_0.75fr]">
                    {{-- FORM --}}
                    <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div>
                            <p class="text-sm font-semibold text-violet-600">Form Utama</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900">Isi Data Pengajuan</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Pastikan semua data sudah benar sebelum mengirim pengajuan.
                            </p>
                        </div>

                        <div class="mt-5">
                            @if(session('success'))
                                <div class="alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert-error">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert-error">
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('mahasiswa.jadwal.store') }}" method="POST" class="space-y-5">
                                @csrf

                                <div>
                                    <label for="dosen_id" class="text-sm font-semibold text-slate-700">
                                        Pilih Dosen
                                    </label>
                                    <select
                                        name="dosen_id"
                                        id="dosen_id"
                                        class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-violet-400 focus:ring-violet-400"
                                        required
                                    >
                                        <option value="">-- Pilih Dosen --</option>
                                        @forelse ($dosen as $item)
                                            <option value="{{ $item->id }}" {{ old('dosen_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @empty
                                            <option value="" disabled>Tidak ada data dosen</option>
                                        @endforelse
                                    </select>
                                </div>

                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <label for="tanggal" class="text-sm font-semibold text-slate-700">
                                            Tanggal Bimbingan
                                        </label>
                                        <input
                                            type="date"
                                            name="tanggal"
                                            id="tanggal"
                                            value="{{ old('tanggal') }}"
                                            class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-violet-400 focus:ring-violet-400"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="waktu" class="text-sm font-semibold text-slate-700">
                                            Waktu Bimbingan
                                        </label>
                                        <input
                                            type="time"
                                            name="waktu"
                                            id="waktu"
                                            value="{{ old('waktu') }}"
                                            class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-violet-400 focus:ring-violet-400"
                                            required
                                        >
                                    </div>
                                </div>

                                <div>
                                    <label for="topik" class="text-sm font-semibold text-slate-700">
                                        Topik Bimbingan
                                    </label>
                                    <input
                                        type="text"
                                        name="topik"
                                        id="topik"
                                        value="{{ old('topik') }}"
                                        class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-violet-400 focus:ring-violet-400"
                                        placeholder="Contoh: Revisi BAB 3 / konsultasi instrumen penelitian"
                                        required
                                    >
                                </div>

                                <div class="flex flex-wrap gap-3 pt-2">
                                    <button type="submit" class="btn-primary">
                                        Ajukan Jadwal
                                    </button>

                                    <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline">
                                        Lihat Daftar Jadwal
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- SIDE INFO --}}
                    <div class="space-y-4">
                        <section class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-violet-600">Petunjuk</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900">Sebelum Mengajukan</h3>

                            <div class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    Pilih dosen pembimbing yang sesuai.
                                </div>
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    Tentukan tanggal dan waktu yang realistis.
                                </div>
                                <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    Isi topik bimbingan dengan jelas dan singkat.
                                </div>
                            </div>
                        </section>

                        <section class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-violet-600">Catatan</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900">Ringkasan</h3>

                            <div class="mt-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 text-sm leading-6 text-slate-600">
                                Pengajuan yang sudah dikirim akan masuk ke daftar jadwal dan menunggu konfirmasi dari dosen pembimbing.
                            </div>

                            <div class="mt-4 grid gap-3">
                                <a href="{{ route('mahasiswa.dashboard') }}" class="btn-outline w-full">
                                    Kembali ke Dashboard
                                </a>
                            </div>
                        </section>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>