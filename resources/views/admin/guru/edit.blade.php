
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="p-4 bg-light rounded shadow-sm">
                <h3 class="mb-4 text-center">Edit Guru</h3>

                <form action="{{ route('admin.guru.update', $guru->idGuru) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama Guru</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            value="{{ old('nama', $guru->user->nama ?? '') }}"
                            required
                        >
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $guru->user->email ?? '') }}"
                            required
                        >
                    </div>

                    <!-- Mata Pelajaran -->
                    <div class="mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <input
                            type="text"
                            name="mataPelajaran"
                            class="form-control"
                            value="{{ old('mataPelajaran', $guru->mataPelajaran) }}"
                            required
                        >
                    </div>

                    <!-- No Telepon -->
                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input
                            type="text"
                            name="noTelepon"
                            class="form-control"
                            value="{{ old('noTelepon', $guru->noTelepon) }}"
                        >
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.guru') }}"
                           class="btn btn-secondary w-50">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary w-50">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>
