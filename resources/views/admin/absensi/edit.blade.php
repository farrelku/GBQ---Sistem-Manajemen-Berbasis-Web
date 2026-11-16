
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Absensi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="p-4 bg-light rounded shadow-sm">

                <h3 class="mb-4 text-center">Edit Absensi</h3>

                <form action="{{ route('admin.absensi.update', $absensi->idAbsensi) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- ========================= -->
                    <!-- NAMA MAHASISWA -->
                    <!-- ========================= -->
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

                            <option value="">Cari nama atau NIM...</option>

                            @foreach ($mahasiswa as $item)

                                <option
                                    value="{{ $item->idMahasiswa }}"
                                    {{ $absensi->idMahasiswa == $item->idMahasiswa ? 'selected' : '' }}
                                >
                                    {{ $item->nama }} - {{ $item->nim }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- ========================= -->
                    <!-- GURU -->
                    <!-- ========================= -->
                    <div class="mb-3">

                        <label for="idGuru" class="form-label">
                            Guru
                        </label>

                        <select
                            name="idGuru"
                            id="idGuru"
                            class="form-select"
                        >

                            <option value="">Cari nama guru...</option>

                            @foreach ($guru as $item)

                                <option
                                    value="{{ $item->idGuru }}"
                                    {{ $absensi->idGuru == $item->idGuru ? 'selected' : '' }}
                                >
                                    {{ $item->user->nama ?? '-' }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- ========================= -->
                    <!-- TANGGAL -->
                    <!-- ========================= -->
                    <div class="mb-3">

                        <label for="tanggal" class="form-label">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control"
                            value="{{ $absensi->tanggal?->format('Y-m-d') }}"
                            required
                        >

                    </div>


                    <!-- ========================= -->
                    <!-- STATUS -->
                    <!-- ========================= -->
                    <div class="mb-4">

                        <label for="status" class="form-label">
                            Status Kehadiran
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select"
                            required
                        >

                            <option value="">-- Pilih Status --</option>

                            <option value="Hadir"
                                {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>
                                Hadir
                            </option>

                            <option value="Izin"
                                {{ $absensi->status == 'Izin' ? 'selected' : '' }}>
                                Izin
                            </option>

                            <option value="Sakit"
                                {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>
                                Sakit
                            </option>

                            <option value="Alpha"
                                {{ $absensi->status == 'Alpha' ? 'selected' : '' }}>
                                Alpha
                            </option>

                        </select>

                    </div>


                    <!-- ========================= -->
                    <!-- BUTTON -->
                    <!-- ========================= -->
                    <div class="d-flex gap-2">

                        <a
                            href="{{ route('admin.absensi') }}"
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

    // Search Mahasiswa
    new TomSelect('#idMahasiswa', {
        placeholder: 'Cari nama atau NIM...',
        allowEmptyOption: true,
        create: false
    });


    // Search Guru
    new TomSelect('#idGuru', {
        placeholder: 'Cari nama guru...',
        allowEmptyOption: true,
        create: false
    });

</script>

</body>
</html>
```