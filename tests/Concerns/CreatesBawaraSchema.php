<?php

namespace Tests\Concerns;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Satuan;
use App\Services\PurchaseService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

trait CreatesBawaraSchema
{
    /**
     * Build the SQLite in-memory schema matching bawara.sql for automated tests.
     */
    protected function setUpBawaraSchema(): void
    {
        $tables = [
            'riwayat_stok_habis', 'riwayat_stok', 'riwayat_aktivitas',
            'detail_rencana_belanja', 'rencana_belanja', 'pembayaran_penjualan',
            'detail_penjualan', 'penjualan', 'batch_barang', 'detail_pembelian',
            'pembelian', 'barang', 'pelanggan', 'pemasok', 'satuan',
            'kategori_barang', 'pengguna',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        $addAuditColumns = function (Blueprint $table, bool $withUpdated = true): void {
            $table->timestamp('dibuat_pada')->nullable();
            if ($withUpdated) {
                $table->timestamp('diperbarui_pada')->nullable();
            }
        };

        $createPartyTable = function (string $name, string $nameColumn, bool $withEmail = false) use ($addAuditColumns): void {
            Schema::create($name, function (Blueprint $table) use ($nameColumn, $withEmail, $addAuditColumns) {
                $table->id();
                $table->string($nameColumn, 150);
                $table->string('nomor_telepon', 20)->nullable();
                $table->text('alamat')->nullable();
                if ($withEmail) {
                    $table->string('email', 150)->nullable();
                }
                $addAuditColumns($table);
            });
        };

        Schema::create('pengguna', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('kata_sandi');
            $table->string('peran', 20)->default('admin');
            $table->boolean('status_aktif')->default(true);
            $addAuditColumns($table);
        });

        Schema::create('kategori_barang', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $addAuditColumns($table);
        });

        Schema::create('satuan', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->string('nama_satuan', 50);
            $table->string('singkatan', 15);
            $addAuditColumns($table, false);
        });

        $createPartyTable('pemasok', 'nama_pemasok', true);
        $createPartyTable('pelanggan', 'nama_pelanggan', false);

        Schema::create('barang', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('kategori_id');
            $table->unsignedBigInteger('satuan_id');
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_beli', 15, 2)->default(0);
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->decimal('stok_minimum', 12, 3)->default(0);
            $table->decimal('stok_saat_ini', 12, 3)->default(0);
            $table->boolean('status_aktif')->default(true);
            $addAuditColumns($table);
        });

        Schema::create('pembelian', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('pemasok_id');
            $table->unsignedBigInteger('pengguna_id');
            $table->string('nomor_faktur', 100)->nullable();
            $table->dateTime('tanggal_pembelian');
            $table->string('status_pembelian', 20)->default('draf');
            $table->decimal('total_pembelian', 15, 2)->default(0);
            $table->text('catatan')->nullable();
            $addAuditColumns($table);
        });

        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pembelian_id');
            $table->unsignedBigInteger('barang_id');
            $table->decimal('jumlah', 12, 3);
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
        });

        Schema::create('batch_barang', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('detail_pembelian_id');
            $table->unsignedBigInteger('barang_id');
            $table->string('kode_batch', 100)->nullable();
            $table->date('tanggal_kedaluwarsa')->nullable();
            $table->decimal('jumlah_diterima', 12, 3);
            $table->decimal('sisa_jumlah', 12, 3);
            $addAuditColumns($table, false);
        });

        Schema::create('penjualan', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id')->nullable();
            $table->unsignedBigInteger('pengguna_id');
            $table->string('nomor_faktur', 100);
            $table->dateTime('tanggal_penjualan');
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('total_bayar', 15, 2)->default(0);
            $table->string('status_penjualan', 20)->default('selesai');
            $table->text('catatan')->nullable();
            $addAuditColumns($table);
        });

        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penjualan_id');
            $table->unsignedBigInteger('barang_id');
            $table->decimal('jumlah', 12, 3);
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('harga_pokok', 15, 2);
            $table->decimal('subtotal', 15, 2);
        });

        Schema::create('pembayaran_penjualan', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('penjualan_id');
            $table->unsignedBigInteger('pengguna_id');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->string('metode_pembayaran', 20)->default('tunai');
            $table->dateTime('tanggal_pembayaran');
            $table->text('catatan')->nullable();
            $addAuditColumns($table, false);
        });

        Schema::create('rencana_belanja', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('pengguna_id');
            $table->date('tanggal_rencana');
            $table->string('status_rencana', 20)->default('draf');
            $table->text('catatan')->nullable();
            $addAuditColumns($table);
        });

        Schema::create('detail_rencana_belanja', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rencana_belanja_id');
            $table->unsignedBigInteger('barang_id');
            $table->decimal('jumlah_dibutuhkan', 12, 3);
            $table->decimal('jumlah_dibeli', 12, 3)->default(0);
            $table->string('status_item', 20)->default('menunggu');
        });

        Schema::create('riwayat_aktivitas', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('pengguna_id')->nullable();
            $table->string('aksi', 100);
            $table->string('nama_tabel', 100)->nullable();
            $table->unsignedBigInteger('data_id')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $addAuditColumns($table, false);
        });

        Schema::create('riwayat_stok', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->unsignedBigInteger('pengguna_id');
            $table->string('jenis_pergerakan', 30);
            $table->decimal('jumlah', 12, 3);
            $table->string('jenis_referensi', 50)->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_pergerakan');
            $addAuditColumns($table, false);
        });

        Schema::create('riwayat_stok_habis', function (Blueprint $table) use ($addAuditColumns) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->dateTime('mulai_habis_pada');
            $table->dateTime('berakhir_pada')->nullable();
            $table->text('catatan')->nullable();
            $addAuditColumns($table, false);
        });
    }

    protected function createTestUser(string $role = 'admin', string $email = 'user@test.local', bool $active = true): Pengguna
    {
        return Pengguna::create([
            'nama' => ucfirst($role) . ' Test',
            'email' => $email,
            'kata_sandi' => Hash::make('password123'),
            'peran' => $role,
            'status_aktif' => $active,
        ]);
    }

    protected function createTestProduct(array $overrides = []): Barang
    {
        $kategori = KategoriBarang::firstOrCreate(['nama_kategori' => $overrides['kategori'] ?? 'Sembako']);
        $satuan = Satuan::firstOrCreate(
            ['singkatan' => $overrides['singkatan'] ?? 'pcs'],
            ['nama_satuan' => $overrides['nama_satuan'] ?? 'Pcs']
        );

        return Barang::create([
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'kode_barang' => $overrides['kode_barang'] ?? 'BRG-001',
            'nama_barang' => $overrides['nama_barang'] ?? 'Produk Uji',
            'harga_beli' => $overrides['harga_beli'] ?? 10000,
            'harga_jual' => $overrides['harga_jual'] ?? 12500,
            'stok_minimum' => $overrides['stok_minimum'] ?? 5,
            'stok_saat_ini' => $overrides['stok_saat_ini'] ?? 0,
            'status_aktif' => true,
        ]);
    }

    protected function receiveTestBatch(
        Barang $barang,
        Pemasok $pemasok,
        Pengguna $user,
        float $qty,
        string $batchCode,
        string $expiryDate
    ): void {
        app(PurchaseService::class)->createPurchase([
            'pemasok_id' => $pemasok->id,
            'status_pembelian' => 'diterima',
            'items' => [[
                'barang_id' => $barang->id,
                'jumlah' => $qty,
                'harga_satuan' => (float) $barang->harga_beli,
                'kode_batch' => $batchCode,
                'tanggal_kedaluwarsa' => $expiryDate,
            ]],
        ], $user->id);
    }
}
