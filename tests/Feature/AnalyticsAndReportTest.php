<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Pengguna;
use App\Models\Satuan;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class AnalyticsAndReportTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $admin;
    protected Pengguna $kasir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->admin = Pengguna::create([
            'nama' => 'Admin Laporan',
            'email' => 'admin.laporan@test.local',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status_aktif' => true,
        ]);

        $this->kasir = Pengguna::create([
            'nama' => 'Kasir Laporan',
            'email' => 'kasir.laporan@test.local',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'kasir',
            'status_aktif' => true,
        ]);

        $kategori = KategoriBarang::create(['nama_kategori' => 'Sembako']);
        $satuan = Satuan::create(['nama_satuan' => 'Pcs', 'singkatan' => 'pcs']);

        Barang::create([
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'kode_barang' => 'BRG-RPT-01',
            'nama_barang' => 'Sabun Mandi Batang',
            'harga_beli' => 3000,
            'harga_jual' => 4500,
            'stok_minimum' => 5,
            'stok_saat_ini' => 12,
            'status_aktif' => true,
        ]);
    }

    public function test_role_dashboards_and_business_analytics_pages_render(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($this->kasir)->get(route('dashboard'))->assertStatus(200);

        $this->actingAs($this->admin)->get(route('analisis.terlaris'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('analisis.kedaluwarsa'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('analisis.sering-habis'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('aktivitas.index'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('pengaturan.index'))->assertStatus(200);
    }

    public function test_admin_can_view_and_export_financial_and_inventory_reports(): void
    {
        $this->actingAs($this->admin)
            ->get(route('laporan.index', ['jenis' => 'keuangan_sederhana']))
            ->assertStatus(200);

        $this->actingAs($this->admin)
            ->get(route('laporan.index', ['jenis' => 'stok_saat_ini']))
            ->assertStatus(200)
            ->assertSee('Sabun Mandi Batang');

        $csvResponse = $this->actingAs($this->admin)
            ->get(route('laporan.export.excel', ['jenis' => 'stok_saat_ini']));

        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
    }
}
