<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PembayaranControllerTest extends TestCase
{
    protected User $admin;
    protected User $siswa;
    protected Siswa $dataSiswa;
    protected Tagihan $tagihan;

    protected function setUp(): void
    {
        parent::setUp();

        // Membuat struktur database SQLite sementara
        $this->buatStrukturDatabase();

        // Membuat akun admin
        $this->admin = User::create([
            'nama' => 'Admin Testing',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        // Membuat akun siswa
        $this->siswa = User::create([
            'nama' => 'Siswa Testing',
            'email' => 'siswa@test.com',
            'password' => Hash::make('password'),
        ]);

        // Membuat data siswa
        $this->dataSiswa = Siswa::create([
            'id_user' => $this->siswa->id,
            'nama' => 'Siswa Testing',
            'alamat' => 'Sumbawa',
            'no_hp' => '08123456789',
        ]);

        // Membuat tagihan siswa
        $this->tagihan = Tagihan::create([
            'idMahasiswa' => $this->dataSiswa->idMahasiswa,
            'bulan' => 'Desember',
            'tahun' => 2026,
            'jumlah' => 150000,
            'status' => 'Belum Lunas',
        ]);
    }

    /**
     * Membuat tabel database testing.
     */
    private function buatStrukturDatabase(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama', 100);
            $table->string('email')->unique();
            $table->string('password');
            $table->string('remember_token')->nullable();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->increments('idMahasiswa');
            $table->unsignedInteger('id_user')->nullable();
            $table->string('nama', 100);
            $table->string('nim', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 15)->nullable();
        });

        Schema::create('tagihan', function (Blueprint $table) {
            $table->increments('idTagihan');
            $table->unsignedInteger('idMahasiswa');
            $table->string('bulan', 20);
            $table->integer('tahun')->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->string('status', 30)->default('Belum Lunas');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('idPembayaran');
            $table->unsignedInteger('idTagihan');
            $table->string('order_id')->nullable()->unique();
            $table->string('customer_email')->nullable();
            $table->dateTime('tanggal')->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->string('status', 30)->default('Pending');
            $table->string('transactionId')->nullable()->unique();
            $table->text('snapToken')->nullable();
            $table->string('paymentGateway')->nullable();
            $table->string('paymentMethod')->nullable();
            $table->dateTime('paidAt')->nullable();
        });
    }

    /**
     * Membuat data pembayaran testing.
     */
    private function buatPembayaran(array $data = []): Pembayaran
    {
        return Pembayaran::create(array_merge([
            'idTagihan' => $this->tagihan->idTagihan,
            'order_id' => 'GBQ-TEST-001',
            'customer_email' => $this->siswa->email,
            'jumlah' => 150000,
            'status' => 'Pending',
            'transactionId' => null,
            'snapToken' => 'SNAP-TEST-TOKEN',
            'paymentGateway' => 'Midtrans',
            'paymentMethod' => null,
        ], $data));
    }

    // ==========================================
    // TEST 1: ADMIN MELIHAT RIWAYAT PEMBAYARAN
    // ==========================================

    public function test_admin_dapat_melihat_riwayat_pembayaran(): void
    {
        $this->buatPembayaran();

        $response = $this->actingAs($this->admin)
            ->withSession(['role' => 'admin'])
            ->get(route('admin.pembayaran.pembayaran'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.pembayaran.pembayaran');
    }

    // ==========================================
    // TEST 2: SISWA DITOLAK MENGAKSES HALAMAN ADMIN
    // ==========================================

    public function test_siswa_tidak_dapat_mengakses_riwayat_admin(): void
    {
        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->get(route('admin.pembayaran.pembayaran'));

        $response->assertStatus(403);
    }

    // ==========================================
    // TEST 3: SISWA DAPAT MEMBUKA TRANSAKSI PENDING
    // ==========================================

    public function test_siswa_dapat_menggunakan_kembali_transaksi_pending(): void
    {
        $pembayaran = $this->buatPembayaran();

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.tagihan.bayar',
                $this->tagihan->idTagihan
            ));

        $response->assertStatus(200);
        $response->assertViewIs('siswa.tagihan.bayar');

        $this->assertDatabaseHas('pembayaran', [
            'idPembayaran' => $pembayaran->idPembayaran,
            'status' => 'Pending',
            'snapToken' => 'SNAP-TEST-TOKEN',
        ]);

        // Tidak membuat transaksi pembayaran baru
        $this->assertDatabaseCount('pembayaran', 1);
    }

    // ==========================================
    // TEST 4: SISWA TIDAK DAPAT MEMBAYAR TAGIHAN
    // MILIK SISWA LAIN
    // ==========================================

    public function test_siswa_tidak_dapat_membayar_tagihan_milik_orang_lain(): void
    {
        $siswaLain = User::create([
            'nama' => 'Siswa Lain',
            'email' => 'lain@test.com',
            'password' => Hash::make('password'),
        ]);

        $dataSiswaLain = Siswa::create([
            'id_user' => $siswaLain->id,
            'nama' => 'Siswa Lain',
            'alamat' => 'Sumbawa',
            'no_hp' => '08111111111',
        ]);

        $tagihanLain = Tagihan::create([
            'idMahasiswa' => $dataSiswaLain->idMahasiswa,
            'bulan' => 'Desember',
            'tahun' => 2026,
            'jumlah' => 150000,
            'status' => 'Belum Lunas',
        ]);

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.tagihan.bayar',
                $tagihanLain->idTagihan
            ));

        $response->assertStatus(404);
    }

    // ==========================================
    // TEST 5: TAGIHAN SUDAH LUNAS
    // ==========================================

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

    // ==========================================
    // TEST 6: NOMINAL TAGIHAN TIDAK VALID
    // ==========================================

    public function test_siswa_ditolak_jika_nominal_tagihan_nol(): void
    {
        $this->tagihan->update([
            'jumlah' => 0,
        ]);

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.tagihan.bayar',
                $this->tagihan->idTagihan
            ));

        $response->assertRedirect(route('siswa.tagihan.index'));
        $response->assertSessionHas('error');
    }

    // ==========================================
    // TEST 7: CEK STATUS PEMBAYARAN YANG SUDAH
    // BERHASIL
    // ==========================================

    public function test_cek_status_pembayaran_yang_sudah_success(): void
    {
        $pembayaran = $this->buatPembayaran([
            'status' => 'Success',
        ]);

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.pembayaran.cekStatus',
                $pembayaran->idPembayaran
            ));

        $response->assertRedirect(route('siswa.tagihan.index'));
        $response->assertSessionHas('success');
    }

    // ==========================================
    // TEST 8: PEMBAYARAN TIDAK DITEMUKAN
    // ==========================================

    public function test_cek_status_pembayaran_yang_tidak_ditemukan(): void
    {
        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.pembayaran.cekStatus',
                99999
            ));

        $response->assertStatus(404);
    }

    // ==========================================
    // TEST 9: CEK STATUS TANPA ORDER ID
    // ==========================================

    public function test_cek_status_gagal_jika_order_id_kosong(): void
    {
        $pembayaran = $this->buatPembayaran([
            'order_id' => null,
            'transactionId' => null,
        ]);

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->post(route(
                'siswa.pembayaran.cekStatus',
                $pembayaran->idPembayaran
            ));

        $response->assertRedirect(route('siswa.tagihan.index'));
        $response->assertSessionHas('silahkan selesaikan pembayaran anda');
    }

    // ==========================================
    // TEST 10: ADMIN MELIHAT DETAIL TRANSAKSI
    // ==========================================

    public function test_admin_dapat_melihat_detail_transaksi(): void
    {
        $pembayaran = $this->buatPembayaran();

        $response = $this->actingAs($this->admin)
            ->withSession(['role' => 'admin'])
            ->get(route(
                'admin.pembayaran.detail',
                $pembayaran->idPembayaran
            ));

        $response->assertStatus(200);
        $response->assertViewIs('admin.pembayaran.detail-transaksi');
    }

    // ==========================================
    // TEST 11: SISWA DITOLAK MELIHAT DETAIL ADMIN
    // ==========================================

    public function test_siswa_tidak_dapat_melihat_detail_transaksi_admin(): void
    {
        $pembayaran = $this->buatPembayaran();

        $response = $this->actingAs($this->siswa)
            ->withSession(['role' => 'siswa'])
            ->get(route(
                'admin.pembayaran.detail',
                $pembayaran->idPembayaran
            ));

        $response->assertStatus(403);
    }

    // ==========================================
    // TEST 12: DETAIL TRANSAKSI TIDAK DITEMUKAN
    // ==========================================

    public function test_detail_transaksi_tidak_ditemukan(): void
    {
        $response = $this->actingAs($this->admin)
            ->withSession(['role' => 'admin'])
            ->get(route(
                'admin.pembayaran.detail',
                99999
            ));

        $response->assertStatus(404);
    }
}
