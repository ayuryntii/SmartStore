<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailRencanaBelanja;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\RencanaBelanja;
use App\Services\SalesService;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class ForecastingAndShoppingPlanTest extends TestCase
{
    use CreatesBawaraSchema;

    protected Pengguna $admin;
    protected Barang $barang;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $this->admin = $this->createTestUser('admin', 'admin.rencana@test.local');
        $pemasok = Pemasok::create(['nama_pemasok' => 'Grosir Beras']);
        $this->barang = $this->createTestProduct([
            'singkatan' => 'kg',
            'nama_satuan' => 'Kilogram',
            'kode_barang' => 'BRS-009',
            'nama_barang' => 'Beras Premium 5kg',
            'harga_beli' => 65000,
            'harga_jual' => 74000,
            'stok_minimum' => 8,
        ]);

        $this->receiveTestBatch($this->barang, $pemasok, $this->admin, 20, 'BTH-BRS-09', now()->addMonths(8)->toDateString());

        app(SalesService::class)->createSale([
            'status_penjualan' => 'selesai',
            'jumlah_bayar' => 1110000,
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah' => 15,
                'harga_satuan' => 74000,
            ]],
        ], $this->admin->id);
    }

    public function test_admin_can_view_forecast_and_manage_shopping_plan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('analisis.prediksi', ['history_days' => 30, 'planning_days' => 7]))
            ->assertStatus(200)
            ->assertSee('Beras Premium 5kg');

        $this->actingAs($this->admin)->post(route('rencana-belanja.store'), [
            'tanggal_rencana' => now()->toDateString(),
            'status_rencana' => 'draf',
            'catatan' => 'Restok mingguan',
            'items' => [[
                'barang_id' => $this->barang->id,
                'jumlah_dibutuhkan' => 15,
            ]],
        ])->assertRedirect();

        $plan = RencanaBelanja::firstOrFail();
        $detail = DetailRencanaBelanja::where('rencana_belanja_id', $plan->id)->firstOrFail();

        $this->actingAs($this->admin)->patch(route('rencana-belanja.update-item', $detail->id), [
            'status_item' => 'dibeli',
            'jumlah_dibeli' => 15,
        ])->assertRedirect();

        $this->actingAs($this->admin)->patch(route('rencana-belanja.update-status', $plan->id), [
            'status_rencana' => 'selesai',
        ])->assertRedirect();

        $detail->refresh();
        $plan->refresh();

        $this->assertSame('dibeli', $detail->status_item);
        $this->assertSame('selesai', $plan->status_rencana);
    }
}
