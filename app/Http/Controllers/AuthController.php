<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function prosesregister(Request $request)
    {
        // VALIDASI UMUM
        $request->validate([
            'role' => 'required|in:admin,guru,siswa',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'role.required' => 'Silakan pilih role.',
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // VALIDASI KHUSUS SISWA
        if ($request->role === 'siswa') {
            $request->validate([
                'alamat' => 'required|string',
                'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            ], [
                'alamat.required' => 'Alamat wajib diisi.',
                'no_hp.required' => 'Nomor HP wajib diisi.',
                'no_hp.regex' => 'Nomor HP hanya boleh berisi angka dan harus 10–15 digit.',
            ]);
        }

        // VALIDASI KHUSUS GURU
        if ($request->role === 'guru') {
            $request->validate([
                'mata_pelajaran' => 'required|string|max:100',
                'no_telepon' => ['required', 'regex:/^[0-9]{10,15}$/'],
            ], [
                'mata_pelajaran.required' => 'Mata pelajaran wajib diisi.',
                'no_telepon.required' => 'Nomor telepon wajib diisi.',
                'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka dan harus 10–15 digit.',
            ]);
        }

        try {
            DB::beginTransaction();

            // BUAT USER
            $user = User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // SIMPAN DATA BERDASARKAN ROLE
            if ($request->role === 'siswa') {

                DB::table('siswa')->insert([
                    'id_user' => $user->id,
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'no_hp' => $request->no_hp,
                ]);

            } elseif ($request->role === 'guru') {

                DB::table('guru')->insert([
                    'id_user' => $user->id,
                    'mataPelajaran' => $request->mata_pelajaran,
                    'noTelepon' => $request->no_telepon,
                ]);

            } elseif ($request->role === 'admin') {

                DB::table('admin')->insert([
                    'id_user' => $user->id,
                ]);
            }

            DB::commit();

            // TIDAK LANGSUNG LOGIN
            return redirect()
                ->route('login')
                ->with('success', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }

    // =========================
    // PROSES LOGIN
    // =========================
   
public function proseslogin(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'required|in:admin,guru,siswa',
    ]);

    // Verifikasi email dan password
    if (!Auth::attempt([
        'email' => $credentials['email'],
        'password' => $credentials['password'],
    ])) {
        return back()
            ->withInput($request->only('email', 'role'))
            ->with('error', 'Email atau password salah.');
    }

    $user = Auth::user();

    // Periksa apakah user benar-benar terdaftar
    // pada tabel sesuai role yang dipilih.
    $role = $credentials['role'];

    $roleValid = DB::table($role)
        ->where('id_user', $user->id)
        ->exists();

    // Jika role tidak sesuai, batalkan login
    if (!$roleValid) {
        Auth::logout();

        return back()
            ->withInput($request->only('email', 'role'))
            ->with('error', 'Role yang dipilih tidak sesuai dengan akun Anda.');
    }

    // Login berhasil jika role cocok
    $request->session()->regenerate();

    $request->session()->put([
        'id_user' => $user->id,
        'role' => $role,
    ]);

    return redirect()->route('dashboard');
}


    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success',  'Registrasi berhasil! Silakan login kembali menggunakan akun yang sudah didaftarkan.');
    }
}