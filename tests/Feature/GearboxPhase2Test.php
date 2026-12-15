<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GearboxPhase2Test extends TestCase
{
    /**
     * Test Halaman Publik (Beranda, Katalog, Detail).
     */
    public function test_public_pages_are_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('GEARBOX');

        $response = $this->get('/katalog');
        $response->assertStatus(200);
        $response->assertSee('Katalog Peralatan');

        $equipment = Equipment::first();
        $response = $this->get('/katalog/' . $equipment->id);
        $response->assertStatus(200);
        $response->assertSee($equipment->name);
    }

    /**
     * Test Auth Guest Pages (Login & Register).
     */
    public function test_auth_pages_are_accessible_for_guest(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /**
     * Test Register membuat akun dengan role customer.
     */
    public function test_registration_creates_customer(): void
    {
        $email = 'customer_' . uniqid() . '@gearbox.id';
        $response = $this->post('/register', [
            'name' => 'Customer Baru',
            'email' => $email,
            'phone' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'customer',
        ]);
    }

    /**
     * Test Guest tidak dapat mengakses area customer (redirect ke login).
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/penyewaan-saya');
        $response->assertRedirect('/login');

        $response = $this->get('/profil');
        $response->assertRedirect('/login');
    }

    /**
     * Test Customer dapat mengakses Dashboard, Riwayat, dan Profil.
     */
    public function test_customer_can_access_customer_area(): void
    {
        $customer = User::where('role', 'customer')->first();

        $response = $this->actingAs($customer)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Customer');

        $response = $this->actingAs($customer)->get('/penyewaan-saya');
        $response->assertStatus(200);
        $response->assertSee('Riwayat Penyewaan Saya');

        $response = $this->actingAs($customer)->get('/profil');
        $response->assertStatus(200);
        $response->assertSee('Perbarui Informasi Pribadi');
    }

    /**
     * Test Role Middleware memblokir Admin mengakses area customer dengan status 403.
     */
    public function test_admin_is_forbidden_from_customer_only_routes(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(403);
    }

    /**
     * Test Proses Pengajuan Sewa (POST /sewa/{equipment}) mengurangi stok dan mencatat status pending.
     */
    public function test_rental_booking_submission(): void
    {
        $customer = User::where('role', 'customer')->first();
        $equipment = Equipment::where('stock', '>', 0)->first();
        $initialStock = $equipment->stock;

        $response = $this->actingAs($customer)->post('/sewa/' . $equipment->id, [
            'rental_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+2 days')),
        ]);

        $response->assertRedirect('/penyewaan-saya');
        $this->assertEquals($initialStock - 1, $equipment->fresh()->stock);
        $this->assertDatabaseHas('rentals', [
            'user_id' => $customer->id,
            'equipment_id' => $equipment->id,
            'status' => 'pending',
        ]);
    }
}
