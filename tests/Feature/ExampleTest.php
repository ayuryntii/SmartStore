<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use CreatesBawaraSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $kategori = KategoriBarang::create([
            'nama_kategori' => 'Sembako',
            'deskripsi' => 'Kebutuhan pokok',
        ]);

        $satuan = Satuan::create([
            'nama_satuan' => 'Kilogram',
            'singkatan' => 'kg',
        ]);

        Barang::create([
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'kode_barang' => 'BRS-001',
            'nama_barang' => 'Beras Ramos 5kg',
            'harga_beli' => 60000,
            'harga_jual' => 68000,
            'stok_minimum' => 5,
            'stok_saat_ini' => 20,
            'status_aktif' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Beras Ramos 5kg');
    }
}
