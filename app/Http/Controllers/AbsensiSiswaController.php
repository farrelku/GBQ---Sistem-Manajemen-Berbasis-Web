<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiSiswaController extends Controller
{
    public function index()
    {
        // Ambil riwayat absensi siswa yang sedang login
        $absensi = DB::table('absensi')
            ->join(
                'mahasiswa',
                'absensi.idMahasiswa',
                '=',
                'mahasiswa.idMahasiswa'
            )
            ->where('mahasiswa.id_user', Auth::id())
            ->select(
                'absensi.idAbsensi',
                'absensi.tanggal',
                'absensi.status'
            )
            ->orderBy('absensi.tanggal', 'desc')
            ->paginate(10);

        return view('siswa.absensi.index', compact('absensi'));
    }
}
