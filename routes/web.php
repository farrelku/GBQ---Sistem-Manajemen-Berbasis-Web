<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\GuruController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AbsensiSiswaController;
use App\Http\Controllers\TagihanSiswaController;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SiswaController;


Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'proseslogin'])
        ->name('proseslogin');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'prosesregister'])
        ->name('prosesregister');

    Route::view('/forgot-password', 'auth.forgot-password')
        ->name('password.request');

    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email'),
        ]);
    })->name('password.reset');

});



Route::get('/dashboard', function (Request $request) {

    $role = $request->session()->get('role');

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'guru'  => redirect()->route('guru.dashboard'),
        'siswa' => redirect()->route('siswa.dashboard'),
        default => abort(403, 'Role tidak dikenali.'),
    };

})->middleware('auth')->name('dashboard');

// ========================================
// DASHBOARD ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {

    $jumlahSiswa = Siswa::count();
    $jumlahGuru = Guru::count();

    return view('admin.dashboard', compact(
        'jumlahSiswa',
        'jumlahGuru'
    ));


    })->name('admin.dashboard');


    // CRUD MAHASISWA

    Route::get('/mahasiswa/admin', [SiswaController::class, 'index'])
        ->name('admin.mahasiswa');

    Route::get('/mahasiswa/{id}/edit', [SiswaController::class, 'edit'])
        ->name('admin.mahasiswa.edit');

    Route::put('/mahasiswa/{id}/update', [SiswaController::class, 'update'])
        ->name('admin.mahasiswa.update');

    Route::delete('/mahasiswa/{id}', [SiswaController::class, 'destroy'])
        ->name('admin.mahasiswa.destroy');


    // CRUD GURU

    Route::get('/guru/admin', [GuruController::class, 'index'])
        ->name('admin.guru');

    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])
        ->name('admin.guru.destroy');

    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('admin.guru.edit');

    Route::put('/guru/{id}/update', [GuruController::class, 'update'])
        ->name('admin.guru.update');


    // CRUD ABSENSI

    Route::get('/admin/absensi', [AbsensiController::class, 'index'])
        ->name('admin.absensi');

    Route::get('/admin/absensi/{id}/edit', [AbsensiController::class, 'edit'])
        ->name('admin.absensi.edit');

    Route::put('/admin/absensi/{id}', [AbsensiController::class, 'update'])
        ->name('admin.absensi.update');

    Route::delete('/admin/absensi/{id}', [AbsensiController::class, 'destroy'])
        ->name('admin.absensi.destroy');


    // CRUD TAGIHAN

    Route::get('/tagihan/admin', [TagihanController::class, 'index'])
        ->name('admin.tagihan.index');

    Route::get('/admin/tambah-tagihan', [TagihanController::class, 'create'])
        ->name('admin.tagihan.create');

    Route::post('/admin/tagihan', [TagihanController::class, 'store'])
        ->name('admin.tagihan.store');

    Route::delete('/admin/tagihan/{id}', [TagihanController::class, 'destroy'])
        ->name('admin.tagihan.destroy');

    Route::get('/admin/tagihan/{id}/edit', [TagihanController::class, 'edit'])
        ->name('admin.tagihan.edit');

    Route::put('/admin/tagihan/{id}', [TagihanController::class, 'update'])
        ->name('admin.tagihan.update');


    // PEMBAYARAN

    Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])
        ->name('admin.pembayaran.pembayaran');

    Route::get('/admin/pembayaran/{id}/detail', [PembayaranController::class, 'detailTransaksi'])
        ->name('admin.pembayaran.detail');

    // LAPORAN ADMIN
Route::get('/admin/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/absensi', [LaporanController::class, 'absensi'])
    ->name('laporan.absensi');

Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])
    ->name('laporan.pembayaran');

// EXPORT PDF
Route::get('/laporan/absensi/pdf', [LaporanController::class, 'exportAbsensi'])
    ->name('laporan.absensi.pdf');



Route::get('/laporan/pembayaran/pdf', [LaporanController::class, 'exportPembayaran'])
    ->name('laporan.pembayaran.pdf');

});


// ========================================
// DASHBOARD GURU
// ========================================

Route::middleware(['auth', 'role:guru'])->group(function () {

    Route::get('/guru/dashboard', function () {
        return view('guru.dashboard');
    })->name('guru.dashboard');

    
    // CRUD ABSENSI GURU
// CRUD ABSENSI GURU
Route::get('/guru/absensi', [AbsensiGuruController::class, 'index'])
    ->name('guru.absensi');

Route::get('/guru/absensi/create', [AbsensiGuruController::class, 'create'])
    ->name('guru.absensi.create');

Route::post('/guru/absensi', [AbsensiGuruController::class, 'store'])
    ->name('guru.absensi.store');

Route::get('/guru/absensi/{id}/edit', [AbsensiGuruController::class, 'edit'])
    ->name('guru.absensi.edit');

Route::put('/guru/absensi/{id}', [AbsensiGuruController::class, 'update'])
    ->name('guru.absensi.update');

Route::delete('/guru/absensi/{id}', [AbsensiGuruController::class, 'destroy'])
    ->name('guru.absensi.destroy');
});

// ========================================
// DASHBOARD SISWA
// ========================================

Route::middleware(['auth', 'role:siswa'])->group(function () {

    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');

    Route::get('/siswa/absensi', [AbsensiSiswaController::class, 'index'])
        ->name('siswa.absensi.index');

    Route::get('/siswa/tagihan', [TagihanSiswaController::class, 'index'])
        ->name('siswa.tagihan.index');

    Route::post('/siswa/pembayaran/{id}/uji-unknown',
    [PembayaranController::class, 'ujiUnknown']
)->name('siswa.pembayaran.ujiUnknown');

    // Membuat transaksi dan menampilkan halaman pembayaran
    Route::post(
        '/siswa/tagihan/{id}/bayar',
        [PembayaranController::class, 'bayar']
    )->name('siswa.tagihan.bayar');

    // Memeriksa status pembayaran langsung ke Midtrans
    Route::post(
        '/siswa/pembayaran/{id}/cek-status',
        [PembayaranController::class, 'cekStatus']
    )->name('siswa.pembayaran.cekStatus');

    // Menampilkan detail transaksi pembayaran
    Route::get(
        '/siswa/pembayaran/{id}/detail-transaksi',
        [PembayaranController::class, 'detailTransaksi']
    )->name('siswa.pembayaran.detail-transaksi');

});




// ========================================
// LOGOUT
// ========================================

Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');

})->middleware('auth')->name('logout');


// ========================================
// FORGOT PASSWORD
// ========================================

Route::post('/forgot-password', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    if ($status === Password::RESET_LINK_SENT) {
        return back()->with('status', __($status));
    }

    return back()->withErrors([
        'email' => __($status),
    ]);

})->middleware('guest')->name('password.email');


// ========================================
// RESET PASSWORD
// ========================================

Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ], [
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $status = Password::reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ),
        function (User $user, string $password) {

            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();

        }
    );

    if ($status === Password::PASSWORD_RESET) {

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login.');

    }

    return back()
        ->withInput($request->only('email'))
        ->withErrors([
            'email' => __($status),
        ]);

})->middleware('guest')->name('password.update');
