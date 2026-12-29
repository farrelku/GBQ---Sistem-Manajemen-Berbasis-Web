<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // =========================
    // INDEX SELURUH ABSENSI
    // =========================
    public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $absensi = Absensi::with(['siswa.user', 'guru.user'])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', function ($s) use ($search) {
                    $s->where('nama', 'like', '%' . $search . '%');
                })
                ->orWhereHas('siswa.user', function ($u) use ($search) {
                    $u->where('email', 'like', '%' . $search . '%');
                });
            });
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->orderBy('tanggal', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.absensi.absensi', compact('absensi'));
}

    // =========================
    // EDIT ABSENSI
    // =========================
    public function edit($id)
    {
        $absensi = Absensi::with(['siswa', 'guru'])
            ->findOrFail($id);

        $siswa = siswa::orderBy('nama')->get();
        $guru = Guru::with('user')->get();

        return view('admin.absensi.edit', compact(
            'absensi',
            'siswa',
            'guru'
        ));
    }

    // =========================
    // UPDATE ABSENSI
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'idMahasiswa' => 'required|exists:mahasiswa,idMahasiswa',
            'idGuru' => 'required|exists:guru,idGuru',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $absensi = Absensi::findOrFail($id);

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

    // =========================
    // DELETE ABSENSI
    // =========================
    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);

        $absensi->delete();

        return redirect()
            ->route('admin.absensi')
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
