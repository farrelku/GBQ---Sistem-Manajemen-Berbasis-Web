<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    private function namaBulanDariAngka(string $angka): ?string
    {
        return [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',      '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',  '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ][$angka] ?? null;
    }
public function index(Request $request)
{
    $search  = $request->input('search');
    $periode = $request->input('periode'); // <-- baca periode
    $status  = $request->input('status');

    $tagihan = Tagihan::with('siswa.user')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', function ($m) use ($search) {
                    $m->where('nama', 'like', '%' . $search . '%');
                })
                ->orWhereHas('siswa.user', function ($u) use ($search) {
                    $u->where('email', 'like', '%' . $search . '%');
                });
            });
        })
        ->when($periode, function ($query, $periode) {
            [$tahun, $bulanAngka] = explode('-', $periode);
            $namaBulan = $this->namaBulanDariAngka($bulanAngka);

            $query->where('tahun', $tahun)
                  ->when($namaBulan, fn ($q) => $q->where('bulan', $namaBulan));
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->orderBy('idTagihan', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.tagihan.tagihan', compact('tagihan'));
}

    public function create()
    {
        $siswa = Siswa::with('user')->get();

        return view('admin.tagihan.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idMahasiswa' => 'required|exists:siswa,idMahasiswa',
            'bulan'       => 'required|regex:/^\d{4}-\d{2}$/',
            'jumlah'      => 'required|numeric|min:1|max:999999999',
            'status'      => 'required|in:Belum Lunas,Menunggu Pembayaran,Lunas',
        ], [
            'bulan.required' => 'Bulan tagihan wajib dipilih.',
            'bulan.regex'    => 'Format bulan tagihan tidak valid.',
        ]);

        [$tahun, $bulanAngka] = explode('-', $request->bulan);
        $namaBulan = $this->namaBulanDariAngka($bulanAngka);

        if (!$namaBulan) {
            return back()->withErrors(['bulan' => 'Bulan tidak valid.'])->withInput();
        }

        $exists = Tagihan::where('idMahasiswa', $request->idMahasiswa)
            ->where('bulan', $namaBulan)
            ->where('tahun', $tahun)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'bulan' => 'Tagihan untuk siswa ini pada bulan dan tahun tersebut sudah ada.'
            ])->withInput();
        }

        Tagihan::create([
            'idMahasiswa' => $request->idMahasiswa,
            'bulan'       => $namaBulan,
            'tahun'       => (int) $tahun,
            'jumlah'      => $request->jumlah,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('admin.tagihan.index')
            ->with('success', 'Data tagihan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tagihan = Tagihan::with('siswa')->findOrFail($id);
        $siswa   = Siswa::orderBy('nama')->get();

        return view('admin.tagihan.edit', compact('tagihan', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idMahasiswa' => 'required|exists:siswa,idMahasiswa',
            'bulan'       => 'required|regex:/^\d{4}-\d{2}$/',
            'jumlah'      => 'required|numeric|min:1|max:999999999',
            'status'      => 'required|in:Belum Lunas,Menunggu Pembayaran,Lunas',
        ], [
            'bulan.required'  => 'Bulan tagihan wajib dipilih.',
            'bulan.regex'     => 'Format bulan tagihan tidak valid.',
            'jumlah.required' => 'Jumlah tagihan wajib diisi.',
            'jumlah.numeric'  => 'Jumlah tagihan harus berupa angka.',
            'jumlah.min'      => 'Jumlah tagihan minimal Rp1.',
            'jumlah.max'      => 'Jumlah tagihan maksimal Rp999.999.999.',
        ]);

        [$tahun, $bulanAngka] = explode('-', $request->bulan);
        $namaBulan = $this->namaBulanDariAngka($bulanAngka);

        if (!$namaBulan) {
            return back()->withErrors(['bulan' => 'Bulan tidak valid.'])->withInput();
        }

        $exists = Tagihan::where('idMahasiswa', $request->idMahasiswa)
            ->where('bulan', $namaBulan)
            ->where('tahun', $tahun)
            ->where('idTagihan', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'bulan' => 'Tagihan untuk siswa ini pada bulan dan tahun tersebut sudah ada.'
            ])->withInput();
        }

        $tagihan = Tagihan::findOrFail($id);

        $tagihan->update([
            'idMahasiswa' => $request->idMahasiswa,
            'bulan'       => $namaBulan,
            'tahun'       => (int) $tahun,
            'jumlah'      => $request->jumlah,
            'status'      => $request->status,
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