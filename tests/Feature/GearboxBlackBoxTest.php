<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Tests\TestCase;

/**
 * Pengujian Black Box 12 Kebutuhan Fungsional (BLUEPRINT.md)
 * Terdiri dari 12 Kondisi Benar (Valid) + 12 Kondisi Salah (Invalid) = 24 Skenario Pengujian.
 */
class GearboxBlackBoxTest extends TestCase
{
    protected User $admin;
    protected User $customer;
    protected User $budi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::where('role', 'admin')->first();
        $this->customer = User::where('email', 'sultanabdulfatah2005@gmail.com')->first() ?: User::where('role', 'customer')->first();
        $this->budi = User::where('email', 'budi@gmail.com')->first() ?: User::where('role', 'customer')->skip(1)->first();
    }

    // =========================================================================
    // 1. REGISTRASI AKUN
    // =========================================================================

    /**
     * Skenario 1 (Valid): Registrasi akun baru dengan data valid.
     */
    public function test_01_registrasi_akun_valid(): void
    {
        $email = 'customer_' . uniqid() . '@gearbox.id';
        $response = $this->post('/register', [
            'name' => 'Aditya Pratama',
            'email' => $email,
            'phone' => '081234567888',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'customer',
        ]);
        $this->assertTrue(auth()->check());
    }

    /**
     * Skenario 2 (Invalid): Registrasi ditolak jika email sudah terdaftar atau input nama kosong.
     */
    public function test_01_registrasi_akun_invalid_email_duplikat_atau_kosong(): void
    {
        // Email duplikat admin
        $response = $this->post('/register', [
            'name' => 'User Duplikat',
            'email' => 'admingearbox@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');

        // Nama kosong
        $response2 = $this->post('/register', [
            'name' => '',
            'email' => 'unique_' . uniqid() . '@gearbox.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response2->assertSessionHasErrors('name');
    }

    // =========================================================================
    // 2. LOGIN DAN LOGOUT
    // =========================================================================

    /**
     * Skenario 3 (Valid): Login berhasil dengan kredensial valid dan logout berhasil.
     */
    public function test_02_login_dan_logout_valid(): void
    {
        $response = $this->post('/login', [
            'email' => 'admingearbox@gmail.com',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($this->admin);

        // Uji Logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * Skenario 4 (Invalid): Login ditolak dengan password yang salah.
     */
    public function test_02_login_invalid_password_salah(): void
    {
        $response = $this->post('/login', [
            'email' => 'admingearbox@gmail.com',
            'password' => 'kata_sandi_salah_total',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // =========================================================================
    // 3. MELIHAT DASHBOARD CUSTOMER
    // =========================================================================

    /**
     * Skenario 5 (Valid): Customer yang sudah login dapat melihat dashboard customer.
     */
    public function test_03_dashboard_customer_valid_user_login(): void
    {
        $response = $this->actingAs($this->customer)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Customer');
        $response->assertSee('Halo, ' . $this->customer->name);
        $response->assertSee('Total Penyewaan');
    }

    /**
     * Skenario 6 (Invalid): Guest tanpa login dilarang mengakses dashboard customer (redirect ke login).
     */
    public function test_03_dashboard_customer_invalid_guest_diarahkan_ke_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    // =========================================================================
    // 4. MELIHAT KATALOG PERALATAN
    // =========================================================================

    /**
     * Skenario 7 (Valid): Pencarian peralatan yang tersedia di database.
     */
    public function test_04_katalog_peralatan_valid_pencarian_tersedia(): void
    {
        $response = $this->get('/katalog?search=Sony');
        $response->assertStatus(200);
        $response->assertSee('Sony A7 IV');
        $response->assertSee('Tarif Sewa Harian');
    }

    /**
     * Skenario 8 (Invalid): Pencarian kata kunci peralatan yang tidak ada menghasilkan pesan notifikasi.
     */
    public function test_04_katalog_peralatan_invalid_pencarian_tidak_ditemukan(): void
    {
        $response = $this->get('/katalog?search=KameraAntariksaXYZ9999');
        $response->assertStatus(200);
        $response->assertSee('Peralatan Tidak Ditemukan');
    }

    // =========================================================================
    // 5. MELIHAT DETAIL PERALATAN
    // =========================================================================

    /**
     * Skenario 9 (Valid): Detail peralatan berhasil ditampilkan untuk ID yang valid.
     */
    public function test_05_detail_peralatan_valid_id_ditemukan(): void
    {
        $equipment = Equipment::first();
        $response = $this->get('/katalog/' . $equipment->id);
        $response->assertStatus(200);
        $response->assertSee($equipment->name);
        $response->assertSee('Spesifikasi');
    }

    /**
     * Skenario 10 (Invalid): Mengakses detail peralatan dengan ID yang tidak ada mengembalikan 404.
     */
    public function test_05_detail_peralatan_invalid_id_tidak_ditemukan_404(): void
    {
        $response = $this->get('/katalog/999999');
        $response->assertStatus(404);
    }

    // =========================================================================
    // 6. MENGAJUKAN PENYEWAAN
    // =========================================================================

    /**
     * Skenario 11 (Valid): Pengajuan sewa dengan stok tersedia berhasil dan stok unit berkurang 1.
     */
    public function test_06_pengajuan_sewa_valid_stok_tersedia_dan_berkurang(): void
    {
        $equipment = Equipment::where('stock', '>', 0)->first();
        $initialStock = $equipment->stock;

        $response = $this->actingAs($this->customer)->post('/sewa/' . $equipment->id, [
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+2 days')),
        ]);

        $response->assertRedirect('/penyewaan-saya');
        $response->assertSessionHas('success');
        $this->assertEquals($initialStock - 1, $equipment->fresh()->stock);
    }

    /**
     * Skenario 12 (Invalid): Pengajuan sewa ditolak jika stok unit bernilai 0 (habis).
     */
    public function test_06_pengajuan_sewa_invalid_stok_habis_ditolak(): void
    {
        $category = Category::first();
        $outOfStockEq = Equipment::create([
            'category_id' => $category->id,
            'name' => 'Kamera Habis Total ' . uniqid(),
            'brand' => 'Sony',
            'daily_rate' => 150000,
            'stock' => 0,
        ]);

        $response = $this->actingAs($this->customer)->post('/sewa/' . $outOfStockEq->id, [
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, $outOfStockEq->fresh()->stock);
    }

    // =========================================================================
    // 7. MELIHAT RIWAYAT PENYEWAAN
    // =========================================================================

    /**
     * Skenario 13 (Valid): Customer dapat melihat seluruh riwayat sewa miliknya sendiri.
     */
    public function test_07_riwayat_penyewaan_valid_melihat_riwayat_sendiri(): void
    {
        $equipment = Equipment::first();
        $rental = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->customer)->get('/penyewaan-saya');
        $response->assertStatus(200);
        $response->assertSee('#GB-' . str_pad($rental->id, 4, '0', STR_PAD_LEFT));
    }

    /**
     * Skenario 14 (Invalid / Isolasi Data): Customer tidak dapat melihat transaksi sewa milik customer lain.
     */
    public function test_07_riwayat_penyewaan_invalid_isolasi_data_customer_lain(): void
    {
        $equipment = Equipment::first();
        $uniqueCustomer = User::create([
            'name' => 'User Rahasia ' . uniqid(),
            'email' => 'secret_' . uniqid() . '@gearbox.id',
            'password' => bcrypt('12345678'),
            'role' => 'customer',
        ]);

        $rentalSecret = Rental::create([
            'user_id' => $uniqueCustomer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => '2026-05-01',
            'due_date' => '2026-05-05',
            'status' => 'pending',
        ]);

        $codeSecret = '#GB-' . str_pad($rentalSecret->id, 4, '0', STR_PAD_LEFT);

        // Customer A login dan memastikan kode transaksi milik User Rahasia tidak tampil
        $response = $this->actingAs($this->customer)->get('/penyewaan-saya');
        $response->assertStatus(200);
        $response->assertDontSee($codeSecret);
    }

    // =========================================================================
    // 8. MENGELOLA DATA PERALATAN (ADMIN)
    // =========================================================================

    /**
     * Skenario 15 (Valid): Admin berhasil menambah dan mengedit peralatan kamera.
     */
    public function test_08_kelola_peralatan_valid_admin_tambah_dan_edit(): void
    {
        $category = Category::first();
        $name = 'Nikon Z8 Body ' . uniqid();

        // Tambah
        $response = $this->actingAs($this->admin)->post('/admin/equipments', [
            'category_id' => $category->id,
            'name' => $name,
            'brand' => 'Nikon',
            'daily_rate' => 450000,
            'stock' => 4,
            'specifications' => 'Sensor 45.7MP 8K 60p RAW',
        ]);

        $response->assertRedirect('/admin/equipments');
        $this->assertDatabaseHas('equipments', ['name' => $name]);

        $equipment = Equipment::where('name', $name)->first();

        // Edit
        $responseEdit = $this->actingAs($this->admin)->put('/admin/equipments/' . $equipment->id, [
            'category_id' => $category->id,
            'name' => $name . ' Updated',
            'brand' => 'Nikon',
            'daily_rate' => 480000,
            'stock' => 5,
        ]);

        $responseEdit->assertRedirect('/admin/equipments');
        $this->assertDatabaseHas('equipments', ['name' => $name . ' Updated']);
    }

    /**
     * Skenario 16 (Invalid): Tambah peralatan ditolak jika input wajib kosong atau stok negatif.
     */
    public function test_08_kelola_peralatan_invalid_input_kosong_atau_stok_negatif(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/equipments', [
            'category_id' => '',
            'name' => '',
            'brand' => '',
            'daily_rate' => -50000,
            'stock' => -10,
        ]);

        $response->assertSessionHasErrors(['category_id', 'name', 'brand', 'daily_rate', 'stock']);
    }

    // =========================================================================
    // 9. MENGELOLA KATEGORI PERALATAN (ADMIN)
    // =========================================================================

    /**
     * Skenario 17 (Valid): Admin menambah kategori baru dan menghapus kategori yang kosong (0 peralatan).
     */
    public function test_09_kelola_kategori_valid_tambah_dan_hapus_kategori_kosong(): void
    {
        $catName = 'Drone Stabilizer ' . uniqid();
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => $catName,
            'description' => 'Peralatan drone dan stabilizer kamera udara.',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['name' => $catName]);

        $category = Category::where('name', $catName)->first();

        // Hapus kategori kosong
        $delResponse = $this->actingAs($this->admin)->delete('/admin/categories/' . $category->id);
        $delResponse->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /**
     * Skenario 18 (Invalid): Hapus kategori ditolak jika masih menampung data peralatan kamera.
     */
    public function test_09_kelola_kategori_invalid_hapus_kategori_berisi_peralatan_ditolak(): void
    {
        $catWithEquip = Category::has('equipments')->first();

        $response = $this->actingAs($this->admin)->delete('/admin/categories/' . $catWithEquip->id);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $catWithEquip->id]);
    }

    // =========================================================================
    // 10. MENYETUJUI / MENOLAK PENYEWAAN (ADMIN)
    // =========================================================================

    /**
     * Skenario 19 (Valid): Admin menyetujui transaksi pending dan menolak transaksi pending (+1 stok).
     */
    public function test_10_approval_penyewaan_valid_approve_dan_reject_pending(): void
    {
        $equipment = Equipment::first();

        // Uji Setujui
        $p1 = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $resp1 = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $p1->id . '/approve');
        $resp1->assertSessionHas('success');
        $this->assertEquals('approved', $p1->fresh()->status);

        // Uji Tolak & Kembalikan Stok
        $stockBefore = $equipment->stock;
        $p2 = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $resp2 = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $p2->id . '/reject');
        $resp2->assertSessionHas('success');
        $this->assertEquals('rejected', $p2->fresh()->status);
        $this->assertEquals($stockBefore + 1, $equipment->fresh()->stock);
    }

    /**
     * Skenario 20 (Invalid): Aksi approval/reject ditolak jika status transaksi bukan 'pending'.
     */
    public function test_10_approval_penyewaan_invalid_aksi_pada_status_non_pending(): void
    {
        $equipment = Equipment::first();
        $rApproved = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'approved',
        ]);

        // Mencoba approve transaksi yang sudah approved
        $resp1 = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rApproved->id . '/approve');
        $resp1->assertSessionHas('error');

        // Mencoba reject transaksi yang sudah approved
        $resp2 = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rApproved->id . '/reject');
        $resp2->assertSessionHas('error');
    }

    // =========================================================================
    // 11. MENGONFIRMASI PENGEMBALIAN (ADMIN)
    // =========================================================================

    /**
     * Skenario 21 (Valid): Konfirmasi pengembalian transaksi approved berhasil dan stok unit bertambah 1.
     */
    public function test_11_konfirmasi_pengembalian_valid_status_approved_stok_bertambah(): void
    {
        $equipment = Equipment::first();
        $stockBefore = $equipment->stock;

        $rental = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+2 days')),
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rental->id . '/return');
        $response->assertSessionHas('success');
        $this->assertEquals('returned', $rental->fresh()->status);
        $this->assertEquals(date('Y-m-d'), $rental->fresh()->return_date->format('Y-m-d'));
        $this->assertEquals($stockBefore + 1, $equipment->fresh()->stock);
    }

    /**
     * Skenario 22 (Invalid): Konfirmasi pengembalian ditolak jika transaksi masih berstatus pending.
     */
    public function test_11_konfirmasi_pengembalian_invalid_pada_status_pending_ditolak(): void
    {
        $equipment = Equipment::first();
        $rentalPending = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rentalPending->id . '/return');
        $response->assertSessionHas('error');
        $this->assertEquals('pending', $rentalPending->fresh()->status);
        $this->assertNull($rentalPending->fresh()->return_date);
    }

    // =========================================================================
    // 12. MELIHAT LAPORAN & PEMBATASAN HAK AKSES
    // =========================================================================

    /**
     * Skenario 23 (Valid): Admin dapat melihat laporan penyewaan dengan filter tanggal valid.
     */
    public function test_12_laporan_dan_hak_akses_valid_filter_tanggal(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/laporan?start_date=2026-01-01&end_date=2026-12-31');
        $response->assertStatus(200);
        $response->assertSee('Laporan Rekapitulasi Penyewaan');
        $response->assertSee('Total Omzet Valid');
    }

    /**
     * Skenario 24 (Invalid): Pembatasan akses, customer dilarang keras mengakses panel admin (403 Forbidden).
     */
    public function test_12_laporan_dan_hak_akses_invalid_customer_dilarang_akses_admin_403(): void
    {
        // Customer mencoba akses Dashboard Admin
        $resp1 = $this->actingAs($this->customer)->get('/admin/dashboard');
        $resp1->assertStatus(403);

        // Customer mencoba akses Laporan Penyewaan
        $resp2 = $this->actingAs($this->customer)->get('/admin/laporan');
        $resp2->assertStatus(403);

        // Customer mencoba akses Manajemen Peralatan
        $resp3 = $this->actingAs($this->customer)->get('/admin/equipments');
        $resp3->assertStatus(403);
    }
}
