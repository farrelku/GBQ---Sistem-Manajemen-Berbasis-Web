<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\Guru;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
   public function index()
{
    $absensi = Absensi::with([
        'mahasiswa',
        'guru.user'
    ])
    ->orderBy('tanggal', 'desc')
    ->paginate(10);

    return view('admin.absensi.absensi', compact('absensi'));
}


  public function edit($id)
    {
        $absensi = Absensi::with(['mahasiswa', 'guru'])
            ->findOrFail($id);

        $mahasiswa = Mahasiswa::orderBy('nama')->get();
        $guru = Guru::with('user')->get();

        return view('admin.absensi.edit', compact(
            'absensi',
            'mahasiswa',
            'guru'
        ));
    }
    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'idMahasiswa' => 'required|exists:mahasiswa,idMahasiswa',
            'idGuru' => 'nullable|exists:guru,idGuru',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $absensi->update([
            'idMahasiswa' => $request->idMahasiswa,
            'idGuru' => $request->idGuru,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.absensi')
            ->with('success', 'Data absensi berhasil diperbarui.');
    }
   
   

        public function destroy($id)
{
    $absensi = Absensi::findOrFail($id);

    $absensi->delete();

    return redirect()
        ->route('admin.absensi')
        ->with('success', 'Data absensi berhasil dihapus.');
}
}