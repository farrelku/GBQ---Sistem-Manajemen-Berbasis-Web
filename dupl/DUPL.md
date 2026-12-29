# Dokumen Uji Perangkat Lunak (DUPL)

## Rancang Bangun Sistem Informasi Manajemen GBQ Extra Academy

| | |
| :--- | :--- |
| **Nomor Dokumen** | DUPL-IMPAL-03-01 |
| **Revisi** | - |
| **Tanggal** | 26/12/2026 |
| **Disusun untuk** | GBQ Extra Academy |
| **Dipersiapkan oleh** | IMPAL-03-01 |
| **Program Studi** | Teknik Informatika - Universitas Telkom |

## Daftar Isi

- [Pendahuluan](#pendahuluan)
  - [Tujuan Pembuatan Dokumen](#tujuan-pembuatan-dokumen)
  - [Referensi](#referensi)
  - [Overview Sistem & Fitur Utamanya](#overview-sistem--fitur-utamanya)
  - [Overview Pengujian](#overview-pengujian)
    - [Perangkat Keras Pengujian](#perangkat-keras-pengujian)
    - [Sumber Daya Manusia](#sumber-daya-manusia)
    - [Perangkat Lunak Pengujian](#perangkat-lunak-pengujian)
    - [Material Pengujian](#material-pengujian)
    - [Strategi dan Metode Pengujian](#strategi-dan-metode-pengujian)
    - [Kasus Data Pengujian](#kasus-data-pengujian)
- [Pelaksanaan Pengujian](#pelaksanaan-pengujian)
  - [Pengujian UNIT](#pengujian-unit)
    - [Pengujian White Box Method](#pengujian-white-box-method)
    - [Pengujian Class dengan JUnit/PhPUnit](#pengujian-class-dengan-junitphpunit)
  - [Pengujian INTEGRASI](#pengujian-integrasi)
    - [Pengujian DUPL-04 Pengelolaan Tagihan](#pengujian-dupl-04-pengelolaan-tagihan)
    - [Pengujian DUPL-05 Pembayaran Tagihan](#pengujian-dupl-05-pembayaran-tagihan)
    - [Pengujian DUPL-06 Status Pembayaran](#pengujian-dupl-06-status-pembayaran)
    - [Pengujian DUPL-07 Riwayat dan Detail Transaksi](#pengujian-dupl-07-riwayat-dan-detail-transaksi)
    - [Pengujian DUPL-08 Pembuatan Laporan](#pengujian-dupl-08-pembuatan-laporan)
  - [USER ACCEPTANCE TEST](#user-acceptance-test)
  - [Summary Pengujian Yang Masih Gagal](#summary-pengujian-yang-masih-gagal)
- [Lampiran](#lampiran)
  - [A. Pengukuran OOMetric](#a-pengukuran-oometric)
    - [1. Hasil Pengukuran OO Metrics](#1-hasil-pengukuran-oo-metrics)
    - [2. Interpretasi Hasil](#2-interpretasi-hasil)
  - [B. Potongan Kode Method cekStatus()](#b-potongan-kode-method-cekstatus)
  - [C. Flowchart Method cekStatus()](#c-flowchart-method-cekstatus)
  - [D. Flowgraph Method cekStatus()](#d-flowgraph-method-cekstatus)

---

# Pendahuluan

## Tujuan Pembuatan Dokumen

Dokumen ini disusun sebagai pedoman dalam proses pengujian perangkat lunak pada Sistem Informasi Manajemen GBQ Extra Academy. Dokumen ini bertujuan untuk menjelaskan perencanaan, pelaksanaan, serta hasil pengujian terhadap sistem yang telah dibangun guna memastikan bahwa seluruh fitur dan fungsi sistem dapat berjalan sesuai dengan kebutuhan dan spesifikasi yang telah ditentukan.

Sistem Informasi Manajemen GBQ Extra Academy merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel dengan menerapkan arsitektur Model-View-Controller (MVC). Sistem ini dirancang untuk membantu pengelolaan kegiatan administrasi dan akademik, khususnya dalam pengelolaan data siswa, guru, absensi, tagihan, pembayaran, serta penyajian laporan.

Dokumen ini ditujukan bagi pihak pengembang dan penguji perangkat lunak sebagai acuan dalam melakukan pengujian terhadap setiap fungsi sistem berdasarkan hak akses pengguna, yaitu Admin, Guru, dan Siswa. Melalui dokumen ini, diharapkan proses pengujian dapat dilakukan secara terstruktur sehingga dapat mengidentifikasi kesalahan (error), memastikan kesesuaian fungsi sistem, serta mengevaluasi kualitas dan keandalan Sistem Informasi Manajemen GBQ Extra Academy sebelum digunakan oleh pengguna.

## Referensi

Dokumen ini merujuk pada:

1. Spesifikasi Kebutuhan Perangkat Lunak (SKPL) Sistem Informasi Manajemen GBQ Extra Academy, IMPAL-03-01.
2. Dokumen Perancangan Perangkat Lunak (DPPL) Sistem Informasi Manajemen GBQ Extra Academy, IMPAL-03-01.

## Overview Sistem & Fitur Utamanya

Sistem Informasi Manajemen GBQ Extra Academy merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan administrasi dan kegiatan akademik di GBQ Extra Academy. Sistem ini dibangun menggunakan framework Laravel dengan menerapkan arsitektur Model View Controller (MVC), yang memisahkan pengelolaan data, proses bisnis, dan tampilan antarmuka agar sistem lebih terstruktur dan mudah dikembangkan.

Sistem ini memiliki tiga jenis hak akses pengguna (*role*), yaitu Admin, Guru, dan Siswa. Setiap pengguna memiliki hak akses dan fungsi yang berbeda sesuai dengan tanggung jawabnya masing-masing.

Adapun fitur utama yang terdapat pada Sistem Informasi Manajemen GBQ Extra Academy adalah sebagai berikut:

1.  **Manajemen Data (CRUD)**  
    Fitur untuk mengelola data yang terdapat dalam sistem, meliputi proses menambah (*Create*), melihat (*Read*), mengubah (*Update*), dan menghapus (*Delete*) data siswa, guru, absensi, serta tagihan sesuai dengan hak akses masing-masing pengguna.

2.  **Manajemen Absensi**  
    Fitur yang digunakan untuk mengelola dan mencatat kehadiran siswa. Guru dapat melakukan pencatatan absensi siswa, sedangkan Admin dapat melihat dan mengelola data absensi yang telah tersimpan dalam sistem.

3.  **Manajemen Tagihan**  
    Fitur untuk mengelola tagihan pembayaran siswa, termasuk informasi jumlah tagihan, periode pembayaran, dan status pembayaran. Admin dapat mengelola tagihan, sedangkan Siswa dapat melihat tagihan yang harus dibayarkan.

4.  **Payment Gateway**  
    Fitur pembayaran online yang terintegrasi dengan layanan Midtrans sebagai *payment gateway*. Fitur ini memungkinkan Siswa melakukan pembayaran tagihan secara online melalui metode pembayaran yang tersedia. Sistem juga menyediakan proses pengecekan status transaksi untuk memperbarui status pembayaran secara otomatis berdasarkan hasil transaksi.

5.  **Generate Laporan**  
    Fitur yang disediakan khusus untuk Admin dalam menghasilkan laporan absensi serta laporan tagihan dan pembayaran. Laporan dapat ditampilkan berdasarkan data yang tersimpan dalam sistem dan diekspor ke dalam format PDF untuk keperluan dokumentasi dan administrasi.

Dengan adanya fitur-fitur tersebut, Sistem Informasi Manajemen GBQ Extra Academy diharapkan dapat membantu meningkatkan efektivitas pengelolaan data, mempermudah proses pencatatan absensi, mendukung transaksi pembayaran secara online, serta menyediakan laporan administrasi secara terstruktur.

## Overview Pengujian

### Perangkat Keras Pengujian

Perangkat keras yang digunakan dalam proses pengujian Sistem Informasi Manajemen GBQ Extra Academy adalah sebuah laptop Lenovo IdeaPad L340 Gaming. Perangkat ini digunakan sebagai media untuk menjalankan aplikasi, mengakses sistem melalui web browser, melakukan pengujian setiap fitur, serta menjalankan server lokal selama proses pengembangan dan pengujian sistem.

Adapun spesifikasi perangkat keras yang digunakan adalah sebagai berikut:

**Tabel 1. Spesifikasi Perangkat Keras**

| **No.** | **Komponen**       | **Spesifikasi**            |
|---------|--------------------|----------------------------|
| 1.     | Perangkat          | Lenovo IdeaPad L340 Gaming |
| 2.     | Processor          | Intel Core i7              |
| 3.     | RAM                | 16 GB                      |
| 4.     | Penyimpanan        | SSD 512 GB                 |
| 5.     | Kartu Grafis (VGA) | NVIDIA GeForce             |
| 6.     | Perangkat Input    | Keyboard dan Touchpad      |
| 7.     | Perangkat Output   | Layar Laptop               |

Perangkat keras tersebut digunakan untuk mendukung proses pengujian aplikasi, mulai dari menjalankan server Laravel, mengakses database, melakukan simulasi aktivitas pengguna berdasarkan hak akses Admin, Guru, dan Siswa, hingga menguji proses pembayaran dan pembuatan laporan PDF.

### Sumber Daya Manusia

Sumber daya manusia yang terlibat dalam proses pengujian Sistem Informasi Manajemen GBQ Extra Academy adalah pihak-pihak yang berperan dalam melakukan pengujian terhadap fungsi dan fitur sistem. Pengujian dilakukan untuk memastikan bahwa setiap fitur berjalan sesuai dengan kebutuhan serta hak akses masing-masing pengguna.

Adapun sumber daya manusia yang terlibat dalam pengujian sistem adalah sebagai berikut:

**Tabel 2. Sumber Daya Manusia**

| **No.** | **Pihak yang Terlibat** | **Peran dan Tanggung Jawab**                                                                                                                                                        |
|---------|-------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| 1.     | Pengembang Sistem       | Bertanggung jawab dalam membangun sistem, melakukan perbaikan apabila ditemukan kesalahan, serta memastikan sistem berjalan sesuai dengan kebutuhan.                                |
| 2.     | Penguji (Tester)        | Melakukan pengujian terhadap setiap fitur sistem, mencatat hasil pengujian, mengidentifikasi kesalahan, dan memastikan kesesuaian antara hasil aktual dengan hasil yang diharapkan. |
| 3.     | Admin                   | Berperan sebagai pengguna yang menguji fitur pengelolaan data siswa, guru, absensi, tagihan, pembayaran, serta pembuatan laporan.                                                   |
| 4.     | Guru                    | Berperan sebagai pengguna yang menguji fitur pengelolaan dan pencatatan absensi siswa sesuai dengan hak akses yang diberikan.                                                       |
| 5.     | Siswa                   | Berperan sebagai pengguna yang menguji fitur melihat informasi tagihan dan melakukan pembayaran melalui payment gateway Midtrans.                                                   |

Keterlibatan masing-masing pihak tersebut bertujuan untuk memastikan bahwa sistem dapat digunakan sesuai dengan kebutuhan setiap pengguna. Selain itu, pengujian juga dilakukan untuk memastikan pembatasan hak akses berjalan dengan baik sehingga setiap pengguna hanya dapat mengakses fitur yang sesuai dengan perannya.

### Perangkat Lunak Pengujian

Perangkat lunak yang digunakan dalam proses pengujian Sistem Informasi Manajemen GBQ Extra Academy terdiri dari beberapa aplikasi yang mendukung proses pengembangan, pengelolaan database, serta pelaksanaan pengujian sistem. Adapun perangkat lunak yang digunakan adalah sebagai berikut:

**Tabel 3. Perangkat Lunak Pengujian**

| **No.** | **Perangkat Lunak**         | **Fungsi**                                                                                                                                                |
|---------|-----------------------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------|
| 1.     | Visual Studio Code          | Digunakan sebagai code editor untuk menulis, mengedit, dan memperbaiki kode program aplikasi berbasis Laravel.                                            |
| 2.     | Laravel                     | Framework PHP yang digunakan untuk membangun dan menjalankan sistem dengan arsitektur Model-View-Controller (MVC).                                        |
| 3.     | Laragon                     | Digunakan sebagai lingkungan server lokal (*local development environment*) untuk menjalankan aplikasi Laravel, termasuk web server dan layanan database. |
| 4.     | MySQL                       | Digunakan sebagai sistem manajemen basis data untuk menyimpan dan mengelola data pengguna, siswa, guru, absensi, tagihan, dan pembayaran.                 |
| 5.     | HeidiSQL                    | Digunakan sebagai aplikasi untuk mengakses, mengelola, melihat, dan memeriksa data pada database MySQL.                                                   |
| 6.     | Web Browser (Google Chrome) | Digunakan untuk mengakses aplikasi dan melakukan pengujian terhadap tampilan serta fungsi sistem dari sisi pengguna.                                      |
| 7.     | Midtrans                    | Digunakan sebagai layanan *payment gateway* untuk mendukung pengujian proses transaksi pembayaran secara online.                                          |

Seluruh perangkat lunak tersebut digunakan untuk mendukung proses pengujian, mulai dari menjalankan aplikasi pada server lokal, memeriksa pengelolaan data, menguji fungsi berdasarkan hak akses Admin, Guru, dan Siswa, hingga menguji proses pembayaran dan pembuatan laporan dalam format PDF.

### Material Pengujian

Material pengujian merupakan modul-modul atau fitur yang terdapat pada Sistem Informasi Manajemen GBQ Extra Academy yang dijadikan sebagai objek pengujian. Pengujian dilakukan untuk memastikan setiap modul dapat berfungsi dengan baik, sesuai dengan kebutuhan sistem, serta berjalan berdasarkan hak akses masing-masing pengguna, yaitu Admin, Guru, dan Siswa.

Adapun modul-modul yang akan diuji adalah sebagai berikut:

**Tabel 4. Modul yang Diuji**

| **No.** | **Modul yang Diuji**                 | **Deskripsi Pengujian**                                                                                                                             |
|---------|--------------------------------------|-----------------------------------------------------------------------------------------------------------------------------------------------------|
| 1.     | Modul Login dan Autentikasi          | Menguji proses login, validasi email dan password, serta kesesuaian hak akses pengguna berdasarkan role Admin, Guru, dan Siswa.                     |
| 2.     | Modul Dashboard                      | Menguji tampilan dashboard dan kesesuaian informasi yang ditampilkan berdasarkan hak akses masing-masing pengguna.                                  |
| 3.     | Modul Manajemen Data Siswa           | Menguji proses tambah, tampil, ubah, dan hapus data siswa (CRUD) oleh Admin.                                                                        |
| 4.     | Modul Manajemen Data Guru            | Menguji proses tambah, tampil, ubah, dan hapus data guru (CRUD) oleh Admin.                                                                         |
| 5.     | Modul Manajemen Absensi              | Menguji proses pencatatan, penampilan, dan pengelolaan data absensi siswa oleh Guru dan Admin.                                                      |
| 6.     | Modul Manajemen Tagihan              | Menguji proses pembuatan, penampilan, perubahan, dan penghapusan tagihan serta informasi status tagihan oleh Admin.                                 |
| 7.     | Modul Pembayaran                     | Menguji proses pembayaran tagihan oleh Siswa melalui integrasi payment gateway Midtrans, termasuk proses pengecekan dan pembaruan status transaksi. |
| 8.     | Modul Riwayat Pembayaran             | Menguji penampilan informasi riwayat transaksi dan detail pembayaran yang telah dilakukan oleh Siswa maupun Admin sesuai hak akses.                 |
| 9.     | Modul Laporan Absensi                | Menguji proses penampilan, pengolahan data, dan generate atau ekspor laporan absensi ke dalam format PDF oleh Admin.                                |
| 10.    | Modul Laporan Tagihan dan Pembayaran | Menguji proses penampilan dan generate atau ekspor laporan tagihan dan pembayaran ke dalam format PDF oleh Admin.                                   |
| 11.    | Modul Hak Akses Pengguna             | Menguji pembatasan akses halaman dan fitur agar setiap pengguna hanya dapat mengakses modul sesuai dengan role yang dimiliki.                       |

Pengujian terhadap seluruh modul tersebut dilakukan untuk mengetahui apakah fungsi-fungsi sistem telah berjalan sesuai dengan spesifikasi yang ditentukan. Hasil pengujian akan digunakan untuk mengidentifikasi kesalahan atau ketidaksesuaian serta memastikan sistem siap digunakan oleh pengguna.

### Strategi dan Metode Pengujian

Strategi pengujian yang digunakan dalam pengujian Sistem Informasi Manajemen GBQ Extra Academy adalah pengujian secara fungsional (*Functional Testing*) dengan menerapkan metode *Black Box Testing*. Strategi ini dilakukan dengan menguji setiap fitur dan fungsi yang tersedia pada sistem berdasarkan masukan (*input*) dan keluaran (*output*) yang dihasilkan, tanpa memeriksa struktur kode program secara langsung.

Metode *Black Box Testing* dipilih karena pengujian berfokus pada kesesuaian fungsi sistem terhadap kebutuhan dan spesifikasi yang telah ditentukan. Pengujian dilakukan dengan memberikan berbagai kondisi masukan, kemudian mengamati apakah sistem menghasilkan keluaran sesuai dengan hasil yang diharapkan.

Adapun strategi dan tahapan pengujian yang akan dilakukan adalah sebagai berikut:

1.  **Pengujian Fungsional (Functional Testing)**  
    Menguji setiap fungsi utama sistem, meliputi login, dashboard, manajemen data siswa dan guru, absensi, tagihan, pembayaran, riwayat transaksi, serta pembuatan laporan.

2.  **Pengujian Validasi Input**  
    Menguji kemampuan sistem dalam memvalidasi data yang dimasukkan pengguna, seperti kolom wajib diisi, format data, kesesuaian input, dan penanganan data yang tidak valid.

3.  **Pengujian Hak Akses (Role-Based Access Control Testing)**  
    Menguji kesesuaian hak akses berdasarkan tiga jenis pengguna, yaitu Admin, Guru, dan Siswa. Pengujian dilakukan untuk memastikan setiap pengguna hanya dapat mengakses fitur sesuai dengan kewenangannya.

4.  **Pengujian Integrasi (Integration Testing)**  
    Menguji hubungan antarfitur dan integrasi sistem dengan layanan eksternal, khususnya proses pembayaran menggunakan Midtrans. Pengujian juga mencakup kesesuaian perubahan status pembayaran dengan status tagihan.

5.  **Pengujian Output Sistem**  
    Menguji hasil keluaran sistem, seperti tampilan data absensi, informasi tagihan, riwayat pembayaran, serta hasil generate laporan absensi dan laporan tagihan dan pembayaran dalam format PDF.

Pelaksanaan pengujian dilakukan dengan menyusun skenario pengujian (*test case*) yang berisi langkah pengujian, data masukan, hasil yang diharapkan, hasil aktual, dan status pengujian. Status pengujian akan ditentukan berdasarkan kesesuaian antara hasil aktual dengan hasil yang diharapkan, yaitu berhasil (*Pass*) atau gagal (*Fail*).

Melalui strategi dan metode pengujian tersebut, diharapkan seluruh fitur Sistem Informasi Manajemen GBQ Extra Academy dapat berjalan sesuai dengan kebutuhan, meminimalkan kesalahan fungsi, serta memastikan sistem dapat digunakan dengan baik oleh Admin, Guru, dan Siswa.

### Kasus Data Pengujian

Kasus data pengujian merupakan data masukan yang digunakan untuk menguji setiap Use Case pada Sistem Informasi Manajemen GBQ Extra Academy. Data pengujian terdiri dari data valid dan tidak valid untuk mengetahui apakah sistem dapat memproses masukan dengan benar serta memberikan respons sesuai dengan hasil yang diharapkan.

Adapun kasus data pengujian untuk setiap Use Case adalah sebagai berikut:

#### 1. Login dan Autentikasi

**Tabel 5. Data Uji Login dan Autentikasi**

| **No.** | **Data Pengujian**                                         | **Hasil yang Diharapkan**                                       |
|---------|------------------------------------------------------------|-----------------------------------------------------------------|
| 1       | Email dan password benar                                   | Pengguna berhasil login dan diarahkan ke dashboard sesuai role. |
| 2       | Password salah                                             | Sistem menampilkan pesan kesalahan.                             |
| 3       | Email tidak terdaftar                                      | Sistem menolak proses login.                                    |
| 4       | Email dan password kosong                                  | Sistem menampilkan validasi input.                              |
| 5       | Pengguna mencoba mengakses halaman yang bukan hak aksesnya | Sistem menolak akses.                                           |

#### 2. Registrasi Siswa

**Tabel 6. Data Uji Registrasi Siswa**

| **No.** | **Data Pengujian**                                     | **Hasil yang Diharapkan**                          |
|---------|--------------------------------------------------------|----------------------------------------------------|
| 1       | Nama, email, NIM, alamat, nomor HP, dan password valid | Registrasi berhasil dan data tersimpan.            |
| 2       | Email sudah terdaftar                                  | Sistem menampilkan pesan email sudah digunakan.    |
| 3       | NIM sudah terdaftar                                    | Sistem menampilkan pesan NIM sudah digunakan.      |
| 4       | Terdapat kolom wajib yang kosong                       | Sistem menampilkan pesan validasi.                 |
| 5       | Password tidak memenuhi ketentuan                      | Sistem menolak atau menampilkan validasi password. |

#### 3. Pengelolaan Absensi

**Tabel 7. Data Uji Pengelolaan Absensi**

| **No.** | **Data Pengujian**                          | **Hasil yang Diharapkan**                               |
|---------|---------------------------------------------|---------------------------------------------------------|
| 1       | Guru memilih tanggal dan kelas              | Sistem menampilkan daftar siswa.                        |
| 2       | Guru mengisi status Hadir                   | Data absensi berhasil disimpan.                         |
| 3       | Guru mengisi status Izin, Sakit, atau Alpha | Data absensi berhasil disimpan sesuai status.           |
| 4       | Guru mengubah status absensi                | Data absensi berhasil diperbarui.                       |
| 5       | Guru menyimpan absensi tanpa memilih status | Sistem menampilkan validasi apabila status wajib diisi. |

#### 4. Pengelolaan Tagihan

**Tabel 8. Data Uji Pengelolaan Tagihan**

| **No.** | **Data Pengujian**                                          | **Hasil yang Diharapkan**                          |
|---------|-------------------------------------------------------------|----------------------------------------------------|
| 1       | Admin mengisi siswa, bulan, dan jumlah tagihan dengan benar | Tagihan berhasil dibuat dengan status Belum Lunas. |
| 2       | Admin mengisi jumlah tagihan kosong                         | Sistem menampilkan validasi.                       |
| 3       | Admin mengisi jumlah tagihan dengan nilai tidak valid       | Sistem menolak input.                              |
| 4       | Admin melihat daftar tagihan                                | Sistem menampilkan data tagihan.                   |
| 5       | Admin mengubah data tagihan                                 | Data tagihan berhasil diperbarui.                  |

#### 5. Pembayaran Tagihan (Midtrans)

**Tabel 9. Data Uji Pembayaran Tagihan**

| **No.** | **Data Pengujian**                                    | **Hasil yang Diharapkan**                                     |
|---------|-------------------------------------------------------|---------------------------------------------------------------|
| 1       | Siswa membayar tagihan Belum Lunas                    | Transaksi Midtrans dibuat dan halaman pembayaran ditampilkan. |
| 2       | Siswa membayar ulang tagihan dengan transaksi Pending | Sistem menggunakan kembali transaksi Pending.                 |
| 3       | Siswa membayar tagihan milik siswa lain               | Sistem menolak akses.                                         |
| 4       | Siswa membayar tagihan yang sudah Lunas               | Sistem menolak pembayaran.                                    |
| 5       | Nominal tagihan nol                                   | Sistem menolak pembayaran.                                    |

#### 6. Pengecekan Status Pembayaran

**Tabel 10. Data Uji Pengecekan Status Pembayaran**

| **No.** | **Data Pengujian**                                             | **Hasil yang Diharapkan**                                                                  |
|---------|----------------------------------------------------------------|--------------------------------------------------------------------------------------------|
| 1       | Siswa mengecek transaksi dengan status Pending                 | Sistem mengambil status terbaru dari Midtrans.                                             |
| 2       | Status transaksi berubah menjadi Settlement                    | Status pembayaran diperbarui menjadi Success dan tagihan menjadi Lunas.                    |
| 3       | Status transaksi menjadi Deny atau Cancel                      | Sistem memperbarui status pembayaran sesuai hasil transaksi dan tagihan tetap Belum Lunas. |
| 4       | Order ID tidak ditemukan                                       | Sistem menampilkan informasi transaksi tidak ditemukan atau pesan kesalahan.               |
| 5       | Siswa melakukan pengecekan kembali setelah pembayaran berhasil | Sistem menampilkan status pembayaran terbaru.                                              |

#### 7. Pembuatan Laporan

**Tabel 11. Data Uji Pembuatan Laporan**

| **No.** | **Data Pengujian**                                      | **Hasil yang Diharapkan**                                                   |
|---------|---------------------------------------------------------|-----------------------------------------------------------------------------|
| 1       | Admin memilih laporan absensi dan periode tanggal       | Sistem menampilkan data absensi sesuai periode.                             |
| 2       | Admin memilih laporan tagihan dan pembayaran            | Sistem menampilkan data tagihan dan pembayaran.                             |
| 3       | Admin melakukan generate laporan absensi                | Sistem berhasil menghasilkan laporan dalam format PDF.                      |
| 4       | Admin melakukan generate laporan tagihan dan pembayaran | Sistem berhasil menghasilkan laporan dalam format PDF.                      |
| 5       | Admin memilih periode tanpa data                        | Sistem menampilkan laporan kosong atau informasi bahwa data tidak tersedia. |

Data yang digunakan dalam pengujian merupakan data simulasi yang disesuaikan dengan kebutuhan masing-masing modul. Untuk pengujian pembayaran, digunakan lingkungan pengujian (*Sandbox*) Midtrans agar proses transaksi dapat diuji tanpa menggunakan pembayaran uang sungguhan.

# Pelaksanaan Pengujian

Pelaksanaan pengujian Sistem Informasi Manajemen GBQ Extra Academy dilakukan berdasarkan rencana dan skenario pengujian yang telah ditentukan sebelumnya. Pengujian menggunakan metode Black Box Testing dengan menguji fungsi sistem berdasarkan masukan (*input*) dan keluaran (*output*) yang dihasilkan.

Setiap pengujian dilakukan dengan menjalankan skenario tertentu untuk memastikan bahwa fitur sistem berfungsi sesuai dengan kebutuhan. Hasil pengujian dicatat dengan membandingkan hasil aktual dengan hasil yang diharapkan. Apabila hasil aktual sesuai dengan hasil yang diharapkan, maka pengujian dinyatakan berhasil (*Pass*). Sebaliknya, apabila terdapat ketidaksesuaian, maka pengujian dinyatakan gagal (*Fail*).

## Pengujian UNIT

### Pengujian White Box Method

#### 1. Pilih Method paling rumit dari class paling rumit

**Tabel 12. Method yang Diperiksa**

| **Class / Controller** | **Method yang diperiksa**                      | **Kompleksitas potensial** |
|------------------------|------------------------------------------------|----------------------------|
| PembayaranController   | bayar(), cekStatus(), detailTransaksi()        | Tinggi                     |
| AbsensiGuruController  | index(), store(), update()                     | Sedang                     |
| LaporanController      | queryAbsensi(),queryPembayaran(), generate PDF | Sedang–tinggi              |
| AuthController         | login(), register()                            | Sedang                     |

#### 2. Buat Flowchart/Flowgraphnya

![Gambar 1. Flowgraph pengecekan status pembayaran](gambar/gambar-01.png)

**Gambar 1. Flowgraph pengecekan status pembayaran**

#### 3. Hitung cyclomatic complexitynya

Perhitungan Cyclomatic Complexity dilakukan pada method cekStatus() yang terdapat dalam class PembayaranController. Method ini dipilih karena memiliki beberapa percabangan logika dalam proses pengecekan status pembayaran melalui payment gateway Midtrans, validasi transaksi, serta pembaruan data pembayaran dan tagihan.

Berdasarkan hasil identifikasi kode program, terdapat 9 percabangan IF dan ELSE IF, 4 operator logika, serta 1 blok penanganan exception (catch). Dengan menggunakan rumus Cyclomatic Complexity, diperoleh perhitungan sebagai berikut:

```text
V(G) = 1 + I + L + C
V(G) = 1 + 9 + 4 + 1
V(G) = 15
```

Dengan demikian, nilai Cyclomatic Complexity pada method cekStatus() adalah 15. Nilai tersebut menjadi dasar untuk menentukan jalur independen yang akan diuji menggunakan metode Basis Path Testing.

Selain itu, closure pada proses DB::transaction() memiliki perhitungan Cyclomatic Complexity tersendiri sebesar 10 karena memiliki percabangan logika dan kondisi tambahan.

#### 4. Daftar Path yang perlu diuji

Pengujian White Box dilakukan pada method `cekStatus($id)` di dalam PembayaranController. Method ini dipilih karena memiliki beberapa percabangan kondisi yang digunakan untuk memeriksa status transaksi pembayaran melalui Midtrans, memvalidasi nominal pembayaran, serta memperbarui status pembayaran dan tagihan siswa.

Berdasarkan alur logika program, daftar path yang akan diuji adalah sebagai berikut.

**Tabel 13. Daftar Path Pengujian cekStatus()**

| **Path** | **Jalur eksekusi yang diuji**                                               | **Hasil yang diharapkan**                                                                                                                 |
|----------|-----------------------------------------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------|
| P1       | Pengguna bukan siswa                                                        | Sistem menolak akses dengan kode 403.                                                                                                     |
| P2       | Pembayaran sudah berstatus Success                                          | Sistem menampilkan informasi bahwa pembayaran sudah berhasil.                                                                             |
| P3       | Order ID transaksi kosong                                                   | Sistem menangani kesalahan dan menampilkan pesan gagal memeriksa status pembayaran.                                                       |
| P4       | Status transaksi Midtrans settlement                                        | Sistem mengubah status pembayaran menjadi Success dan tagihan menjadi Lunas.                                                              |
| P5       | Status transaksi capture dengan fraud status accept                         | Sistem mengubah status pembayaran menjadi Success dan tagihan menjadi Lunas.                                                              |
| P6       | Status transaksi pending                                                    | Sistem mengubah status pembayaran menjadi Pending dan status tagihan menjadi Menunggu Pembayaran, jika belum lunas.                       |
| P7       | Status transaksi cancel                                                     | Sistem mengubah status pembayaran menjadi Cancelled. Jika tagihan sedang menunggu pembayaran, statusnya dikembalikan menjadi Belum Lunas. |
| P8       | Status transaksi deny atau expire, atau fraud status deny                   | Sistem mengubah status pembayaran menjadi Failed. Jika tagihan sedang menunggu pembayaran, statusnya dikembalikan menjadi Belum Lunas.    |
| P9       | Status transaksi selain kondisi yang telah ditentukan                       | Sistem menampilkan informasi bahwa status pembayaran belum dapat dipastikan.                                                              |
| P10      | Terjadi kesalahan saat menghubungi atau memproses status transaksi Midtrans | Sistem menangani exception dan menampilkan pesan gagal memeriksa status pembayaran.                                                       |

#### 5. Siapkan data uji untuk setiap path

**Tabel 14. Data Uji Setiap Path**

| **Path** | **Data masukan / kondisi database**                                                                                  | **Respons Midtrans**                                                                         | **Hasil yang diharapkan**                                                           |
|----------|----------------------------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------|-------------------------------------------------------------------------------------|
| P1       | Login menggunakan akun Admin atau Guru.                                                                              | Tidak ada pemanggilan Midtrans.                                                              | Sistem menolak akses dengan HTTP 403.                                               |
| P2       | Login sebagai Siswa. Gunakan record pembayaran milik siswa tersebut dengan status = Success.                         | Tidak ada pemanggilan Midtrans.                                                              | Sistem menampilkan pesan bahwa pembayaran sudah berhasil.                           |
| P3       | Login sebagai Siswa. Gunakan record pembayaran milik siswa tersebut dengan order_id kosong dan transactionId kosong. | Tidak diperlukan.                                                                            | Sistem menangani exception dan menampilkan pesan gagal memeriksa status pembayaran. |
| P4       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success dan tagihan belum lunas.                            | transaction_status = settlement.                                                             | Status pembayaran menjadi Success, tagihan menjadi Lunas.                           |
| P5       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success dan tagihan belum lunas.                            | transaction_status = capture, fraud_status = accept.                                         | Status pembayaran menjadi Success, tagihan menjadi Lunas.                           |
| P6       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success dan tagihan Belum Lunas.                            | transaction_status = pending.                                                                | Status pembayaran menjadi Pending, tagihan menjadi Menunggu Pembayaran.             |
| P7       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success dan tagihan Menunggu Pembayaran.                    | transaction_status = cancel.                                                                 | Status pembayaran menjadi Cancelled, tagihan menjadi Belum Lunas.                   |
| P8       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success dan tagihan Menunggu Pembayaran.                    | transaction_status = deny atau expire.                                                       | Status pembayaran menjadi Failed, tagihan menjadi Belum Lunas.                      |
| P9       | Login sebagai Siswa. Gunakan pembayaran berstatus selain Success.                                                    | Status transaksi tidak termasuk kondisi yang ditangani, misalnya unknown (simulasi respons). | Sistem menampilkan informasi bahwa status pembayaran belum dapat dipastikan.        |
| P10      | Login sebagai Siswa. Gunakan record pembayaran dengan Order ID yang tersedia.                                        | Simulasikan API Midtrans gagal diakses atau menghasilkan exception.                          | Sistem menangani exception dan menampilkan pesan gagal memeriksa status pembayaran. |

#### 6. Tampilkan screenshoot hasilnya

![Gambar 2. Tampilan P1: galat Method Not Allowed (405)](gambar/gambar-02.jpeg)

**Gambar 2. Tampilan P1: galat Method Not Allowed (405)**

![Gambar 3. Tampilan P2: tagihan sudah Lunas](gambar/gambar-03.jpeg)

**Gambar 3. Tampilan P2: tagihan sudah Lunas**

![Gambar 4. Tampilan P3: gagal memeriksa status pembayaran](gambar/gambar-04.jpeg)

**Gambar 4. Tampilan P3: gagal memeriksa status pembayaran**

![Gambar 5. Tampilan P4: status settlement, tagihan Lunas](gambar/gambar-05.jpeg)

**Gambar 5. Tampilan P4: status settlement, tagihan Lunas**

![Gambar 6. Tampilan P6: status pending](gambar/gambar-06.jpeg)

**Gambar 6. Tampilan P6: status pending**

![Gambar 7. Tampilan P7: status cancel (tampil Gagal)](gambar/gambar-07.jpeg)

**Gambar 7. Tampilan P7: status cancel (tampil Gagal)**

![Gambar 8. Tampilan P8: status deny/expire](gambar/gambar-08.jpeg)

**Gambar 8. Tampilan P8: status deny/expire**

![Gambar 9. Tampilan P9: status tidak dikenali](gambar/gambar-09.jpeg)

**Gambar 9. Tampilan P9: status tidak dikenali**

![Gambar 10. Tampilan P10: exception Midtrans](gambar/gambar-10.jpeg)

**Gambar 10. Tampilan P10: exception Midtrans**

### Pengujian Class dengan JUnit/PhPUnit

Pengujian class dilakukan pada PembayaranController menggunakan PHPUnit (PembayaranControllerTest). Dari 12 butir uji, 11 berhasil dan 1 gagal.

**Tabel 15. Pengujian Class PembayaranController**

| **No.** | **Butir Uji**                                            | **Hasil yang Diharapkan**         | **Kesimpulan** |
|---------|----------------------------------------------------------|-----------------------------------|----------------|
| 1       | test_admin_dapat_melihat_riwayat_pembayaran              | Admin membuka riwayat pembayaran  | Diterima       |
| 2       | test_siswa_tidak_dapat_mengakses_riwayat_admin           | Siswa membuka riwayat admin (403) | Diterima       |
| 3       | siswa dapat menggunakan kembali transaksi pending        | Transaksi Pending dipakai kembali | Diterima       |
| 4       | siswa tidak dapat membayar tagihan milik orang lain      | Akses ditolak                     | Diterima       |
| 5       | test_siswa_tidak_dapat_membayar_tagihan_yang_sudah_lunas | Pembayaran ditolak (403)          | Diterima       |
| 6       | siswa ditolak jika nominal tagihan nol                   | Pembayaran ditolak                | Diterima       |
| 7       | cek status pembayaran yang sudah success                 | Informasi sudah berhasil          | Diterima       |
| 8       | cek status pembayaran yang tidak ditemukan               | Transaksi tidak ditemukan         | Diterima       |
| 9       | cek status gagal jika order id kosong                    | Pesan gagal memeriksa status      | Ditolak        |
| 10      | admin dapat melihat detail transaksi                     | Detail transaksi tampil           | Diterima       |
| 11      | siswa tidak dapat melihat detail transaksi admin         | Akses ditolak                     | Diterima       |
| 12      | test_detail_transaksi_tidak_ditemukan                    | Respons 404                       | Diterima       |

**kode PHPUnit untuk class PembayaranController:**

```php
public function test_admin_dapat_melihat_riwayat_pembayaran(): void
{
    $this->buatPembayaran();

    $response = $this->actingAs($this->admin)
        ->withSession(['role' => 'admin'])
        ->get(route('admin.pembayaran.pembayaran'));

    $response->assertStatus(200);
    $response->assertViewIs('admin.pembayaran.pembayaran');
}

public function test_siswa_tidak_dapat_mengakses_riwayat_admin(): void
{
    $response = $this->actingAs($this->siswa)
        ->withSession(['role' => 'siswa'])
        ->get(route('admin.pembayaran.pembayaran'));

    $response->assertStatus(403);
}

public function test_siswa_tidak_dapat_membayar_tagihan_yang_sudah_lunas(): void
{
    $this->tagihan->update([
        'status' => 'Lunas',
    ]);

    $response = $this->actingAs($this->siswa)
        ->withSession(['role' => 'siswa'])
        ->post(route(
            'siswa.tagihan.bayar',
            $this->tagihan->idTagihan
        ));

    $response->assertStatus(403);
}

public function test_detail_transaksi_tidak_ditemukan(): void
{
    $response = $this->actingAs($this->admin)
        ->withSession(['role' => 'admin'])
        ->get(route('admin.pembayaran.detail', 99999));

    $response->assertStatus(404);
}
```

**Hasil eksekusi pengujian:**

![Gambar 11. Hasil pengujian PHPUnit PembayaranControllerTest](gambar/gambar-11.jpeg)

**Gambar 11. Hasil pengujian PHPUnit PembayaranControllerTest**

## Pengujian INTEGRASI

Pengujian integrasi dilakukan pada setiap use case untuk memastikan antarmodul, database, dan layanan Midtrans saling bekerja. Hasil aktual diisi berdasarkan keluaran PHPUnit dan tangkapan layar. Butir bertanda kuning belum memiliki bukti pengujian.

### Pengujian DUPL-04 Pengelolaan Tagihan

**Tabel 19. Pengujian Integrasi Pengelolaan Tagihan**

| **ID** | **Skenario / Data Masukan**                                 | **Hasil yang Diharapkan**                          | **Hasil Aktual**                                                    | **Kesimpulan** |
|--------|-------------------------------------------------------------|----------------------------------------------------|---------------------------------------------------------------------|----------------|
| 04.1   | Admin mengisi siswa, bulan, dan jumlah tagihan dengan benar | Tagihan berhasil dibuat dengan status Belum Lunas. | Data tagihan berhasil disimpan dengan status Belum Lunas.           | Diterima       |
| 04.2   | Admin mengisi jumlah tagihan kosong                         | Sistem menampilkan validasi.                       | Sistem menampilkan pesan validasi bahwa jumlah tagihan wajib diisi. | Diterima       |
| 04.3   | Admin mengisi jumlah tagihan dengan nilai tidak valid       | Sistem menolak input.                              | Sistem menolak jumlah tagihan yang tidak valid.                     | Diterima       |
| 04.4   | Admin melihat daftar tagihan                                | Sistem menampilkan data tagihan.                   | Daftar tagihan berhasil ditampilkan.                                | Diterima       |
| 04.5   | Admin mengubah data tagihan                                 | Data tagihan berhasil diperbarui.                  | Data tagihan berhasil diperbarui sesuai perubahan.                  | Diterima       |

### Pengujian DUPL-05 Pembayaran Tagihan

**Tabel 20. Pengujian Integrasi Pembayaran Tagihan**

| **ID** | **Skenario / Data Masukan**    | **Hasil yang Diharapkan**                                | **Hasil Aktual**                                                       | **Kesimpulan** |
|--------|--------------------------------|----------------------------------------------------------|------------------------------------------------------------------------|----------------|
| 05.1   | Bayar tagihan Belum Lunas      | Transaksi Midtrans dibuat dan halaman pembayaran tampil. | Transaksi berhasil dibuat dan halaman pembayaran Midtrans ditampilkan. | Diterima       |
| 05.2   | Bayar ulang transaksi Pending  | Transaksi Pending digunakan kembali.                     | Transaksi digunakan kembali (PHPUnit).                                 | Diterima       |
| 05.3   | Bayar tagihan milik siswa lain | Akses ditolak.                                           | Akses pembayaran ditolak sistem (PHPUnit).                             | Diterima       |
| 05.4   | Bayar tagihan Lunas            | Pembayaran ditolak.                                      | Sistem memberikan respons 403 (PHPUnit).                               | Diterima       |
| 05.5   | Nominal tagihan nol            | Pembayaran ditolak.                                      | Pembayaran ditolak sistem (PHPUnit).                                   | Diterima       |

### Pengujian DUPL-06 Status Pembayaran

**Tabel 21. Pengujian Integrasi Status Pembayaran**

| **ID** | **Skenario / Data Masukan** | **Hasil yang Diharapkan**                        | **Hasil Aktual**                                                           | **Kesimpulan**    |
|--------|-----------------------------|--------------------------------------------------|----------------------------------------------------------------------------|-------------------|
| 06.1   | Status sudah Success        | Informasi pembayaran sudah berhasil.             | Informasi pembayaran berhasil ditampilkan (PHPUnit).                       | Diterima          |
| 06.2   | Status settlement           | Pembayaran Success, tagihan Lunas.               | Pesan pembayaran berhasil ditampilkan dan tagihan berubah menjadi Lunas.   | Diterima          |
| 06.3   | Status pending              | Pembayaran Pending, tagihan Menunggu Pembayaran. | Tagihan masih tampil dengan status Belum Lunas.                            | Perlu penyesuaian |
| 06.4   | Status cancel               | Pembayaran Cancelled, tagihan Belum Lunas.       | Pembayaran tampil dengan status Gagal.                                     | Perlu penyesuaian |
| 06.5   | Status tidak dikenali       | Informasi status belum dapat dipastikan.         | Pesan bahwa status pembayaran belum dapat dipastikan berhasil ditampilkan. | Diterima          |
| 06.6   | Transaksi tidak ditemukan   | Pesan transaksi tidak ditemukan.                 | Pesan transaksi tidak ditemukan sesuai hasil PHPUnit.                      | Diterima          |
| 06.7   | Order ID kosong             | Pesan gagal memeriksa status pembayaran.         | Pengujian PHPUnit menunjukkan hasil gagal pada skenario Order ID kosong.   | Ditolak           |

### Pengujian DUPL-07 Riwayat dan Detail Transaksi

**Tabel 22. Pengujian Integrasi Riwayat dan Detail Transaksi**

| **ID** | **Skenario / Data Masukan**      | **Hasil yang Diharapkan**  | **Hasil Aktual**                                                             | **Kesimpulan** |
|--------|----------------------------------|----------------------------|------------------------------------------------------------------------------|----------------|
| 07.1   | Admin membuka riwayat pembayaran | Riwayat pembayaran tampil. | Halaman riwayat pembayaran berhasil ditampilkan dengan status 200 (PHPUnit). | Diterima       |
| 07.2   | Admin membuka detail transaksi   | Detail transaksi tampil.   | Detail transaksi berhasil ditampilkan (PHPUnit).                             | Diterima       |
| 07.3   | Detail transaksi tidak ada       | Respons 404.               | Sistem memberikan respons 404 (PHPUnit).                                     | Diterima       |

### Pengujian DUPL-08 Pembuatan Laporan

**Tabel 23. Pengujian Integrasi Pembuatan Laporan**

| **ID** | **Skenario / Data Masukan**                             | **Hasil yang Diharapkan**                                                   | **Hasil Aktual**                                                            | **Kesimpulan** |
|--------|---------------------------------------------------------|-----------------------------------------------------------------------------|-----------------------------------------------------------------------------|----------------|
| 08.1   | Admin memilih laporan absensi dan periode tanggal       | Sistem menampilkan data absensi sesuai periode.                             | Data absensi ditampilkan berdasarkan periode tanggal yang dipilih.          | Diterima       |
| 08.2   | Admin memilih laporan tagihan dan pembayaran            | Sistem menampilkan data tagihan dan pembayaran.                             | Data tagihan dan pembayaran berhasil ditampilkan.                           | Diterima       |
| 08.3   | Admin melakukan generate laporan absensi                | Sistem berhasil menghasilkan laporan dalam format PDF.                      | Laporan absensi berhasil dihasilkan dalam format PDF.                       | Diterima       |
| 08.4   | Admin melakukan generate laporan tagihan dan pembayaran | Sistem berhasil menghasilkan laporan dalam format PDF.                      | Laporan tagihan dan pembayaran berhasil dihasilkan dalam format PDF.        | Diterima       |
| 08.5   | Admin memilih periode tanpa data                        | Sistem menampilkan laporan kosong atau informasi bahwa data tidak tersedia. | Sistem menampilkan laporan kosong atau informasi bahwa data tidak tersedia. | Diterima       |

## USER ACCEPTANCE TEST

**Penguji (pengguna):** Salman Alfarizi

**Tanggal:** 27/12/2026

**Tabel 24. User Acceptance Test**

| **Use Case yang Diuji** | **Rencana Pengujian**                    | **Hasil yang Diharapkan**                                              | **Hasil Aktual**                                                                          | **Kesimpulan** |
|-------------------------|------------------------------------------|------------------------------------------------------------------------|-------------------------------------------------------------------------------------------|----------------|
| Login                   | Masuk sebagai Admin, Guru, dan Siswa.    | Pengguna berhasil masuk dan diarahkan ke dashboard sesuai role.        | Pengguna berhasil masuk dan diarahkan ke dashboard masing-masing role.                    | Diterima       |
| Registrasi Siswa        | Mendaftarkan akun baru.                  | Akun siswa berhasil tersimpan ke dalam sistem.                         | Akun siswa berhasil didaftarkan dan tersimpan.                                            | Diterima       |
| Data Siswa dan Guru     | Tambah, lihat, ubah, dan hapus data.     | Data berhasil dikelola sesuai aksi yang dilakukan.                     | Data siswa dan guru berhasil dikelola sesuai aksi.                                        | Diterima       |
| Absensi                 | Guru mengisi absensi siswa.              | Data absensi berhasil disimpan.                                        | Data absensi berhasil disimpan dan ditampilkan.                                           | Diterima       |
| Tagihan                 | Admin membuat tagihan.                   | Tagihan berhasil dibuat dan ditampilkan pada akun siswa.               | Tagihan berhasil ditampilkan pada akun siswa.                                             | Diterima       |
| Pembayaran              | Siswa membayar melalui Midtrans Sandbox. | Pembayaran berhasil diproses dan status tagihan berubah menjadi Lunas. | Pembayaran berhasil diproses dan status tagihan berubah menjadi Lunas setelah settlement. | Diterima       |
| Laporan                 | Admin mengekspor laporan PDF.            | File PDF berhasil dihasilkan sesuai periode yang dipilih.              | File laporan PDF berhasil dihasilkan sesuai periode.                                      | Diterima       |

## Summary Pengujian Yang Masih Gagal

Berikut butir uji yang gagal atau belum sesuai. Butir bertanda "Belum diuji" pada pengujian integrasi dan UAT belum termasuk dalam rekapitulasi ini.

**Tabel 25. Ringkasan Pengujian yang Belum Berhasil**

| **Kelas Uji**                  | **Butir Uji**                                                                     | **Kesimpulan**        |
|--------------------------------|-----------------------------------------------------------------------------------|-----------------------|
| PembayaranController (PHPUnit) | Cek status dengan Order ID kosong                                                 | Ditolak               |
| White Box P1                   | Tampilan menunjukkan galat 405 (GET pada rute bayar), bukan 403 dari cekStatus(). | Perlu pengujian ulang |
| White Box P5                   | Status capture dengan fraud accept belum memiliki bukti.                          | Perlu verifikasi      |
| White Box P6                   | Tagihan tampil Belum Lunas, diharapkan Menunggu Pembayaran.                       | Perlu penyesuaian     |
| White Box P7                   | Status tampil Gagal, diharapkan Cancelled.                                        | Perlu penyesuaian     |

# Lampiran

## A. Pengukuran OOMetric

![Laporan PhpMetrics halaman oop.html untuk PembayaranController](gambar/lampiran-a-1.png)

![Laporan PhpMetrics halaman complexity.html untuk PembayaranController](gambar/lampiran-a-2.png)

### 1. Hasil Pengukuran OO Metrics

Berdasarkan laporan PhpMetrics pada halaman oop.html, diperoleh hasil pengukuran sebagai berikut.

| **No.** | **Indikator**                    | **Hasil** |
|---------|----------------------------------|-----------|
| 1       | Jumlah Class                     | 1         |
| 2       | Jumlah Interface                 | 0         |
| 3       | Average LCOM                     | 6         |
| 4       | Logical Lines of Code per Class  | 154       |
| 5       | Logical Lines of Code per Method | 22        |

Class yang dianalisis pada pengukuran ini adalah App\Http\Controllers\PembayaranController.

### 2. Interpretasi Hasil

- **Jumlah Class (1):** Pengukuran dilakukan terhadap satu class.

- **Jumlah Interface (0):** Tidak ditemukan interface pada hasil analisis.

- **Average LCOM (6):** Nilai ini menggambarkan tingkat kurangnya kohesi antar-method. Semakin tinggi nilainya, semakin rendah keterkaitan antar-method di dalam class.

- **Logical Lines of Code per Class (154):** Class yang dianalisis memiliki 154 baris kode logis.

- **Logical Lines of Code per Method (22):** Setiap method rata-rata terdiri atas 22 baris kode logs.

## B. Potongan Kode Method cekStatus()

```php
public function cekStatus($id)
{
    abort_unless(session('role') === 'siswa', 403);

    $pembayaran = Pembayaran::where('idPembayaran', $id)
        ->whereHas('tagihan.siswa', function ($query) {
            $query->where('id_user', Auth::id());
        })
        ->firstOrFail();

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

        // Proses pemeriksaan status Midtrans
        // Validasi nominal
        // Konversi status
        // Update database
        // Menampilkan pesan hasil
    } catch (\Throwable $e) {
        // Penanganan error
    }
}
```

## C. Flowchart Method cekStatus()

![Gambar 12. Flowchart cekStatus() bagian 1 (draf)](gambar/gambar-12.png)

**Gambar 12. Flowchart cekStatus() bagian 1 (draf)**

![Gambar 13. Flowchart cekStatus() bagian 2 (draf)](gambar/gambar-13.png)

**Gambar 13. Flowchart cekStatus() bagian 2 (draf)**

## D. Flowgraph Method cekStatus()

![Gambar 14. Flowgraph cekStatus() (draf)](gambar/gambar-14.png)

**Gambar 14. Flowgraph cekStatus() (draf)**
