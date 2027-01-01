# GBQ EXTRA ACADEMY

---

## 📚 Dokumentasi Proyek

Dokumentasi perancangan dan pengujian Sistem Informasi Griya Bintang Quran dapat diakses melalui tautan berikut:

| Dokumen | Deskripsi | Link |
|---------|-----------|------|
| SKPL | Spesifikasi Kebutuhan Perangkat Lunak, berisi kebutuhan dan perancangan sistem. | [Lihat Dokumen SKPL](SKPL/) |
| DUPL | Dokumen Uji Perangkat Lunak, berisi dokumentasi skenario dan hasil pengujian sistem. | [Lihat Dokumen DUPL](dupl/) |

---

Sistem Informasi Griya Bintang Quran merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan data mahasiswa/siswa, guru, absensi, tagihan, pembayaran, dan laporan secara terintegrasi.

Sistem ini memiliki sistem autentikasi dan hak akses berdasarkan role pengguna, yaitu **Admin, Guru, dan Siswa/Mahasiswa**.

---

## 👥 Anggota Kelompok

| No | Nama | Role |
|----|------|------|
| 1 | Farrel Athallah | Group Leader / Scrum Master |
| 2 | Sugiwindarto | Development Team |
| 3 | Salman Alfarizi| Development Team |
| 4 | Briliant Dahsyat Anugrah | Development Team |

---
---

## 🚀 Instalasi dan Menjalankan Proyek

Ikuti langkah-langkah berikut untuk menginstal dan menjalankan Sistem Informasi Griya Bintang Quran di lingkungan lokal.

### 1. Persyaratan Sistem

Pastikan perangkat telah memiliki beberapa perangkat lunak berikut:

- PHP sesuai versi Laravel yang digunakan.
- Composer
- Node.js dan NPM
- MySQL
- Git
- Web Browser

### 2. Clone Repository

Buka terminal atau Git Bash, kemudian jalankan perintah berikut:

```bash
git clone https://github.com/farrelku/GBQ---Sistem-Manajemen-Berbasis-Web.git
```

Masuk ke direktori proyek:

```bash
cd GBQ---Sistem-Manajemen-Berbasis-Web
```

### 3. Install Dependency Laravel

Jalankan perintah berikut untuk menginstal seluruh dependency PHP:

```bash
composer install
```

### 4. Install Dependency Frontend

Instal dependency JavaScript menggunakan NPM:

```bash
npm install
```

### 5. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Untuk pengguna Windows CMD:

```cmd
copy .env.example .env
```

Kemudian buka file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="GBQ Extra Academy"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gbq
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `gbq` melalui phpMyAdmin atau MySQL.

Sesuaikan username dan password database dengan konfigurasi MySQL pada perangkat masing-masing.

### 6. Generate Application Key

Jalankan perintah berikut untuk membuat application key:

```bash
php artisan key:generate
```

### 7. Migrasi Database

Jalankan migrasi untuk membuat tabel-tabel database:

```bash
php artisan migrate
```

Jika proyek menyediakan database seeder, jalankan:

```bash
php artisan db:seed
```

### 8. Build Frontend Assets

Jalankan perintah berikut untuk mengompilasi aset frontend:

```bash
npm run build
```

### 9. Jalankan Storage Link

Jalankan perintah berikut agar file yang disimpan melalui Laravel Storage dapat diakses secara publik:

```bash
php artisan storage:link
```

### 10. Jalankan Aplikasi

Jalankan server Laravel menggunakan perintah:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat:

```text
http://127.0.0.1:8000
```

---

## ⚙️ Menjalankan Mode Development

Jika ingin mengembangkan atau mengubah tampilan aplikasi, jalankan frontend development server:

```bash
npm run dev
```

Kemudian jalankan Laravel pada terminal terpisah:

```bash
php artisan serve
```

Pastikan kedua proses tetap berjalan selama pengembangan.

## 📌 Catatan

- Pastikan MySQL sudah aktif sebelum menjalankan aplikasi.
- Pastikan konfigurasi database pada file `.env` sudah benar.
- Jangan mengunggah file `.env` ke repository GitHub karena berisi konfigurasi dan informasi sensitif.
- Jika terjadi perubahan pada dependency, jalankan kembali `composer install` atau `npm install` sesuai kebutuhan.
- Jika aplikasi mengalami kendala cache konfigurasi, jalankan:

```bash
php artisan optimize:clear
```

Aplikasi Sistem Informasi Griya Bintang Quran siap dijalankan setelah seluruh tahapan instalasi berhasil dilakukan.
## 📌 Deskripsi Proyek

Griya Bintang Quran adalah sistem informasi yang dirancang untuk mempermudah pengelolaan administrasi dan kegiatan akademik di Griya Bintang Quran.

Sistem ini menyediakan beberapa fitur utama seperti:

- Registrasi dan login pengguna
- Hak akses berdasarkan role
- Pengelolaan data mahasiswa/siswa
- Pengelolaan data guru
- Pengelolaan absensi
- Pengelolaan tagihan
- Pengelolaan pembayaran
- Pembuatan laporan
- Pengelolaan profil pengguna

Dengan adanya sistem ini, proses pengelolaan data dapat dilakukan secara lebih terstruktur dan terintegrasi.

---

## 🎯 Tujuan

Tujuan dari pengembangan sistem ini adalah:

1. Mempermudah pengelolaan data mahasiswa/siswa.
2. Mempermudah pengelolaan data guru.
3. Membantu proses pencatatan absensi.
4. Membantu pengelolaan tagihan dan pembayaran.
5. Menyediakan informasi yang lebih terstruktur bagi Admin, Guru, dan Siswa.
6. Mengurangi proses administrasi yang masih dilakukan secara manual.

---

## 👤 Role Pengguna

### Admin

Admin memiliki akses untuk mengelola data utama sistem, seperti:

- Dashboard
- Data Mahasiswa/Siswa
- Data Guru
- Absensi
- Tagihan
- Pembayaran
- Laporan

### Guru

Guru dapat menggunakan sistem untuk:

- Melihat dashboard
- Mengelola/melihat data mahasiswa
- Mengelola absensi
- Melihat informasi yang berkaitan dengan kegiatan pembelajaran

### Siswa/Mahasiswa

Siswa/Mahasiswa dapat:

- Melihat dashboard
- Melihat data absensi
- Melihat tagihan
- Melihat status pembayaran
- Mengelola profil

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|-----------|------------|
| Laravel | Framework backend |
| PHP | Bahasa pemrograman |
| MySQL | Database |
| Tailwind CSS | Styling dan UI |
| Bootstrap | Komponen pada beberapa halaman |
| JavaScript | Interaksi pada halaman |
| Git & GitHub | Version control |

---

