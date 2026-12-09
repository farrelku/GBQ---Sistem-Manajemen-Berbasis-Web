<?php

namespace App\Http\Controllers;
use App\Models\Tagihan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagihanController extends Controller
{
    // Menampilkan daftar tagihan
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tagihan = Tagihan::with('mahasiswa')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('bulan', 'like', '%' . $search . '%')
                      ->orWhere('status', 'like', '%' . $search . '%')
                      ->orWhereHas('mahasiswa', function ($m) use ($search) {
                          $m->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('nim', 'like', '%' . $search . '%');
                      });
                });
            })
            ->orderBy('idTagihan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tagihan.tagihan', compact('tagihan'));
    }

    // Form tambah tagihan
    public function create()
    {
        $mahasiswa = Mahasiswa::with('user')->get();

        return view('admin.tagihan.create', compact('mahasiswa'));
    }

    // Simpan tagihan
    public function store(Request $request)
{
    $request->validate([
        'idMahasiswa' => 'required|exists:mahasiswa,idMahasiswa',

        'bulan' => [
            'required',
            'string',
            'max:20',
            Rule::unique('tagihan', 'bulan')
                ->where(function ($query) use ($request) {
                    return $query->where('idMahasiswa', $request->idMahasiswa);
                }),
        ],

        'jumlah' => 'required|numeric|min:1|max:999999999',
        'status' => 'required|in:Belum Lunas,Menunggu Pembayaran,Lunas',
    ], [
        'bulan.unique' => 'Tagihan untuk mahasiswa ini pada bulan tersebut sudah ada.',
    ]);

    Tagihan::create([
        'idMahasiswa' => $request->idMahasiswa,
        'bulan' => $request->bulan,
        'jumlah' => $request->jumlah,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('admin.tagihan.index')
        ->with('success', 'Data tagihan berhasil ditambahkan.');
}

    // Menampilkan form edit tagihan
    public function edit($id)
    {
        $tagihan = Tagihan::with('mahasiswa')->findOrFail($id);

        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('admin.tagihan.edit', compact(
            'tagihan',
            'mahasiswa'
        ));
    }

    // Memperbarui data tagihan
    public function update(Request $request, $id)
{
    $request->validate([
        'idMahasiswa' => 'required|exists:mahasiswa,idMahasiswa',

        'bulan' => [
            'required',
            'string',
            'max:20',
            Rule::unique('tagihan', 'bulan')
                ->where(function ($query) use ($request) {
                    return $query->where('idMahasiswa', $request->idMahasiswa);
                })
                ->ignore($id, 'idTagihan'),
        ],

        'jumlah' => 'required|numeric|min:1|max:999999999',
        'status' => 'required|in:Belum Lunas,Menunggu Pembayaran,Lunas',
    ], [
        [
    'bulan.unique' => 'Tagihan untuk mahasiswa ini pada bulan tersebut sudah ada.',
    'jumlah.required' => 'Jumlah tagihan wajib diisi.',
    'jumlah.numeric' => 'Jumlah tagihan harus berupa angka.',
    'jumlah.min' => 'Jumlah tagihan minimal Rp1.',
    'jumlah.max' => 'Jumlah tagihan maksimal Rp999.999.999.',
]
    ]);

    $tagihan = Tagihan::findOrFail($id);

    $tagihan->update([
        'idMahasiswa' => $request->idMahasiswa,
        'bulan' => $request->bulan,
        'jumlah' => $request->jumlah,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('admin.tagihan.index')
        ->with('success', 'Data tagihan berhasil diperbarui.');
}

public function destroy($id)
{
    $tagihan = Tagihan::findOrFail($id);

    $tagihan->delete();

    return redirect()
        ->route('admin.tagihan.index')
        ->with('success', 'Data tagihan berhasil dihapus.');
}


}
