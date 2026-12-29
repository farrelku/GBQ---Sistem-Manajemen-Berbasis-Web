<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class AbsensiSiswaController extends Controller
{
    public function index()
    {
        // Ambil absensi berdasarkan akun siswa yang login
        $absensi = Absensi::with(['guru.user'])
            ->whereHas('siswa', function ($query) {
                $query->where('id_user', Auth::id());
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('siswa.absensi.index', compact('absensi'));
    }
}
