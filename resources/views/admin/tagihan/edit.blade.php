<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Tagihan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

@php
    $bulanAngkaMap = [
        'Januari' => '01', 'Februari' => '02', 'Maret' => '03',
        'April' => '04', 'Mei' => '05', 'Juni' => '06',
        'Juli' => '07', 'Agustus' => '08', 'September' => '09',
        'Oktober' => '10', 'November' => '11', 'Desember' => '12',
    ];
    $periodeLama = $tagihan->tahun && isset($bulanAngkaMap[$tagihan->bulan])
        ? $tagihan->tahun . '-' . $bulanAngkaMap[$tagihan->bulan]
        : '';
@endphp

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="p-4 bg-light rounded shadow-sm">

                <h3 class="mb-4 text-center">Edit Tagihan</h3>

                <form action="{{ route('admin.tagihan.update', $tagihan->idTagihan) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- MAHASISWA -->
                    <div class="mb-3">

                        <label for="idMahasiswa" class="form-label">
                            Nama Mahasiswa
                        </label>

                        <select
                            name="idMahasiswa"
                            id="idMahasiswa"
                            class="form-select"
                            required
                        >

                            <option value="">Cari nama mahasiswa...</option>

                            @foreach ($siswa as $item)

                                <option
                                    value="{{ $item->idMahasiswa }}"
                                    {{ old('idMahasiswa', $tagihan->idMahasiswa) == $item->idMahasiswa ? 'selected' : '' }}
                                >
                                    {{ $item->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- BULAN TAGIHAN -->
                    <div class="mb-3">

                        <label for="bulan" class="form-label">
                            Bulan Tagihan
                        </label>

                        <input
                            type="month"
                            name="bulan"
                            id="bulan"
                            class="form-control"
                            value="{{ old('bulan', $periodeLama) }}"
                            required
                        >

                        @error('bulan')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- JUMLAH TAGIHAN -->
                    <div class="mb-3">

                        <label for="jumlah" class="form-label">
                            Jumlah Tagihan (Rp)
                        </label>

                        <input
                            type="text"
                            name="jumlah"
                            id="jumlah"
                            class="form-control"
                            value="{{ old('jumlah') ? number_format((float) old('jumlah'), 0, ',', '.') : number_format((float) $tagihan->jumlah, 0, ',', '.') }}"
                            required
                        >

                        @error('jumlah')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- STATUS -->
                    <div class="mb-4">

                        <label for="status" class="form-label">
                            Status Pembayaran
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select"
                            required
                        >

                            <option value="Belum Lunas"
                                {{ old('status', $tagihan->status) == 'Belum Lunas' ? 'selected' : '' }}>
                                Belum Lunas
                            </option>

                            <option value="Menunggu Pembayaran"
                                {{ old('status', $tagihan->status) == 'Menunggu Pembayaran' ? 'selected' : '' }}>
                                Menunggu Pembayaran
                            </option>

                            <option value="Lunas"
                                {{ old('status', $tagihan->status) == 'Lunas' ? 'selected' : '' }}>
                                Lunas
                            </option>

                        </select>

                    </div>


                    <!-- BUTTON -->
                    <div class="d-flex gap-2">

                        <a
                            href="{{ route('admin.tagihan.index') }}"
                            class="btn btn-secondary w-50"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary w-50"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>


<!-- Tom Select -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    new TomSelect('#idMahasiswa', {
        placeholder: 'Cari nama siswa...',
        allowEmptyOption: true,
        create: false
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nominal = document.getElementById('jumlah');

    nominal.addEventListener('input', function () {
        let angka = this.value.replace(/\D/g, '');
        this.value = angka ? new Intl.NumberFormat('id-ID').format(angka) : '';
    });

    nominal.form.addEventListener('submit', function () {
        nominal.value = nominal.value.replace(/\D/g, '');
    });
});
</script>

</body>
</html>