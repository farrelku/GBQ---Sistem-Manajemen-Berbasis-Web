<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ==========================================
    // HALAMAN UTAMA LAPORAN
    // ==========================================
    public function index()
    {
        return view('admin.laporan.laporan');
    }


    // ==========================================
    // QUERY DATA LAPORAN ABSENSI
    // ==========================================
    private function queryAbsensi(Request $request)
    {
        $query = DB::table('absensi')
            ->join('siswa', 'absensi.idMahasiswa', '=', 'siswa.idMahasiswa')
            ->leftJoin('guru', 'absensi.idGuru', '=', 'guru.idGuru')
            ->leftJoin('users', 'guru.id_user', '=', 'users.id')
            ->select(
                'absensi.idAbsensi',
                'absensi.tanggal',
                'absensi.status',
                'siswa.nama as namaSiswa',
                'users.nama as namaGuru',
                'guru.mataPelajaran'
            );

        // Filter tanggal awal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('absensi.tanggal', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('absensi.tanggal', '<=', $request->tanggal_selesai);
        }

        // Filter siswa
        if ($request->filled('idMahasiswa')) {
            $query->where('absensi.idMahasiswa', $request->idMahasiswa);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('absensi.status', $request->status);
        }

        return $query->orderBy('absensi.tanggal', 'desc');
    }


    // ==========================================
    // MENAMPILKAN LAPORAN ABSENSI
    // ==========================================
    public function absensi(Request $request)
    {
        $absensi = $this->queryAbsensi($request)->paginate(15)->withQueryString();

        $siswa = DB::table('siswa')
            ->orderBy('nama')
            ->get();

        return view('admin.laporan.laporanabsensi.index', compact(
            'absensi',
            'siswa'
        ));
    }


    // ==========================================
    // EXPORT PDF ABSENSI
    // ==========================================
    public function exportAbsensi(Request $request)
{
    // Ambil data berdasarkan filter yang dipilih
    $absensi = $this->queryAbsensi($request)->get();

    // Tanggal untuk nama file
    $tanggal = now()->format('Y-m-d');

    // Generate PDF
    $pdf = Pdf::loadView(
        'admin.laporan.laporanabsensi.pdf',
        compact('absensi')
    );

    $pdf->setPaper('A4', 'landscape');

    // Download PDF dengan nama berdasarkan tanggal
    return $pdf->download("laporan-absensi-{$tanggal}.pdf");
}


 


    // ==========================================
    // QUERY DATA LAPORAN PEMBAYARAN
    // ==========================================
    private function queryPembayaran(Request $request)
{
    $query = DB::table('pembayaran')
        ->join('tagihan', 'pembayaran.idTagihan', '=', 'tagihan.idTagihan')
        ->join('siswa', 'tagihan.idMahasiswa', '=', 'siswa.idMahasiswa')
        ->select(
            'pembayaran.*',
            'tagihan.bulan',
            'tagihan.idMahasiswa',
            'siswa.nama'
        );

    // Search nama siswa
    if ($request->filled('search')) {
        $query->where('siswa.nama', 'like', '%' . $request->search . '%');
    }

    // Filter status pembayaran
if ($request->filled('status')) {
    $query->where('pembayaran.status', $request->status);
}

    return $query;
}

        



    // ==========================================
    // MENAMPILKAN LAPORAN PEMBAYARAN
    // ==========================================
    public function pembayaran(Request $request)
    {
        $pembayaran = $this->queryPembayaran($request)
            ->paginate(15)
            ->withQueryString();

        $siswa = DB::table('siswa')
            ->orderBy('nama')
            ->get();

        return view('admin.laporan.laporanpembayaran.index', compact(
            'pembayaran',
            'siswa'
        ));
    }


    // ==========================================
    // EXPORT PDF PEMBAYARAN
    // ==========================================
    
public function exportPembayaran(Request $request)
{
    // Mengambil seluruh data sesuai filter yang dipilih
    $pembayaran = $this->queryPembayaran($request)->get();

    // Generate PDF berdasarkan data hasil filter
    $pdf = Pdf::loadView(
        'admin.laporan.laporanpembayaran.pdf',
        compact('pembayaran')
    )->setPaper('A4', 'landscape');

    return $pdf->download('laporan-pembayaran.pdf');
}

}
