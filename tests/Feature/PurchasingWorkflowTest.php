<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BatchBarang;
use App\Models\Pemasok;
use App\Models\Pembelian;
use App\Models\Pengguna;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class PurchasingWorkflowTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $admin;
    protected Barang $barang;
    protected Pemasok $pemasok;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->admin = $this->createTestUser('admin', 'admin.beli@test.local');
        $this->pemasok = Pemasok::create(['nama_pemasok' => 'Distributor Minuman Jaya']);
        $this->barang = $this->createTestProduct([
            'kategori' => 'Minuman',
            'singkatan' => 'dus',
            'nama_satuan' => 'Dus',
            'kode_barang' => 'MNM-001',
            'nama_barang' => 'Teh Botol Sosro 1 Dus',
            'harga_beli' => 45000,
            'harga_jual' => 55000,
            'stok_minimum' => 3,
        ]);
    }

    public function test_draft_purchase_does_not_add_stock_until_received(): void
    {
        $this->actingAs($this->admin)->post(route('pembelian.store'), [
            'pemasok_id' => $this->pemasok->id,
            'nomor_faktur' => 'PB-DRAFT-001',
            'tanggal_pembelian' => now()->toDateTimeString(),
            'status_pembelian' => 'draf',
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah' => 12,
                'harga_satuan' => 45000,
                'kode_batch' => 'BTH-TEH-01',
                'tanggal_kedaluwarsa' => now()->addMonths(4)->toDateString(),
            ]],
        ])->assertRedirect();

        $pembelian = Pembelian::where('nomor_faktur', 'PB-DRAFT-001')->firstOrFail();
        $this->barang->refresh();

        $this->assertSame('draf', $pembelian->status_pembelian);
        $this->assertEquals(0.0, (float) $this->barang->stok_saat_ini);

        $this->actingAs($this->admin)->post(route('pembelian.receive', $pembelian->id))->assertRedirect();
        $pembelian->refresh();
        $this->barang->refresh();

        $this->assertSame('diterima', $pembelian->status_pembelian);
        $this->assertEquals(12.0, (float) $this->barang->stok_saat_ini);

        $this->receiveTestBatch($this->barang, $this->pemasok, $this->admin, 8, 'BTH-TEH-02', now()->addMonths(4)->toDateString());
        $this->barang->refresh();
        $this->assertEquals(20.0, (float) $this->barang->stok_saat_ini);
        $this->assertEquals(1, BatchBarang::where('kode_batch', 'BTH-TEH-02')->count());
    }
}
