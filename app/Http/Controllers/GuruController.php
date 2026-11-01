<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $guru = Guru::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('mataPelajaran', 'like', '%' . $search . '%')
                      ->orWhere('noTelepon', 'like', '%' . $search . '%')
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('nama', 'like', '%' . $search . '%')
                                    ->orWhere('email', 'like', '%' . $search . '%');
                      });
                });
            })
            ->orderBy('idGuru', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.guru', compact('guru'));
    }

    public function destroy($id)
{
    $guru = Guru::findOrFail($id);

    $guru->delete();

    return redirect()
        ->route('admin.guru')
        ->with('success', 'Data guru berhasil dihapus.');
}

public function edit($id)
{
    $guru = Guru::with('user')->findOrFail($id);

    return view('admin.guru.edit', compact('guru'));
}

public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);

        $guru->update([

            'nama' => $request->nama,
            'email' => $request->email,
            'matapelajaran' => $request->matapelajaran,
            'no_telepom' => $request->no_telepon
            
        ]);

        return redirect('/guru/admin')->with('success', 'Data berhasil diupdate');
    }
}