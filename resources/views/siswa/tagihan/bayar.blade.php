<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran GBQ Extra Academy</title>

    

    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
                Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
            padding: 24px;
        }

        .payment-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08),
                0 2px 8px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            padding: 24px;
            text-align: center;
        }

        .card-header h2 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .card-header p {
            margin: 6px 0 0;
            font-size: 0.85rem;
            opacity: 0.85;
        }

        .card-body {
            padding: 24px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .info-row:last-of-type {
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: #1e293b;
            text-align: right;
        }

        .info-value.amount {
            font-size: 1.15rem;
            color: #1d4ed8;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #fef3c7;
            color: #92400e;
            text-transform: capitalize;
        }

        .pay-button {
            width: 100%;
            margin-top: 20px;
            padding: 14px 20px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.1s ease,
                box-shadow 0.2s ease;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
        }

        .pay-button:hover:not(:disabled) {
            background: #1d4ed8;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
        }

        .pay-button:active:not(:disabled) {
            transform: translateY(1px);
        }

        .pay-button:disabled {
            background: #93c5fd;
            cursor: not-allowed;
            box-shadow: none;
        }

        .card-footer {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.75rem;
            color: #94a3b8;
        }
    </style>
</head>

<body>

    <div class="payment-card">
        <div class="card-header">
            <h2>Pembayaran Tagihan</h2>
            <p>GBQ Extra Academy</p>
        </div>

        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Bulan</span>
                <span class="info-value">{{ $tagihan->bulan }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Jumlah</span>
                <span class="info-value amount">
                    Rp{{ number_format($tagihan->jumlah, 0, ',', '.') }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="status-badge">{{ $pembayaran->status }}</span>
            </div>

            <button id="pay-button" class="pay-button" type="button">
                Lanjutkan Pembayaran
            </button>

    
        </div>

        <div class="card-footer">
            Transaksi diproses secara aman melalui Midtrans
        </div>
    </div>

    <!-- Form untuk meminta Laravel mengecek status Midtrans -->
    <form
        id="cek-status-form"
        action="{{ route('siswa.pembayaran.cekStatus', $pembayaran->idPembayaran) }}"
        method="POST"
        style="display: none;"
    >
        @csrf
    </form>

    <script>
        
const payButton = document.getElementById('pay-button');
const cekStatusForm = document.getElementById('cek-status-form');
const snapToken = @json($pembayaran->snapToken);

let statusSedangDicek = false;

// Meminta Laravel mengecek status langsung ke Midtrans
function cekStatusKeServer(pesan) {
    if (statusSedangDicek) return;

    statusSedangDicek = true;
    payButton.disabled = true;
    payButton.innerText = 'Memeriksa status pembayaran...';

    if (pesan) {
        alert(pesan);
    }

    cekStatusForm.submit();
}

// Membuka popup pembayaran
payButton.addEventListener('click', function () {

    if (!snapToken) {
        alert('Snap Token tidak ditemukan. Silakan hubungi admin.');
        return;
    }

    payButton.disabled = true;
    payButton.innerText = 'Memuat pembayaran...';

    window.snap.pay(snapToken, {

        // Pembayaran berhasil
        onSuccess: function(result) {
            cekStatusKeServer(
                'Pembayaran berhasil. Memeriksa status transaksi...'
            );
        },

        // Pembayaran masih pending
        onPending: function(result) {
            cekStatusKeServer(
                'Pembayaran masih menunggu. Memeriksa status transaksi...'
            );
        },

        // Pembayaran ditolak atau mengalami kesalahan
        onError: function(result) {
            cekStatusKeServer(
                'Pembayaran mengalami kegagalan. Memeriksa status dari Midtrans...'
            );
        },

        // Popup ditutup
        onClose: function() {
            cekStatusKeServer(
                'Popup pembayaran ditutup. Memeriksa status transaksi...'
            );
        }

    });

});

document.getElementById('test-cek-status')
    .addEventListener('click', function () {

        if (confirm('Jalankan pengujian P3?')) {
            cekStatusForm.submit();
        }

    });

    </script>

</body>
</html>