<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Penjualan;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class PosCheckoutAndPiutangTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $kasir;
    protected Barang $barang;
    protected Pelanggan $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->kasir = $this->createTestUser('kasir', 'kasir.pos@test.local');
        $pemasok = Pemasok::create(['nama_pemasok' => 'Grosir Pangan']);
        $this->pelanggan = Pelanggan::create([
            'nama_pelanggan' => 'Pak Budi',
            'nomor_telepon' => '081398765432',
        ]);
        $this->barang = $this->createTestProduct([
            'kategori' => 'Makanan',
            'singkatan' => 'bks',
            'nama_satuan' => 'Bungkus',
            'kode_barang' => 'MIE-001',
            'nama_barang' => 'Mie Instan Goreng',
            'harga_beli' => 2800,
            'harga_jual' => 3500,
            'stok_minimum' => 10,
        ]);

        $this->receiveTestBatch($this->barang, $pemasok, $this->kasir, 40, 'BTH-MIE-01', now()->addMonths(6)->toDateString());
    }

    public function test_kasir_can_checkout_credit_sale_pay_installment_and_print_receipt(): void
    {
        $this->actingAs($this->kasir)->post(route('penjualan.store'), [
            'nomor_faktur' => 'PJ-CREDIT-001',
            'pelanggan_id' => $this->pelanggan->id,
            'tanggal_penjualan' => now()->toDateTimeString(),
            'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
            'diskon' => 0,
            'jumlah_bayar' => 10000,
            'metode_pembayaran' => 'tunai',
            'status_penjualan' => 'selesai',
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah' => 10,
                'harga_satuan' => 3500,
            ]],
        ])->assertRedirect();

        $penjualan = Penjualan::where('nomor_faktur', 'PJ-CREDIT-001')->firstOrFail();
        $this->barang->refresh();

        $this->assertEquals(30.0, (float) $this->barang->stok_saat_ini);
        $this->assertEquals(25000.0, $penjualan->sisa_tagihan);
        $this->assertSame('dibayar_sebagian', $penjualan->status_pembayaran);

        $this->actingAs($this->kasir)->get(route('penjualan.print', $penjualan->id))->assertStatus(200);
        $this->actingAs($this->kasir)->get(route('piutang.index'))->assertStatus(200);

        $this->actingAs($this->kasir)->post(route('piutang.bayar'), [
            'penjualan_id' => $penjualan->id,
            'jumlah_bayar' => 25000,
            'metode_pembayaran' => 'qris',
            'tanggal_pembayaran' => now()->toDateTimeString(),
        ])->assertRedirect();

        $penjualan->refresh();
        $this->assertSame('lunas', $penjualan->status_pembayaran);
    }

    public function test_cancelling_sale_restores_stock(): void
    {
        $this->actingAs($this->kasir)->post(route('penjualan.store'), [
            'nomor_faktur' => 'PJ-CANCEL-001',
            'tanggal_penjualan' => now()->toDateTimeString(),
            'diskon' => 0,
            'jumlah_bayar' => 17500,
            'metode_pembayaran' => 'tunai',
            'status_penjualan' => 'selesai',
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah' => 5,
                'harga_satuan' => 3500,
            ]],
        ])->assertRedirect();

        $penjualan = Penjualan::where('nomor_faktur', 'PJ-CANCEL-001')->firstOrFail();
        $this->barang->refresh();
        $this->assertEquals(35.0, (float) $this->barang->stok_saat_ini);

        $this->actingAs($this->kasir)->post(route('penjualan.cancel', $penjualan->id), [
            'alasan' => 'Pelanggan membatalkan pesanan',
        ])->assertRedirect();

        $penjualan->refresh();
        $this->barang->refresh();

        $this->assertSame('dibatalkan', $penjualan->status_penjualan);
        $this->assertEquals(40.0, (float) $this->barang->stok_saat_ini);
    }
}
