<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JadwalController extends Controller
{
    private function currentRole(): ?string
    {
        return Auth::user()->role
            ? trim(strtolower(str_replace(["\r", "\n"], '', Auth::user()->role)))
            : null;
    }

    // LIST DATA
    public function index(Request $request): View
    {
        $role = $this->currentRole();

        $query = Jadwal::with(['mahasiswa', 'dosen']);

        if ($role === 'mahasiswa') {
            $query->where('mahasiswa_id', Auth::id());
        }

        if ($role === 'dosen') {
            $query->where('dosen_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jadwal = $query->latest()->paginate(10)->withQueryString();

        return view('jadwal_list', compact('jadwal'));
    }

    // FORM CREATE
    public function create(): View
    {
        if ($this->currentRole() !== 'mahasiswa') {
            abort(403);
        }

        $dosen = User::whereRaw("
            LOWER(
                REPLACE(
                    REPLACE(role, CHAR(13), ''),
                    CHAR(10), ''
                )
            ) = ?
        ", ['dosen'])->orderBy('name')->get();

        return view('jadwal', compact('dosen'));
    }

    // SIMPAN PENGAJUAN
    public function store(Request $request): RedirectResponse
    {
        if ($this->currentRole() !== 'mahasiswa') {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'waktu' => ['required'],
            'dosen_id' => ['required', 'exists:users,id'],
            'topik' => ['required', 'string', 'max:255'],
        ]);

        $bentrok = Jadwal::where('tanggal', $validated['tanggal'])
            ->where('waktu', $validated['waktu'])
            ->where('dosen_id', $validated['dosen_id'])
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok. Silakan pilih waktu lain.');
        }

        Jadwal::create([
            'mahasiswa_id' => Auth::id(),
            'dosen_id' => $validated['dosen_id'],
            'tanggal' => $validated['tanggal'],
            'waktu' => $validated['waktu'],
            'topik' => $validated['topik'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('mahasiswa.jadwal.index')
            ->with('success', 'Jadwal berhasil diajukan.');
    }

    // APPROVE
    public function approve(int $id): RedirectResponse
    {
        if ($this->currentRole() !== 'dosen') {
            abort(403);
        }

        $jadwal = Jadwal::where('id', $id)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        if ($jadwal->status !== 'pending') {
            return back()->with('error', 'Jadwal ini sudah diproses sebelumnya.');
        }

        $jadwal->update([
            'status' => 'disetujui',
        ]);

        return back()->with('success', 'Jadwal berhasil disetujui.');
    }

    // REJECT
    public function reject(int $id): RedirectResponse
    {
        if ($this->currentRole() !== 'dosen') {
            abort(403);
        }

        $jadwal = Jadwal::where('id', $id)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        if ($jadwal->status !== 'pending') {
            return back()->with('error', 'Jadwal ini sudah diproses sebelumnya.');
        }

        $jadwal->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Jadwal berhasil ditolak.');
    }

    // BATALKAN JADWAL
    public function destroy(int $id): RedirectResponse
    {
        if ($this->currentRole() !== 'mahasiswa') {
            abort(403);
        }

        $jadwal = Jadwal::where('id', $id)
            ->where('mahasiswa_id', Auth::id())
            ->firstOrFail();

        if ($jadwal->status !== 'pending') {
            return back()->with('error', 'Hanya jadwal dengan status pending yang bisa dibatalkan.');
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dibatalkan.');
    }
}