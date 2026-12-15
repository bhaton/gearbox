<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Tests\TestCase;

class GearboxPhase3Test extends TestCase
{
    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::where('role', 'admin')->first();
        $this->customer = User::where('role', 'customer')->first();
    }

    /**
     * Test Admin dapat mengakses semua halaman panel admin.
     */
    public function test_admin_can_access_all_admin_pages(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Inventaris');

        $response = $this->actingAs($this->admin)->get('/admin/equipments');
        $response->assertStatus(200);
        $response->assertSee('Koleksi Peralatan Kamera');

        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertStatus(200);
        $response->assertSee('Kategori Peralatan');

        $response = $this->actingAs($this->admin)->get('/admin/penyewaan');
        $response->assertStatus(200);
        $response->assertSee('Manajemen Penyewaan');

        $response = $this->actingAs($this->admin)->get('/admin/laporan');
        $response->assertStatus(200);
        $response->assertSee('Laporan');
    }

    /**
     * Test Customer ditolak (403) jika mencoba mengakses panel admin.
     */
    public function test_customer_cannot_access_admin_panel(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/dashboard');
        $response->assertStatus(403);

        $response = $this->actingAs($this->customer)->get('/admin/equipments');
        $response->assertStatus(403);
    }

    /**
     * Test Admin dapat menambah peralatan baru.
     */
    public function test_admin_can_create_equipment(): void
    {
        $category = Category::first();
        $response = $this->actingAs($this->admin)->post('/admin/equipments', [
            'category_id' => $category->id,
            'name' => 'Lumix S5 II',
            'brand' => 'Panasonic',
            'daily_rate' => 300000,
            'stock' => 5,
            'specifications' => 'Sensor Full Frame 24MP, Phase Hybrid AF',
        ]);

        $response->assertRedirect('/admin/equipments');
        $this->assertDatabaseHas('equipments', [
            'name' => 'Lumix S5 II',
            'brand' => 'Panasonic',
        ]);
    }

    /**
     * Test Admin tidak dapat menghapus peralatan yang memiliki riwayat rental.
     */
    public function test_admin_cannot_delete_equipment_with_rental_history(): void
    {
        $rental = Rental::first();
        $equipment = $rental->equipment;

        $response = $this->actingAs($this->admin)->delete('/admin/equipments/' . $equipment->id);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
        ]);
    }

    /**
     * Test Admin tidak dapat menghapus kategori yang masih memiliki data peralatan.
     */
    public function test_admin_cannot_delete_category_with_equipments(): void
    {
        $category = Category::has('equipments')->first();

        $response = $this->actingAs($this->admin)->delete('/admin/categories/' . $category->id);
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }

    /**
     * Test Admin menyetujui transaksi sewa pending.
     */
    public function test_admin_can_approve_pending_rental(): void
    {
        $equipment = Equipment::first();
        $rental = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rental->id . '/approve');
        $response->assertSessionHas('success');
        $this->assertEquals('approved', $rental->fresh()->status);
    }

    /**
     * Test Admin menolak transaksi sewa pending dan stok unit bertambah 1.
     */
    public function test_admin_can_reject_pending_rental_and_return_stock(): void
    {
        // Buat dummy pending rental untuk pengujian reject
        $equipment = Equipment::first();
        $initialStock = $equipment->stock;

        $rental = Rental::create([
            'user_id' => $this->customer->id,
            'equipment_id' => $equipment->id,
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+1 day')),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->patch('/admin/penyewaan/' . $rental->id . '/reject');
        $response->assertSessionHas('success');
        $this->assertEquals('rejected', $rental->fresh()->status);
        $this->assertEquals($initialStock + 1, $equipment->fresh()->stock);
    }

    /**
     * Test Admin mengonfirmasi pengembalian unit approved dan stok unit bertambah 1.
     */
    public function test_admin_can_confirm_return_and_increment_stock(): void
    {
        $equipment = Equipment::first();
        $initialStock = $equipment->stock;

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
        $this->assertNotNull($rental->fresh()->return_date);
        $this->assertEquals($initialStock + 1, $equipment->fresh()->stock);
    }
}
