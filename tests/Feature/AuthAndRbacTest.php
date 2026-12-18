<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use CreatesBawaraSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();
    }

    public function test_login_page_is_accessible_for_guests(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    public function test_protected_routes_redirect_guests_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('penjualan.index'))->assertRedirect(route('login'));
        $this->get(route('barang.index'))->assertRedirect(route('login'));
        $this->get(route('whatsapp.index'))->assertRedirect(route('login'));
    }

    public function test_kasir_can_access_pos_and_whatsapp_but_is_blocked_from_admin_modules(): void
    {
        $kasir = Pengguna::create([
            'nama' => 'Kasir Test',
            'email' => 'kasir@test.local',
            'kata_sandi' => Hash::make('secret123'),
            'peran' => 'kasir',
            'status_aktif' => true,
        ]);

        $this->actingAs($kasir)->get(route('penjualan.index'))->assertStatus(200);
        $this->actingAs($kasir)->get(route('whatsapp.index'))->assertStatus(200);
        $this->actingAs($kasir)->get(route('pengguna.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($kasir)->get(route('laporan.index'))->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_access_admin_and_operational_modules(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Test',
            'email' => 'admin@test.local',
            'kata_sandi' => Hash::make('secret123'),
            'peran' => 'admin',
            'status_aktif' => true,
        ]);

        $this->actingAs($admin)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('pengguna.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('whatsapp.index'))->assertStatus(200);
    }

    public function test_inactive_user_is_logged_out_by_role_middleware(): void
    {
        $inactive = Pengguna::create([
            'nama' => 'Nonaktif',
            'email' => 'nonaktif@test.local',
            'kata_sandi' => Hash::make('secret123'),
            'peran' => 'kasir',
            'status_aktif' => false,
        ]);

        $this->actingAs($inactive)
            ->get(route('penjualan.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
