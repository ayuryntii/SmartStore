<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BatchBarang;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Services\DebtPaymentService;
use App\Services\ForecastService;
use App\Services\PurchaseService;
use App\Services\SalesService;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class InventoryFefoAndSalesTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $admin;
    protected Barang $barang;
    protected Pemasok $pemasok;
    protected Pelanggan $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->admin = $this->createTestUser('admin', 'admin.fefo@test.local');
        $this->pemasok = Pemasok::create(['nama_pemasok' => 'Distributor Utama']);
        $this->pelanggan = Pelanggan::create([
            'nama_pelanggan' => 'Ibu Siti',
            'nomor_telepon' => '08123456789',
        ]);
        $this->barang = $this->createTestProduct([
            'kode_barang' => 'MYK-001',
            'nama_barang' => 'Minyak Goreng 1L',
            'singkatan' => 'btl',
            'nama_satuan' => 'Botol',
            'harga_beli' => 14000,
            'harga_jual' => 17000,
        ]);
    }

    public function test_fefo_depletes_nearest_expiry_batch_first_and_updates_receivable(): void
    {
        app(PurchaseService::class)->createPurchase([
            'pemasok_id' => $this->pemasok->id,
            'status_pembelian' => 'diterima',
            'items' => [
                [
                    'barang_id' => $this->barang->id,
                    'jumlah' => 5,
                    'harga_satuan' => 14000,
                    'kode_batch' => 'BTH-NEAR',
                    'tanggal_kedaluwarsa' => now()->addDays(10)->toDateString(),
                ],
                [
                    'barang_id' => $this->barang->id,
                    'jumlah' => 10,
                    'harga_satuan' => 14000,
                    'kode_batch' => 'BTH-FAR',
                    'tanggal_kedaluwarsa' => now()->addDays(90)->toDateString(),
                ],
            ],
        ], $this->admin->id);

        $this->barang->refresh();
        $this->assertEquals(15.0, (float) $this->barang->stok_saat_ini);

        $penjualan = app(SalesService::class)->createSale([
            'pelanggan_id' => $this->pelanggan->id,
            'status_penjualan' => 'selesai',
            'jumlah_bayar' => 34000,
            'metode_pembayaran' => 'tunai',
            'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah' => 7,
                'harga_satuan' => 17000,
            ]],
        ], $this->admin->id);

        $this->assertEquals(0.0, (float) BatchBarang::where('kode_batch', 'BTH-NEAR')->firstOrFail()->sisa_jumlah);
        $this->assertEquals(8.0, (float) BatchBarang::where('kode_batch', 'BTH-FAR')->firstOrFail()->sisa_jumlah);
        $this->assertEquals(119000.0, $penjualan->total_tagihan);
        $this->assertEquals(85000.0, $penjualan->sisa_tagihan);

        app(DebtPaymentService::class)->payInvoice($penjualan->id, 85000, 'transfer', null, 'Pelunasan', $this->admin->id);
        $penjualan->refresh();

        $this->assertEquals('lunas', $penjualan->status_pembayaran);
        $this->assertEquals(0.0, $penjualan->sisa_tagihan);

        $forecast = app(ForecastService::class)->forecastItem($this->barang->id, 7, 7);
        $this->assertEquals(7.0, $forecast['total_terjual']);
        $this->assertTrue($forecast['has_enough_data']);
    }
}
