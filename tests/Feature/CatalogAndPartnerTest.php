<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Satuan;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class CatalogAndPartnerTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->admin = Pengguna::create([
            'nama' => 'Admin Katalog',
            'email' => 'admin.katalog@test.local',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status_aktif' => true,
        ]);
    }

    public function test_admin_can_create_category_unit_and_product(): void
    {
        $this->actingAs($this->admin)->post(route('kategori.store'), [
            'nama_kategori' => 'Bumbu Dapur',
            'deskripsi' => 'Rempah dan penyedap masakan',
        ])->assertRedirect();

        $this->actingAs($this->admin)->post(route('satuan.store'), [
            'nama_satuan' => 'Kilogram',
            'singkatan' => 'kg',
        ])->assertRedirect();

        $kategori = KategoriBarang::where('nama_kategori', 'Bumbu Dapur')->firstOrFail();
        $satuan = Satuan::where('singkatan', 'kg')->firstOrFail();

        $this->actingAs($this->admin)->post(route('barang.store'), [
            'kode_barang' => 'BRG-TEST-01',
            'nama_barang' => 'Gula Pasir Gulaku 1kg',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga_beli' => 14500,
            'harga_jual' => 17000,
            'stok_minimum' => 5,
            'stok_awal' => 20,
            'status_aktif' => 1,
        ])->assertRedirect();

        $barang = Barang::where('kode_barang', 'BRG-TEST-01')->firstOrFail();
        $this->assertEquals(20.0, (float) $barang->stok_saat_ini);

        $this->actingAs($this->admin)->get(route('barang.index', ['search' => 'Gulaku']))
            ->assertStatus(200)
            ->assertSee('Gula Pasir Gulaku 1kg');
    }

    public function test_admin_can_manage_suppliers_and_customers(): void
    {
        $this->actingAs($this->admin)->post(route('pemasok.store'), [
            'nama_pemasok' => 'CV Sumber Makmur',
            'nomor_telepon' => '081234567801',
            'alamat' => 'Cirebon',
            'email' => 'sales@sumbermakmur.test',
        ])->assertRedirect();

        $this->actingAs($this->admin)->post(route('pelanggan.store'), [
            'nama_pelanggan' => 'Warung Ibu Aminah',
            'nomor_telepon' => '085211223344',
            'alamat' => 'Kesambi, Cirebon',
        ])->assertRedirect();

        $this->assertDatabaseHas('pemasok', ['nama_pemasok' => 'CV Sumber Makmur']);
        $this->assertDatabaseHas('pelanggan', ['nama_pelanggan' => 'Warung Ibu Aminah']);

        $pemasok = Pemasok::where('nama_pemasok', 'CV Sumber Makmur')->firstOrFail();
        $pelanggan = Pelanggan::where('nama_pelanggan', 'Warung Ibu Aminah')->firstOrFail();

        $this->actingAs($this->admin)->get(route('pemasok.show', $pemasok))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('pelanggan.show', $pelanggan))->assertStatus(200);
    }
}
