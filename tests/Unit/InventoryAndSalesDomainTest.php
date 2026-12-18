<?php

namespace Tests\Unit;

use App\Models\Barang;
use App\Models\BatchBarang;
use App\Models\Penjualan;
use Tests\TestCase;

class InventoryAndSalesDomainTest extends TestCase
{
    public function test_barang_stock_status_attributes(): void
    {
        $aman = new Barang(['stok_saat_ini' => 15, 'stok_minimum' => 5]);
        $menipis = new Barang(['stok_saat_ini' => 5, 'stok_minimum' => 5]);
        $habis = new Barang(['stok_saat_ini' => 0, 'stok_minimum' => 5]);

        $this->assertSame('aman', $aman->status_stok);
        $this->assertSame('Aman', $aman->status_stok_label);
        $this->assertSame('menipis', $menipis->status_stok);
        $this->assertSame('Menipis', $menipis->status_stok_label);
        $this->assertSame('habis', $habis->status_stok);
        $this->assertSame('Habis', $habis->status_stok_label);
    }

    public function test_batch_barang_expiry_status_classification(): void
    {
        $expired = new BatchBarang(['tanggal_kedaluwarsa' => now()->subDay()->toDateString()]);
        $critical = new BatchBarang(['tanggal_kedaluwarsa' => now()->addDays(5)->toDateString()]);
        $warning = new BatchBarang(['tanggal_kedaluwarsa' => now()->addDays(20)->toDateString()]);
        $safe = new BatchBarang(['tanggal_kedaluwarsa' => now()->addDays(60)->toDateString()]);
        $noExpiry = new BatchBarang(['tanggal_kedaluwarsa' => null]);

        $this->assertSame('kedaluwarsa', $expired->status_kedaluwarsa);
        $this->assertSame('kritis', $critical->status_kedaluwarsa);
        $this->assertSame('peringatan', $warning->status_kedaluwarsa);
        $this->assertSame('aman', $safe->status_kedaluwarsa);
        $this->assertSame('tidak_ada', $noExpiry->status_kedaluwarsa);
    }

    public function test_penjualan_payment_and_receivable_calculations(): void
    {
        $paid = new Penjualan([
            'total_harga' => 100000,
            'diskon' => 5000,
            'total_bayar' => 95000,
            'status_penjualan' => 'selesai',
        ]);

        $partial = new Penjualan([
            'total_harga' => 100000,
            'diskon' => 0,
            'total_bayar' => 40000,
            'status_penjualan' => 'selesai',
            'tanggal_jatuh_tempo' => now()->addDays(5)->toDateString(),
        ]);

        $overdue = new Penjualan([
            'total_harga' => 80000,
            'diskon' => 0,
            'total_bayar' => 0,
            'status_penjualan' => 'selesai',
            'tanggal_jatuh_tempo' => now()->subDays(2)->toDateString(),
        ]);

        $this->assertSame(95000.0, $paid->total_tagihan);
        $this->assertSame(0.0, $paid->sisa_tagihan);
        $this->assertSame('lunas', $paid->status_pembayaran);

        $this->assertSame(60000.0, $partial->sisa_tagihan);
        $this->assertSame('dibayar_sebagian', $partial->status_pembayaran);

        $this->assertSame('jatuh_tempo', $overdue->status_pembayaran);
    }
}
