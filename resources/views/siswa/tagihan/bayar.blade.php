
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
</head>

<body>

    <h2>Pembayaran Tagihan GBQ Extra Academy</h2>

    <p>Bulan: {{ $tagihan->bulan }}</p>

    <p>
        Jumlah:
        Rp{{ number_format($tagihan->jumlah, 0, ',', '.') }}
    </p>

    <p>Status: {{ $pembayaran->status }}</p>

    <button id="pay-button" type="button">
        Lanjutkan Pembayaran
    </button>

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

        // Membuka popup pembayaran
        payButton.addEventListener('click', function () {

            payButton.disabled = true;
            payButton.innerText = 'Memuat pembayaran...';

            window.snap.pay(snapToken, {

                // PEMBAYARAN BERHASIL
                onSuccess: function(result) {

                    alert('Pembayaran berhasil! Memeriksa status transaksi...');

                    // Kirim permintaan ke Laravel
                    // Laravel akan mengecek status langsung ke Midtrans
                    cekStatusForm.submit();

                },

                // PEMBAYARAN MASIH PENDING
                onPending: function(result) {

                    alert(
                        'Pembayaran belum selesai. Silakan selesaikan pembayaran terlebih dahulu.'
                    );

                    // Kembali ke halaman tagihan
                    window.location.href = "{{ route('siswa.tagihan.index') }}";

                },

                // PEMBAYARAN GAGAL
                onError: function(result) {

                    alert(
                        'Pembayaran gagal. Silakan coba kembali.'
                    );

                    payButton.disabled = false;
                    payButton.innerText = 'Lanjutkan Pembayaran';

                },

                // POPUP DITUTUP
                onClose: function() {

                    alert(
                        'Kamu menutup popup sebelum menyelesaikan pembayaran.'
                    );

                    payButton.disabled = false;
                    payButton.innerText = 'Lanjutkan Pembayaran';

                }

            });

        });
    </script>

</body>
</html>
