<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        
        <!-- Lebar form (responsive) -->
        <div class="col-md-8 col-lg-6">
            
            <div class="p-4 bg-light rounded">
                <h3 class="mb-3 text-center">Edit Guru</h3>

                <form action="{{ route('admin.guru.update', $guru->idGuru) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- 1. Input Nama (mengambil relasi ke user atau kolom nama di tabel guru) -->
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $guru->user->nama ?? '' }}">
    </div>

    <!-- 2. Input Email -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $guru->user->email ?? $guru->email }}">
    </div>

    <!-- 3. Input Mata Pelajaran -->
    <div class="mb-3">
        <label>Mata Pelajaran</label>
        <input type="text" name="matapelajaran" class="form-control" value="{{ $guru->mataPelajaran }}">
    </div>

    <!-- 4. Input No Telepon (Pastikan menggunakan $guru, bukan $mahasiswa) -->
    <div class="mb-3">
        <label>No Telepon</label>
        <input type="text" name="no_telepon" class="form-control" value="{{ $guru->no_telepon ?? $guru->noTelepon ?? $guru->telepon }}">
    </div>

    <button type="submit" class="btn btn-primary w-100">Simpan</button>
</form>
            </div>

        </div>

    </div>
</div>

</body>
</html>