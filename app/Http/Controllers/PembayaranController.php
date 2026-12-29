<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    // Konfigurasi Midtrans Sandbox
    public function __construct()
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    private function namaBulanDariAngka(string $angka): ?string
    {
        return [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ][$angka] ?? null;
    }

    // ==========================================
    // MENAMPILKAN RIWAYAT PEMBAYARAN (ADMIN)
    // ==========================================

    public function index(Request $request)
    {
        abort_unless(session('role') === 'admin', 403);

        $search = $request->input('search');
        $periode = $request->input('periode');
        $status = $request->input('status');

        $pembayaran = Pembayaran::with('tagihan.siswa')
            ->when($search, function ($query, $search) {
                $query->whereHas('tagihan.siswa', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($periode, function ($query, $periode) {
                // Periode format: YYYY-MM
                [$tahun, $bulanAngka] = explode('-', $periode);
                $namaBulan = $this->namaBulanDariAngka($bulanAngka);

                $query->whereHas('tagihan', function ($q) use ($tahun, $namaBulan) {
                    $q->where('tahun', $tahun)
                        ->when($namaBulan, fn ($qq) => $qq->where('bulan', $namaBulan));
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.pembayaran', compact('pembayaran'));
    }

    // ==========================================
    // DETAIL PEMBAYARAN (ADMIN)
    // ==========================================

    public function show($id)
    {
        abort_unless(session('role') === 'admin', 403);

        $pembayaran = Pembayaran::with('tagihan.siswa')
            ->findOrFail($id);

        return view(
            'admin.pembayaran.show',
            compact('pembayaran')
        );
    }

    // ==========================================
    // MEMBUAT TRANSAKSI MIDTRANS (SISWA)
    // ==========================================

    public function bayar($id)
    {
        abort_unless(session('role') === 'siswa', 403);

        // Pastikan tagihan milik siswa yang login
        $tagihan = Tagihan::where('idTagihan', $id)
            ->whereHas('siswa', function ($query) {
                $query->where('id_user', Auth::id());
            })
            ->firstOrFail();

        abort_if($tagihan->status === 'Lunas', 403, 'Tagihan sudah lunas.');

        if ((float) $tagihan->jumlah <= 0) {
            return redirect()
                ->route('siswa.tagihan.index')
                ->with('error', 'Nominal tagihan tidak valid.');
        }

        // Ambil data siswa yang sedang login
        $user = Auth::user();

        if (empty($user->email)) {
            return redirect()
                ->route('siswa.tagihan.index')
                ->with('error', 'Email akun siswa belum tersedia.');
        }

        // Periksa transaksi Pending sebelumnya
        $pembayaran = Pembayaran::where('idTagihan', $tagihan->idTagihan)
            ->where('status', 'Pending')
            ->latest('idPembayaran')
            ->first();

        // Gunakan kembali transaksi jika Snap Token masih tersedia
        if ($pembayaran && !empty($pembayaran->snapToken)) {
            return view('siswa.tagihan.bayar', compact('tagihan', 'pembayaran'));
        }

        try {
            // Buat Order ID unik
            $orderId = 'GBQ-' . $tagihan->idTagihan . '-' . now()->format('YmdHis');

            // Parameter transaksi Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $tagihan->jumlah,
                ],

                'customer_details' => [
                    'first_name' => $user->nama,
                    'email' => $user->email,
                ],

                'callbacks' => [
                    'finish' => route('siswa.tagihan.index'),
                ],
            ];

            // Minta Snap Token ke Midtrans
            $snapToken = Snap::getSnapToken($params);

            // Simpan pembayaran ke database
            $pembayaran = Pembayaran::create([
                'idTagihan' => $tagihan->idTagihan,
                'order_id' => $orderId,
                'customer_email' => $user->email,
                'jumlah' => $tagihan->jumlah,
                'status' => 'Pending',
                'transactionId' => null,
                'snapToken' => $snapToken,
                'paymentGateway' => 'Midtrans',
            ]);

            return view('siswa.tagihan.bayar', compact('tagihan', 'pembayaran'));

        } catch (\Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans', [
                'tagihan_id' => $tagihan->idTagihan,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('siswa.tagihan.index')
                ->with('selesaikan pembayaran anda');
        }
    }

    // ==========================================
    // CEK STATUS PEMBAYARAN LANGSUNG KE MIDTRANS
    // TANPA WEBHOOK DAN TANPA NGROK
    // ==========================================

    public function cekStatus($id)
    {
        abort_unless(session('role') === 'siswa', 403);

        $pembayaran = Pembayaran::where('idPembayaran', $id)
            ->whereHas('tagihan.siswa', function ($query) {
                $query->where('id_user', Auth::id());
            })
            ->firstOrFail();

        // Jika sudah berhasil, tidak perlu mengecek ulang
        if ($pembayaran->status === 'Success') {
            return redirect()
                ->route('siswa.tagihan.index')
                ->with('success', 'Pembayaran sudah berhasil dan tagihan telah lunas.');
        }

        try {
            $orderId = $pembayaran->order_id ?: $pembayaran->transactionId;

            if (empty($orderId)) {
                throw new \Exception('Order ID transaksi tidak ditemukan.');
            }

            // Ambil status terbaru dari Midtrans
            $status = (object) Transaction::status($orderId);

            Log::info('CEK STATUS MIDTRANS', [
                'order_id' => $orderId,
                'transaction_id' => $status->transaction_id ?? null,
                'transaction_status' => $status->transaction_status ?? null,
                'fraud_status' => $status->fraud_status ?? null,
            ]);

            // Validasi nominal
            if (
                !isset($status->gross_amount) ||
                number_format((float) $status->gross_amount, 2, '.', '') !==
                number_format((float) $pembayaran->jumlah, 2, '.', '')
            ) {
                throw new \Exception('Nominal transaksi tidak sesuai.');
            }

            $transactionStatus = $status->transaction_status ?? '';
            $fraudStatus = $status->fraud_status ?? null;

            // Konversi status Midtrans
            if (
                $transactionStatus === 'settlement' ||
                ($transactionStatus === 'capture' && $fraudStatus === 'accept')
            ) {
                $paymentStatus = 'Success';

            } elseif ($transactionStatus === 'pending') {
                $paymentStatus = 'Pending';

            } elseif ($transactionStatus === 'cancel') {
                $paymentStatus = 'Cancelled';

            } elseif (
                in_array($transactionStatus, ['deny', 'expire']) ||
                $fraudStatus === 'deny'
            ) {
                $paymentStatus = 'Failed';

            } else {
                return redirect()
                    ->route('siswa.tagihan.index')
                    ->with('info', 'Status pembayaran belum dapat dipastikan: ' . $transactionStatus);
            }

            // Perbarui database secara aman
            DB::transaction(function () use (
                $pembayaran,
                $paymentStatus,
                $status
            ) {
                $payment = Pembayaran::where(
                    'idPembayaran',
                    $pembayaran->idPembayaran
                )->lockForUpdate()->firstOrFail();

                // Jangan mengubah pembayaran yang sudah berhasil
                if ($payment->status === 'Success') {
                    return;
                }

                if (!empty($status->transaction_id)) {
                    $payment->transactionId = $status->transaction_id;
                }

                $payment->status = $paymentStatus;

                $payment->paymentMethod =
                    $status->payment_type ?? $payment->paymentMethod;

                if ($paymentStatus === 'Success') {
                    $payment->paidAt = !empty($status->settlement_time)
                        ? Carbon::parse($status->settlement_time)
                        : now();
                }

                $payment->save();

                $tagihan = Tagihan::where(
                    'idTagihan',
                    $payment->idTagihan
                )->lockForUpdate()->first();

                if (!$tagihan) {
                    return;
                }

                if ($paymentStatus === 'Success') {
                    $tagihan->status = 'Lunas';

                } elseif ($paymentStatus === 'Pending') {
                    if ($tagihan->status !== 'Lunas') {
                        $tagihan->status = 'Menunggu Pembayaran';
                    }

                } elseif (in_array($paymentStatus, ['Failed', 'Cancelled'])) {
                    if ($tagihan->status !== 'Lunas') {
                        $tagihan->status = 'Belum Lunas';
                    }
                }

                $tagihan->save();
            });

            // Pesan hasil
            if ($paymentStatus === 'Success') {
                return redirect()
                    ->route('siswa.tagihan.index')
                    ->with('success', 'Pembayaran berhasil! Tagihan sudah lunas.');
            }

            if ($paymentStatus === 'Pending') {
                return redirect()
                    ->route('siswa.tagihan.index')
                    ->with('info', 'Pembayaran masih menunggu penyelesaian.');
            }

            return redirect()
                ->route('siswa.tagihan.index')
                ->with('warning', 'Pembayaran belum berhasil. Silakan coba kembali.');

        } catch (\Throwable $e) {
            Log::error('Gagal mengecek status Midtrans', [
                'pembayaran_id' => $pembayaran->idPembayaran,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('siswa.tagihan.index')
                ->with('silahkan selesaikan pembayaran anda');
        }
    }

    // ==========================================
    // DETAIL TRANSAKSI (ADMIN)
    // ==========================================

    public function detailTransaksi($id)
    {
        abort_unless(session('role') === 'admin', 403);

        $pembayaran = Pembayaran::with([
            'tagihan.siswa.user'
        ])->where('idPembayaran', $id)->firstOrFail();

        return view(
            'admin.pembayaran.detail-transaksi',
            compact('pembayaran')
        );
    }
}
