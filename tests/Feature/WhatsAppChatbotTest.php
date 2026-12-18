<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use Tests\Concerns\CreatesBawaraSchema;
use Tests\TestCase;

class WhatsAppChatbotTest extends TestCase
{
    use CreatesBawaraSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpBawaraSchema();

        $kategori = KategoriBarang::create(['nama_kategori' => 'Sembako']);
        $satuan = Satuan::create(['nama_satuan' => 'Kilogram', 'singkatan' => 'kg']);

        Barang::create([
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'kode_barang' => 'BRS-01',
            'nama_barang' => 'Beras Pandan Wangi',
            'harga_beli' => 13000,
            'harga_jual' => 15500,
            'stok_minimum' => 5,
            'stok_saat_ini' => 25,
            'status_aktif' => true,
        ]);
    }

    public function test_simulate_requires_message_field(): void
    {
        $response = $this->postJson(route('whatsapp.simulate'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_simulate_responds_to_menu_and_stock_queries(): void
    {
        $menuResponse = $this->postJson(route('whatsapp.simulate'), [
            'message' => 'menu',
        ]);

        $menuResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('action_type', 'menu');

        $stockResponse = $this->postJson(route('whatsapp.simulate'), [
            'message' => '!stok beras',
        ]);

        $stockResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertStringContainsString('Beras Pandan Wangi', $stockResponse->json('bot_reply'));
    }

    public function test_simulate_responds_to_bank_account_and_hours_queries(): void
    {
        $rekening = $this->postJson(route('whatsapp.simulate'), ['message' => '!rekening']);
        $rekening->assertStatus(200)->assertJsonPath('success', true);

        $jam = $this->postJson(route('whatsapp.simulate'), ['message' => '!jam']);
        $jam->assertStatus(200)->assertJsonPath('success', true);
    }
}
