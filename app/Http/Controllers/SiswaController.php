<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
    public function index(Request $request)
{
    $search = $request->input('search');

    $siswa = Siswa::with('user')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('email', 'like', '%' . $search . '%');
                  });
            });
        })
        ->orderBy('nama', 'asc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.mahasiswa.mahasiswa', [
        'siswa' => $siswa
    ]);
}

    // Menampilkan form edit
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('admin.mahasiswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp'  => 'nullable|string|max:20',
        ]);

        $siswa->update([
            'nama'   => $request->nama,
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp,
        ]);

        return redirect()
            ->route('admin.mahasiswa')
            ->with('success', 'Data siswa berhasil diupdate.');
    }

    // Menghapus data siswa
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->delete();

        return redirect()
            ->route('admin.mahasiswa')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
