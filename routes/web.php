
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AbsensiSiswaController;
use App\Http\Controllers\TagihanSiswaController;
use App\Models\User;
use App\Models\Guru;
use App\Models\Mahasiswa;

// ========================================
// HALAMAN AWAL
// ========================================

Route::get('/', function () {
    return redirect()->route('login');
});

// ========================================
// LOGIN DAN REGISTER
// ========================================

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

// ========================================
// DASHBOARD PENGARAH BERDASARKAN ROLE
// ========================================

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

        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahGuru = Guru::count();

        return view('admin.dashboard', compact(
            'jumlahMahasiswa',
            'jumlahGuru'
        ));

    })->name('admin.dashboard');


    // CRUD MAHASISWA

    Route::get('/mahasiswa/admin', [MahasiswaController::class, 'index'])
        ->name('admin.mahasiswa');

    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
        ->name('admin.mahasiswa.edit');

    Route::put('/mahasiswa/{id}/update', [MahasiswaController::class, 'update'])
        ->name('admin.mahasiswa.update');

    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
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

});


// ========================================
// DASHBOARD GURU
// ========================================

Route::middleware(['auth', 'role:guru'])->group(function () {

    Route::get('/guru/dashboard', function () {
        return view('guru.dashboard');
    })->name('guru.dashboard');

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
