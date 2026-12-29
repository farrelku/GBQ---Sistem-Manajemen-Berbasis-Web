<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;

class AbsensiGuruController extends Controller
{
    // =========================
    // INDEX ABSENSI GURU
    // =========================
    public function index()
    {
        $guru = Guru::where('id_user', auth()->id())->firstOrFail();

        // Guru hanya melihat absensi yang diinput olehnya
       $absensi = Absensi::with(['siswa', 'guru.user'])
    ->where('idGuru', $guru->idGuru)
    ->orderBy('tanggal', 'desc')
    ->paginate(10);

        return view('guru.absensi.index', compact('absensi'));
    }

    // =========================
    // CREATE ABSENSI
    // =========================
    public function create()
    {
        $guru = Guru::where('id_user', auth()->id())->firstOrFail();

        $siswa = Siswa::orderBy('nama')->get();

        return view('guru.absensi.create', compact('siswa', 'guru'));
    }

    // =========================
    // STORE ABSENSI
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'idMahasiswa' => 'required|exists:siswa,idMahasiswa',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $guru = Guru::where('id_user', auth()->id())->firstOrFail();

        Absensi::create([
            'idMahasiswa' => $request->idMahasiswa,
            'idGuru' => $guru->idGuru,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('guru.absensi')
            ->with('success', 'Absensi berhasil ditambahkan.');
    }

    // =========================
    // EDIT ABSENSI
    // =========================
    public function edit($id)
{
    $guru = Guru::where('id_user', auth()->id())->firstOrFail();

    $absensi = Absensi::where('idAbsensi', $id)
        ->where('idGuru', $guru->idGuru)
        ->firstOrFail();

    $siswa = Siswa::orderBy('nama')->get();

    return view('guru.absensi.edit', compact('absensi', 'siswa'));
}

    // =========================
    // UPDATE ABSENSI
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'idMahasiswa' => 'required|exists:siswa,idMahasiswa',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $guru = Guru::where('id_user', auth()->id())->firstOrFail();

        // Pastikan guru hanya mengubah absensi miliknya
        $item = Absensi::where('idAbsensi', $id)
            ->where('idGuru', $guru->idGuru)
            ->firstOrFail();

        $item->update([
            'idMahasiswa' => $request->idMahasiswa,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('guru.absensi')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    // =========================
    // DELETE ABSENSI
    // =========================
    public function destroy($id)
    {
        $guru = Guru::where('id_user', auth()->id())->firstOrFail();

        // Pastikan guru hanya menghapus absensi miliknya
        $item = Absensi::where('idAbsensi', $id)
            ->where('idGuru', $guru->idGuru)
            ->firstOrFail();

        $item->delete();

        return redirect()
            ->route('guru.absensi')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
