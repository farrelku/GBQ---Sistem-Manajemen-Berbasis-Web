<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Absensi</title>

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

                <h3 class="mb-4 text-center">Tambah Absensi</h3>

                <form action="{{ route('guru.absensi.store') }}"
                      method="POST">

                    @csrf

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
                            class="form-select @error('idMahasiswa') is-invalid @enderror"
                            required
                        >
                            <option value="">Cari nama atau no hp...</option>

@foreach ($siswa as $item)
    <option
        value="{{ $item->idMahasiswa }}"
        {{ old('idMahasiswa') == $item->idMahasiswa ? 'selected' : '' }}
    >
        {{ $item->nama }} - {{ $item->no_hp }}
    </option>
@endforeach
                        
                        </select>

                        @error('idMahasiswa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- ========================= -->
                    <!-- GURU PENGINPUT (READONLY) -->
                    <!-- ========================= -->
                    <div class="mb-3">

                        <label for="guruPenginput" class="form-label">
                            Guru Penginput
                        </label>

                        <input
                            type="text"
                            id="guruPenginput"
                            class="form-control"
                            value="{{ $guru->user->nama ?? '-' }}"
                            readonly
                        >

                        {{-- idGuru tetap dikirim ke backend via hidden input --}}
                        <input
                            type="hidden"
                            name="idGuru"
                            value="{{ $guru->idGuru ?? '' }}"
                        >

                        @error('idGuru')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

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
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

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
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Status --</option>

                            <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>
                                Hadir
                            </option>

                            <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>
                                Izin
                            </option>

                            <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>
                                Sakit
                            </option>

                            <option value="Alpha" {{ old('status') == 'Alpha' ? 'selected' : '' }}>
                                Alpha
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- ========================= -->
                    <!-- BUTTON -->
                    <!-- ========================= -->
                    <div class="d-flex gap-2">

                        <a
                            href="{{ route('guru.absensi') }}"
                            class="btn btn-secondary w-50"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary w-50"
                        >
                            Tambah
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
    // Search Mahasiswa berdasarkan Nama - No Telepon
    new TomSelect('#idMahasiswa', {
        placeholder: 'Cari nama atau no telepon...',
        allowEmptyOption: true,
        create: false,
        maxOptions: 100,
        searchField: ['text'],   // cari di teks opsi ("Nama - No Telepon")
        openOnFocus: true,
        hideSelected: false
    });
</script>

</body>
</html>