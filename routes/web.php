<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// =====================
// 🌐 PUBLIC
// =====================
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});


// =====================
// 🔐 AUTH + VERIFIED
// =====================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $role = Auth::user()->role ? trim(strtolower(Auth::user()->role)) : null;

        if ($role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }

        if ($role === 'dosen') {
            return redirect()->route('dosen.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');
});


// =====================
// 🔐 AUTH ONLY
// =====================
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 👤 PROFILE
    |--------------------------------------------------------------------------
    */
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | 🎓 DASHBOARD MAHASISWA
    |--------------------------------------------------------------------------
    */
    Route::prefix('mahasiswa')->group(function () {

    Route::get('/dashboard', function () {
        $role = Auth::user()->role ? trim(strtolower(Auth::user()->role)) : null;

        if ($role !== 'mahasiswa') {
            abort(403);
        }

        $userId = Auth::id();

        $totalPengajuan = \App\Models\Jadwal::where('mahasiswa_id', $userId)->count();
        $totalDisetujui = \App\Models\Jadwal::where('mahasiswa_id', $userId)
            ->where('status', 'disetujui')
            ->count();
        $totalPending = \App\Models\Jadwal::where('mahasiswa_id', $userId)
            ->where('status', 'pending')
            ->count();

        $jadwalTerbaru = \App\Models\Jadwal::with('dosen')
            ->where('mahasiswa_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'totalPengajuan',
            'totalDisetujui',
            'totalPending',
            'jadwalTerbaru'
        ));
    })->name('mahasiswa.dashboard');

    Route::controller(JadwalController::class)->group(function () {
        Route::get('/jadwal/create', 'create')->name('mahasiswa.jadwal.create');
        Route::post('/jadwal/store', 'store')->name('mahasiswa.jadwal.store');
        Route::get('/jadwal/list', 'index')->name('mahasiswa.jadwal.index');
        Route::delete('/jadwal/{id}', 'destroy')->name('mahasiswa.jadwal.destroy');
    });
});
    /*
    |--------------------------------------------------------------------------
    | 👨‍🏫 DASHBOARD DOSEN
    |--------------------------------------------------------------------------
    */
    Route::prefix('dosen')->group(function () {

       Route::get('/dashboard', function () {
    $role = Auth::user()->role ? trim(strtolower(Auth::user()->role)) : null;

    if ($role !== 'dosen') {
        abort(403);
    }

    $userId = Auth::id();

    $totalPending = \App\Models\Jadwal::where('dosen_id', $userId)
        ->where('status', 'pending')
        ->count();

    $totalDisetujui = \App\Models\Jadwal::where('dosen_id', $userId)
        ->where('status', 'disetujui')
        ->count();

    $totalDitolak = \App\Models\Jadwal::where('dosen_id', $userId)
        ->where('status', 'ditolak')
        ->count();

    $jadwalTerbaru = \App\Models\Jadwal::with('mahasiswa')
        ->where('dosen_id', $userId)
        ->latest()
        ->take(3)
        ->get();

    return view('dosen.dashboard', compact(
        'totalPending',
        'totalDisetujui',
        'totalDitolak',
        'jadwalTerbaru'
    ));
})->name('dosen.dashboard');

        Route::controller(JadwalController::class)->group(function () {
            Route::get('/jadwal/list', 'index')->name('dosen.jadwal.index');
            Route::put('/jadwal/{id}/approve', 'approve')->name('dosen.jadwal.approve');
            Route::put('/jadwal/{id}/reject', 'reject')->name('dosen.jadwal.reject');
        });
    });
});


// =====================
// 🔑 AUTH ROUTES
// =====================
require __DIR__.'/auth.php';