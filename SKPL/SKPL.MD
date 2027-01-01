# SKPL Rancang Bangun Sistem Informasi GBQ Extra Academy Berbasis Web

<p align="center"><img src="images/logo-telkom.png" alt="Logo Telkom University" width="180"></p>

**Mata Kuliah:** Implementasi Perancangan Perangkat Lunak  
**Dosen Pengampu:** Daud Muhadjir M.Kom

**Disusun oleh:**

- Farrel Athallah (103072400136)
- Salman Alfarizi (103072400047)
- Sugiwindarto (103072400107)
- Briliant Dahsyat Anugrah (103072400164)

Program Studi Informatika, Direktorat Fakultas Informatika, Kampus Universitas Telkom Surabaya, 2026

## Daftar Isi

- [BAB I PENDAHULUAN](#bab-i-pendahuluan)
  - [1.1 Tujuan](#11-tujuan)
  - [1.2 Ruang Lingkup](#12-ruang-lingkup)
  - [1.3 Definisi, Akronim, dan Singkatan](#13-definisi-akronim-dan-singkatan)
  - [1.4 Referensi](#14-referensi)
  - [1.5 Gambaran Umum Dokumen](#15-gambaran-umum-dokumen)
- [BAB II DESKRIPSI UMUM SISTEM](#bab-ii-deskripsi-umum-sistem)
  - [2.1 Perspektif Produk](#21-perspektif-produk)
  - [2.2 Fungsi Produk](#22-fungsi-produk)
  - [2.3 Karakteristik Pengguna](#23-karakteristik-pengguna)
  - [2.4 Lingkungan Operasi](#24-lingkungan-operasi)
  - [2.5 Batasan Sistem](#25-batasan-sistem)
  - [2.6 Asumsi dan Ketergantungan](#26-asumsi-dan-ketergantungan)
- [BAB III KEBUTUHAN SPESIFIK](#bab-iii-kebutuhan-spesifik)
  - [3.1 Kebutuhan Antarmuka Eksternal](#31-kebutuhan-antarmuka-eksternal)
  - [3.2 Kebutuhan Fungsional](#32-kebutuhan-fungsional)
  - [3.3 Kebutuhan Nonfungsional](#33-kebutuhan-nonfungsional)
  - [3.4 Kebutuhan Data](#34-kebutuhan-data)
  - [3.5 Aturan Bisnis](#35-aturan-bisnis)
- [BAB IV PEMODELAN DAN KEBUTUHAN SISTEM](#bab-iv-pemodelan-dan-kebutuhan-sistem)
  - [4.1 Use Case Diagram](#41-use-case-diagram)
  - [4.2 Deskripsi Use Case](#42-deskripsi-use-case)
  - [4.3 Activity Diagram](#43-activity-diagram)
  - [4.4 Sequence Diagram](#44-sequence-diagram)
  - [4.5 Diagram Alur Sistem](#45-diagram-alur-sistem)
- [BAB V SKENARIO PENGUJIAN](#bab-v-skenario-pengujian)

## BAB I PENDAHULUAN

### 1.1 Tujuan

Dokumen Spesifikasi Kebutuhan Perangkat Lunak (SKPL) ini bertujuan mendefinisikan kebutuhan Sistem Informasi Absensi dan Pembayaran Tagihan Siswa berbasis web. Dokumen ini menjelaskan fungsi, batasan, dan antarmuka sistem sebagai acuan dalam perancangan, pengembangan, dan pengujian.

Dokumen ini ditujukan bagi:

- Pengembang, sebagai pedoman implementasi sistem.

- Penguji, sebagai dasar penyusunan skenario pengujian.

- Pihak GBQ Extra Academy, untuk memastikan sistem sesuai dengan kebutuhan pengguna.

- Dosen atau penilai, sebagai bahan evaluasi proyek.

### 1.2 Ruang Lingkup

Sistem Informasi Absensi dan Pembayaran Tagihan Siswa adalah aplikasi web untuk membantu pengelolaan data siswa, absensi, tagihan bulanan, pembayaran daring, dan laporan secara terpusat. Sistem dibangun menggunakan framework Laravel, Tailwind CSS pada sisi antarmuka, basis data MySQL, dan Midtrans Snap sebagai gerbang pembayaran.

Sistem digunakan oleh tiga jenis pengguna:

| **Pengguna** | **Fungsi utama**                                                                                                |
|--------------|-----------------------------------------------------------------------------------------------------------------|
| Admin        | Mengelola data siswa, membuat dan mengubah tagihan, serta membuat, melihat, dan mengunduh laporan               |
| Guru         | Mencatat dan mengubah absensi siswa                                                                             |
| Siswa        | Melakukan registrasi, melihat absensi dan tagihan, membayar tagihan, serta mengecek status dan riwayat pembayaran |

Seluruh pengguna masuk melalui proses login dan diarahkan ke dasbor sesuai perannya.

Manfaat yang diharapkan dari sistem ini adalah pencatatan absensi yang lebih rapi, pembayaran yang dapat dilakukan secara daring, pembaruan status tagihan secara otomatis, dan penyusunan laporan yang lebih cepat.

Pengelolaan nilai, jadwal pelajaran, dan penggajian tidak termasuk dalam ruang lingkup sistem.

### 1.3 Definisi, Akronim, dan Singkatan

| **Istilah**  | **Penjelasan**                                                                            |
|--------------|-------------------------------------------------------------------------------------------|
| SKPL         | Spesifikasi Kebutuhan Perangkat Lunak                                                     |
| Admin        | Pengguna yang mengelola data siswa, tagihan, dan laporan                                  |
| Guru         | Pengguna yang mencatat absensi                                                            |
| Siswa        | Pengguna yang melihat absensi dan membayar tagihan; datanya disimpan pada tabel mahasiswa |
| Laravel      | Framework PHP untuk pengembangan aplikasi web                                             |
| Tailwind CSS | Framework CSS berbasis kelas utilitas untuk membangun antarmuka                           |
| MySQL        | Sistem manajemen basis data relasional                                                    |
| Midtrans     | Layanan gerbang pembayaran (payment gateway)                                              |
| Snap         | Antarmuka pembayaran Midtrans yang dapat ditampilkan sebagai popup                        |
| Snap Token   | Token transaksi untuk menampilkan halaman pembayaran Snap                                 |
| Webhook      | Notifikasi otomatis dari Midtrans ke aplikasi mengenai status transaksi                   |
| Order ID     | Kode unik untuk mengidentifikasi transaksi pembayaran                                     |
| Hash         | Hasil pengolahan satu arah untuk melindungi kata sandi                                    |
| UML          | Unified Modeling Language, bahasa pemodelan untuk menggambarkan rancangan sistem          |

### 1.4 Referensi

- IEEE Std 830-1998, *IEEE Recommended Practice for Software Requirements Specifications*.

- ISO/IEC/IEEE 29148:2018, *Systems and Software Engineering: Life Cycle Processes, Requirements Engineering*.

- Object Management Group, *Unified Modeling Language Specification*, versi 2.5.1.

- Dokumentasi resmi Laravel, https://laravel.com/docs

- Dokumentasi resmi Tailwind CSS, https://tailwindcss.com/docs

- Dokumentasi resmi Midtrans, <https://docs.midtrans.com>

### 1.5 Gambaran Umum Dokumen

Dokumen SKPL ini disusun dengan sistematika berikut:

- **BAB I Pendahuluan** berisi tujuan, ruang lingkup, definisi, referensi, dan gambaran umum dokumen.

- **BAB II Deskripsi Umum** berisi perspektif produk, fungsi produk, karakteristik pengguna, batasan, serta asumsi dan ketergantungan.

- **BAB III Kebutuhan Spesifik** berisi kebutuhan antarmuka eksternal, kebutuhan fungsional, dan kebutuhan nonfungsional.

- **BAB IV Pemodelan Sistem** berisi use case diagram, class diagram, sequence diagram, dan rancangan basis data.

## BAB II DESKRIPSI UMUM SISTEM

### 2.1 Perspektif Produk

Sistem Informasi Absensi dan Pembayaran Tagihan Siswa adalah aplikasi web mandiri yang menyatukan pencatatan absensi, pengelolaan tagihan, pembayaran daring, dan pelaporan. Pengguna mengaksesnya melalui peramban web. Aplikasi Laravel memproses permintaan, menyimpan data di MySQL, dan terhubung dengan Midtrans untuk pembayaran.

| **Antarmuka**            | **Peran**                                                                              |
|--------------------------|----------------------------------------------------------------------------------------|
| Antarmuka pengguna       | Halaman web responsif yang dibangun dengan Tailwind CSS                                |
| Basis data               | Menyimpan data pengguna, siswa, guru, admin, absensi, tagihan, pembayaran, dan laporan |
| Midtrans Snap            | Menyediakan Snap Token dan halaman pembayaran                                          |
| Midtrans API dan webhook | Menyampaikan status transaksi ke aplikasi                                              |

### 2.2 Fungsi Produk

| **Fungsi**         | **Uraian**                                                                                 | **Pengguna** |
|--------------------|--------------------------------------------------------------------------------------------|--------------|
| Login dan logout   | Memverifikasi email serta kata sandi, lalu membuka dasbor sesuai peran                     | Semua        |
| Registrasi siswa   | Membuat akun siswa dengan email dan no telepon yang unik                                   | Siswa        |
| Kelola data siswa  | Melihat dan mengelola data siswa                                                           | Admin        |
| Kelola absensi     | Mencatat dan mengubah status Hadir, Izin, Sakit, atau Alpha                                | Guru         |
| Lihat absensi      | Menampilkan riwayat absensi milik siswa                                                    | Siswa        |
| Kelola tagihan     | Membuat, melihat, dan mengubah tagihan bulanan                                             | Admin        |
| Pembayaran tagihan | Membayar tagihan melalui Midtrans Snap                                                     | Siswa        |
| Status pembayaran  | Mengecek status terbaru dan melihat riwayat pembayaran                                     | Siswa        |
| Laporan            | Menyusun, menampilkan, dan mengunduh laporan absensi, tagihan, atau pembayaran per periode | Admin        |
| Lupa password      | Mengatur ulang kata sandi melalui tautan yang dikirim ke email                             | Semua        |

### 2.3 Karakteristik Pengguna

| **Pengguna** | **Tugas utama**                            | **Kemampuan yang diperlukan**                                          | **Hak akses**                                |
|--------------|--------------------------------------------|------------------------------------------------------------------------|----------------------------------------------|
| Admin        | Mengelola data siswa, tagihan, dan laporan | Terbiasa mengoperasikan aplikasi web dan memahami administrasi sekolah | Data siswa, tagihan, pembayaran, dan laporan |
| Guru         | Mengelola absensi                          | Mampu menggunakan peramban dan mengisi formulir                        | Data siswa untuk absensi dan data absensi    |
| Siswa        | Memantau absensi dan membayar tagihan      | Mampu menggunakan peramban dan metode pembayaran daring                | Hanya data miliknya sendiri                  |

### 2.4 Lingkungan Operasi

| **Komponen**       | **Kebutuhan**                                                             |
|--------------------|---------------------------------------------------------------------------|
| Perangkat pengguna | Komputer, laptop, tablet, atau ponsel dengan koneksi internet             |
| Peramban           | Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari versi terbaru |
| Server web         | Apache atau Nginx dengan PHP sesuai versi Laravel yang digunakan          |
| Framework          | Laravel dan Tailwind CSS                                                  |
| Basis data         | MySQL                                                                     |
| Layanan eksternal  | Midtrans (Sandbox untuk pengujian, Production untuk penggunaan nyata)     |
| Jaringan           | URL publik dengan HTTPS agar webhook Midtrans dapat diterima              |

### 2.5 Batasan Sistem

- Sistem berbasis web dan tidak menyediakan aplikasi seluler tersendiri.

- Sistem memerlukan koneksi internet dan tidak mendukung penggunaan luring.

- Hak akses dibatasi pada peran Admin, Guru, dan Siswa.

- Email dan No Telepon harus unik, sedangkan kata sandi disimpan dalam bentuk hash.

- Pembayaran daring hanya diproses melalui Midtrans.

- Status tagihan terdiri atas Belum Lunas, Menunggu Pembayaran, dan Lunas.

- Status pembayaran terdiri atas Pending, Success, Failed, dan Cancelled.

- Notifikasi pembayaran hanya diproses setelah tanda tangan (signature) dari Midtrans terverifikasi.

### 2.6 Asumsi dan Ketergantungan

Asumsi:

- Akun Guru dan Admin sudah disiapkan oleh pengelola sistem, sedangkan registrasi mandiri hanya untuk Siswa.

- Setiap tagihan dibayar penuh dan tidak dicicil.

- Data yang dimasukkan Admin dan Guru sudah benar.

- Pengguna memiliki perangkat, koneksi internet, dan alamat email yang aktif.

Ketergantungan:

- Pembayaran bergantung pada ketersediaan layanan Midtrans dan penyedia metode pembayaran.

- Pembaruan status otomatis bergantung pada keberhasilan pengiriman webhook. Jika terlambat, siswa dapat mengecek status secara manual.

- Operasional sistem bergantung pada ketersediaan server, basis data, dan jaringan internet.

## BAB III KEBUTUHAN SPESIFIK

### 3.1 Kebutuhan Antarmuka Eksternal

#### 3.1.1 Antarmuka Pengguna

| **Halaman**     | **Isi utama**                                                | **Pengguna** |
|---------------|----------------------------------------------|-----------|
| Login           | Email, kata sandi, opsi ingat saya, dan tautan Lupa Password | Semua        |
| Registrasi      | Nama, email, alamat, nomor HP, dan kata sandi                | Siswa        |
| Dasbor          | Ringkasan dan menu sesuai peran                              | Semua        |
| Data siswa      | Daftar dan formulir data siswa                               | Admin        |
| Absensi         | Formulir pencatatan dan perubahan status                     | Guru         |
| Riwayat absensi | Daftar absensi pribadi                                       | Siswa        |
| Tagihan         | Daftar dan formulir tagihan                                  | Admin        |
| Tagihan saya    | Daftar tagihan, tombol bayar, dan riwayat pembayaran         | Siswa        |
| Laporan         | Pilihan jenis dan periode, pratinjau, dan unduh              | Admin        |

Halaman harus responsif pada desktop dan ponsel serta menampilkan pesan yang jelas saat proses berhasil atau gagal

#### 3.1.2 Antarmuka Perangkat Keras

Sistem tidak memerlukan perangkat keras khusus. Pengguna cukup memakai komputer atau ponsel yang terhubung ke internet.

#### 3.1.3 Antarmuka Perangkat Lunak

| **Perangkat lunak** | **Fungsi**                                          |
|---------------------|-----------------------------------------------------|
| MySQL               | Menyimpan dan mengambil data aplikasi               |
| Midtrans Snap       | Membuat Snap Token dan menampilkan popup pembayaran |
| Midtrans API        | Memberikan status transaksi berdasarkan Order ID    |
| Webhook Midtrans    | Mengirim notifikasi perubahan status transaksi      |

#### 3.1.4 Antarmuka Komunikasi

Komunikasi antara peramban, server, dan Midtrans menggunakan HTTPS. Pertukaran data dengan API dan webhook Midtrans menggunakan format JSON.

### 3.2 Kebutuhan Fungsional

| **Kebutuhan**                                                                                           | **Pengguna** |
|---------------------------------------------------------------------------------------------------------|--------------|
| Sistem harus memverifikasi email dan kata sandi saat login                                              | Semua        |
| Sistem harus menampilkan dasbor sesuai peran pengguna                                                   | Semua        |
| Sistem harus menyediakan logout yang mengakhiri sesi                                                    | Semua        |
| Sistem harus menyediakan registrasi dan menolak email yang sudah terdaftar                              | Siswa        |
| Sistem harus memungkinkan Admin menambah, melihat, mengubah, dan menghapus data siswa                   | Admin        |
| Sistem harus memungkinkan Guru mencatat absensi berdasarkan tanggal                                     | Guru         |
| Sistem harus memungkinkan Guru mengubah status absensi                                                  | Guru         |
| Sistem harus menampilkan riwayat absensi milik siswa                                                    | Siswa        |
| Sistem harus memungkinkan Admin membuat, melihat, dan mengubah tagihan                                  | Admin        |
| Sistem harus menampilkan tagihan milik siswa beserta statusnya                                          | Siswa        |
| Sistem harus memproses pembayaran tagihan melalui Midtrans Snap                                         | Siswa        |
| Sistem harus memperbarui status pembayaran dan tagihan berdasarkan webhook                              | Sistem       |
| Sistem harus memungkinkan siswa mengecek status transaksi terbaru                                       | Siswa        |
| Sistem harus menampilkan riwayat pembayaran milik siswa                                                 | Siswa        |
| Sistem harus menyusun, menampilkan, dan mengunduh laporan absensi, tagihan, atau pembayaran per periode | Admin        |
| Sistem harus menyediakan reset kata sandi melalui tautan email yang berlaku 60 menit                    | Semua        |

### 3.3 Kebutuhan Nonfungsional

| **Aspek**            | **Kebutuhan**                                                                    |
|----------------------|----------------------------------------------------------------------------------|
| Keamanan             | Kata sandi disimpan dalam bentuk hash                                            |
| Keamanan             | Setiap halaman dan aksi diperiksa hak aksesnya berdasarkan peran                 |
| Keamanan             | Formulir dilindungi token CSRF dan seluruh input divalidasi di server            |
| Keamanan             | Server Key Midtrans disimpan di konfigurasi server dan tidak dikirim ke peramban |
| Kinerja              | Halaman utama tampil dalam waktu paling lama 3 detik pada koneksi normal         |
| Keandalan            | Notifikasi webhook yang dikirim berulang tidak menimbulkan data ganda            |
| Ketersediaan         | Sistem dapat diakses 24 jam, kecuali saat pemeliharaan                           |
| Kemudahan penggunaan | Antarmuka memakai bahasa Indonesia dan navigasi yang konsisten                   |
| Portabilitas         | Sistem berjalan pada peramban modern di desktop dan ponsel                       |
| Pemeliharaan         | Kode mengikuti struktur MVC Laravel                                              |

### 3.4 Kebutuhan Data

| **Tabel**             | **Atribut**                                                                                                                                 | **Relasi**                         |
|-----------------------|---------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------|
| users                 | id, nama, email, password, remember_token                                                                                                   | Induk akun guru, admin, dan siswa  |
| guru                  | idGuru, id_user, mataPelajaran, noTelepon                                                                                                   | Merujuk ke users                   |
| admin                 | idAdmin, id_user                                                                                                                            | Merujuk ke users                   |
| mahasiswa             | idMahasiswa, id_user, nama, alamat, no_hp                                                                                                   | Merujuk ke users                   |
| absensi               | idAbsensi, idMahasiswa, idGuru, tanggal, status                                                                                             | Merujuk ke mahasiswa dan guru      |
| laporan               | idLaporan, idAdmin, jenis, tanggalDibuat                                                                                                    | Merujuk ke admin                   |
| tagihan               | idTagihan, idMahasiswa, bulan, tahun, jumlah, status                                                                                        | Merujuk ke mahasiswa               |
| pembayaran            | idPembayaran, idTagihan, order_id, customer_email, tanggal, jumlah, status, transactionId, snapToken, paymentGateway, paymentMethod, paidAt | Merujuk ke tagihan                 |
| password_reset_tokens | email, token, created_at                                                                                                                    | Terkait dengan users melalui email |

### 3.5 Aturan Bisnis

| **No** | **Aturan**                                                                                                    |
|--------|---------------------------------------------------------------------------------------------------------------|
| 1      | Status absensi hanya Hadir, Izin, Sakit, atau Alpha                                                           |
| 2      | Satu guru hanya mencatat satu absensi untuk siswa yang sama pada tanggal yang sama                            |
| 3      | Seorang siswa hanya memiliki satu tagihan untuk bulan dan tahun yang sama                                     |
| 4      | Tagihan baru berstatus Belum Lunas                                                                            |
| 5      | Tagihan berstatus Lunas tidak dapat dibayar kembali                                                           |
| 6      | Jumlah pembayaran diambil dari tagihan di basis data, bukan dari input siswa                                  |
| 7      | Setiap transaksi memiliki Order ID unik                                                                       |
| 8      | Saat Snap Token berhasil dibuat, tagihan berstatus Menunggu Pembayaran                                        |
| 9      | Webhook hanya diproses jika signature Midtrans valid                                                          |
| 10     | Status settlement, atau capture yang lolos pemeriksaan fraud, menjadikan pembayaran Success dan tagihan Lunas |
| 11     | Status pending mempertahankan pembayaran Pending dan tagihan Menunggu Pembayaran                              |
| 12     | Status deny atau expire menjadikan pembayaran Failed, dan cancel menjadikannya Cancelled                      |
| 13     | Jika pembayaran Failed atau Cancelled dan tagihan belum lunas, tagihan kembali Belum Lunas                    |

## BAB IV PEMODELAN DAN KEBUTUHAN SISTEM

### 4.1 Use Case Diagram

![Use case diagram](images/use-case-diagram.png)

Use Case Diagram merupakan diagram yang menggambarkan interaksi antara aktor dengan fungsi-fungsi yang tersedia dalam suatu sistem. Diagram ini digunakan untuk menunjukkan hak akses dan aktivitas yang dapat dilakukan oleh masing-masing aktor dalam Sistem Informasi Absensi dan Pembayaran Tagihan Siswa.

Pada sistem ini terdapat empat aktor utama, yaitu Admin, Guru, Siswa, dan Midtrans. Setiap aktor memiliki hak akses dan tanggung jawab yang berbeda sesuai dengan perannya.

Admin bertanggung jawab dalam mengelola data siswa, tagihan, dan laporan. Guru bertugas mengelola data absensi siswa. Siswa dapat melakukan registrasi, melihat informasi absensi, melihat tagihan, melakukan pembayaran, serta memeriksa status dan riwayat pembayaran. Sementara itu, Midtrans berperan sebagai layanan pihak ketiga yang menangani proses pembayaran dan memberikan informasi status transaksi kepada sistem.

### 4.2 Deskripsi Use Case

**Login dan Logout**

| **Bagian**      | **Uraian**                                                                                                |
|-----------------|-----------------------------------------------------------------------------------------------------------|
| Aktor           | Admin, Guru, Siswa                                                                                        |
| Prakondisi      | Pengguna memiliki akun                                                                                    |
| Alur utama      | Isi email dan kata sandi, sistem memverifikasi, lalu membuka dasbor sesuai peran. Logout mengakhiri sesi. |
| Alur alternatif | Email atau kata sandi salah, sistem menampilkan pesan kesalahan                                           |
| Pascakondisi    | Sesi aktif setelah login dan berakhir setelah logout                                                      |

**Registrasi Siswa**

| **Bagian**      | **Uraian**                                                                                      |
|-----------------|-------------------------------------------------------------------------------------------------|
| Aktor           | Siswa                                                                                           |
| Prakondisi      | Email belum terdaftar                                                                           |
| Alur utama      | Isi formulir, sistem memvalidasi, melakukan hash kata sandi, lalu menyimpan akun dan data siswa |
| Alur alternatif | Data tidak valid atau email sudah terdaftar, registrasi ditolak                                 |
| Pascakondisi    | Akun siswa tersimpan                                                                            |

**Kelola Data Siswa**

| **Bagian**      | **Uraian**                                          |
|-----------------|-----------------------------------------------------|
| Aktor           | Admin                                               |
| Prakondisi      | Admin sudah login                                   |
| Alur utama      | Buka data siswa, lalu tambah, ubah, atau hapus data |
| Alur alternatif | Data tidak valid, perubahan ditolak                 |
| Pascakondisi    | Data siswa diperbarui                               |

**Kelola Absensi**

| **Bagian**      | **Uraian**                                        |
|-----------------|---------------------------------------------------|
| Aktor           | Guru                                              |
| Prakondisi      | Guru sudah login dan data siswa tersedia          |
| Alur utama      | Pilih tanggal, isi status tiap siswa, lalu simpan |
| Alur alternatif | Guru mengubah status absensi yang sudah tersimpan |
| Pascakondisi    | Data absensi tersimpan                            |

**Lihat Absensi**

| **Bagian**      | **Uraian**                                                |
|-----------------|-----------------------------------------------------------|
| Aktor           | Siswa                                                     |
| Prakondisi      | Siswa sudah login                                         |
| Alur utama      | Buka menu absensi, sistem menampilkan riwayat milik siswa |
| Alur alternatif | Belum ada data, sistem menampilkan keterangan kosong      |
| Pascakondisi    | Tidak ada data yang berubah                               |

**Kelola Tagihan**

| **Bagian**      | **Uraian**                                                                                |
|-----------------|-------------------------------------------------------------------------------------------|
| Aktor           | Admin                                                                                     |
| Prakondisi      | Admin sudah login dan data siswa tersedia                                                 |
| Alur utama      | Pilih siswa, isi bulan, tahun, dan jumlah, lalu simpan. Tagihan dapat dilihat dan diubah. |
| Alur alternatif | Input tidak valid atau tagihan periode itu sudah ada, penyimpanan ditolak                 |
| Pascakondisi    | Tagihan tersimpan; tagihan baru berstatus Belum Lunas                                     |

**Lihat Tagihan**

| **Bagian**      | **Uraian**                                                      |
|-----------------|-----------------------------------------------------------------|
| Aktor           | Siswa                                                           |
| Prakondisi      | Siswa sudah login                                               |
| Alur utama      | Buka menu tagihan, sistem menampilkan tagihan beserta statusnya |
| Alur alternatif | Tidak ada tagihan, sistem menampilkan keterangan kosong         |
| Pascakondisi    | Tidak ada data yang berubah                                     |

**Bayar Tagihan**

| **Bagian**      | **Uraian**                                                                                                                |
|-----------------|---------------------------------------------------------------------------------------------------------------------------|
| Aktor           | Siswa, Midtrans                                                                                                           |
| Prakondisi      | Siswa sudah login dan memiliki tagihan yang belum lunas                                                                   |
| Alur utama      | Klik bayar, sistem membuat transaksi dan Snap Token, siswa membayar, Midtrans mengirim webhook, sistem memperbarui status |
| Alur alternatif | Pembayaran gagal, kedaluwarsa, atau dibatalkan, tagihan kembali Belum Lunas                                               |
| Pascakondisi    | Jika berhasil, pembayaran Success dan tagihan Lunas                                                                       |

**Cek Status dan Riwayat Pembayaran**

| **Bagian**      | **Uraian**                                                                                |
|-----------------|-------------------------------------------------------------------------------------------|
| Aktor           | Siswa, Midtrans                                                                           |
| Prakondisi      | Siswa sudah login dan memiliki transaksi                                                  |
| Alur utama      | Pilih transaksi, sistem meminta status ke Midtrans, memperbarui data, lalu menampilkannya |
| Alur alternatif | Midtrans tidak dapat dihubungi, sistem menampilkan status terakhir                        |
| Pascakondisi    | Status transaksi sesuai data terbaru yang diterima                                        |

**Kelola Laporan**

| **Bagian**      | **Uraian**                                                                             |
|-----------------|----------------------------------------------------------------------------------------|
| Aktor           | Admin                                                                                  |
| Prakondisi      | Admin sudah login                                                                      |
| Alur utama      | Pilih jenis dan periode, sistem menyusun laporan, lalu Admin melihat atau mengunduhnya |
| Alur alternatif | Tidak ada data pada periode tersebut, sistem menampilkan pemberitahuan                 |
| Pascakondisi    | Catatan laporan tersimpan                                                              |

**Lupa Password**

| **Bagian**      | **Uraian**                                                                                                                                                  |
|-----------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------|
| Aktor           | Admin, Guru, Siswa                                                                                                                                          |
| Prakondisi      | Pengguna memiliki akun dengan email aktif dan belum login                                                                                                   |
| Alur utama      | Klik Lupa Password, isi email, sistem mengirim tautan reset, buka tautan, isi kata sandi baru dan konfirmasinya, lalu sistem menyimpan hash kata sandi baru |
| Alur alternatif | Tautan tidak valid atau kedaluwarsa, pengguna meminta tautan baru. Konfirmasi tidak cocok, pengguna mengisi ulang.                                          |
| Pascakondisi    | Kata sandi diperbarui dan token reset tidak dapat dipakai lagi                                                                                              |

### 4.3 Activity Diagram

Activity diagram menggambarkan langkah dan percabangan setiap proses utama.

#### Login

![Activity diagram Login](images/activity-login.png)

#### Registrasi

![Activity diagram Registrasi](images/activity-registrasi.png)

#### Absensi

![Activity diagram Absensi](images/activity-absensi.png)

#### Kelola Tagihan

![Activity diagram Kelola Tagihan](images/activity-tagihan.png)

#### Kelola Pembayaran

![Activity diagram Kelola Pembayaran](images/activity-pembayaran.png)

#### Lupa Password

![Activity diagram Lupa Password](images/activity-lupa-password.png)

#### Kelola Laporan

![Activity diagram Kelola Laporan](images/activity-laporan.png)

### 4.4 Sequence Diagram

Sequence diagram menunjukkan urutan pesan antara aktor, aplikasi, database, dan Midtrans.

#### Login dan Autentikasi

![Sequence diagram Login dan Autentikasi](images/sequence-login.png)

#### Registrasi Siswa

![Sequence diagram Registrasi Siswa](images/sequence-registrasi.png)

#### Kelola Absensi

![Sequence diagram Kelola Absensi](images/sequence-absensi.png)

#### Pengelolaan Tagihan

![Sequence diagram Pengelolaan Tagihan](images/sequence-tagihan.png)

#### Pengecekan Status Pembayaran

![Sequence diagram Pengecekan Status Pembayaran](images/sequence-cek-status.png)

#### Pembayaran Tagihan

![Sequence diagram Pembayaran Tagihan](images/sequence-pembayaran.png)

#### Pembuatan Laporan

![Sequence diagram Pembuatan Laporan](images/sequence-laporan.png)

#### Lupa Password

![Sequence diagram Lupa Password](images/sequence-lupa-password.png)

### 4.5 Diagram Alur Sistem

![Diagram alur sistem](images/diagram-alur-sistem.png)

Alur sistem dimulai dari halaman login; pengguna yang belum punya akun melakukan registrasi dengan memilih peran Admin, Guru, atau Siswa. Pengguna yang lupa kata sandi meresetnya melalui email, lalu kembali ke halaman login. Setelah login berhasil, sistem memeriksa peran:

- Admin mengelola data siswa, tagihan, atau laporan.

- Guru mencatat atau mengubah absensi.

- Siswa melihat absensi, melihat dan membayar tagihan, atau mengecek status pembayaran.

Pengguna dapat kembali ke dasbor atau logout untuk mengakhiri alur.

## BAB V SKENARIO PENGUJIAN

Pengujian menggunakan metode black box. Kolom hasil diisi Berhasil atau Gagal setelah pengujian dilakukan.

| **No** | **Skenario dan data uji**                      | **Hasil yang diharapkan**                             |
|--------|------------------------------------------------|-------------------------------------------------------|
| 1      | Login dengan email dan kata sandi benar        | Masuk ke dasbor sesuai peran                          |
| 2      | Login dengan kata sandi salah                  | Muncul pesan kesalahan                                |
| 3      | Logout, lalu buka kembali URL dasbor           | Diarahkan ke halaman login                            |
| 4      | Registrasi untuk tiap peran dengan data valid  | Akun dan data sesuai peran tersimpan                  |
| 5      | Registrasi dengan email terdaftar              | Registrasi ditolak                                    |
| 6      | Reset kata sandi dengan tautan valid           | Dapat login dengan kata sandi baru                    |
| 7      | Buka tautan reset yang kedaluwarsa             | Reset ditolak                                         |
| 8      | Admin menambah, mengubah, dan menghapus siswa  | Daftar siswa diperbarui                               |
| 9      | Guru menyimpan lalu mengubah absensi           | Status terbaru tersimpan                              |
| 10     | Guru menyimpan absensi ganda pada tanggal sama | Data ganda ditolak                                    |
| 11     | Admin membuat tagihan ganda untuk periode sama | Tagihan ditolak                                       |
| 12     | Siswa membayar dengan simulasi berhasil        | Pembayaran Success, tagihan Lunas                     |
| 13     | Transaksi dibiarkan tertunda                   | Pembayaran Pending, tagihan Menunggu Pembayaran       |
| 14     | Transaksi kedaluwarsa atau dibatalkan          | Pembayaran Failed atau Cancelled, tagihan Belum Lunas |
| 15     | Kirim webhook dengan signature salah           | Ditolak dan data tidak berubah                        |
| 16     | Siswa mencoba membayar tagihan Lunas           | Pembayaran tidak dapat dilakukan                      |
| 17     | Siswa membuka data milik siswa lain            | Akses ditolak                                         |
| 18     | Admin membuat dan mengunduh laporan            | Isi sesuai jenis dan periode                          |
| 19     | Siswa mengecek status transaksi terbaru        | Status sesuai data Midtrans                           |
