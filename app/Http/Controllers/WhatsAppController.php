<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    /**
     * Nomor resmi WhatsApp Business Warung
     */
    const WA_NUMBER_RAW = '082125198230';
    const WA_NUMBER_INTL = '6282125198230';

    /**
     * Tampilkan halaman pusat WhatsApp Business & Chatbot Warung
     */
    public function index(Request $request)
    {
        $waNumber = self::WA_NUMBER_INTL;
        $waNumberDisplay = '+62 821-2519-8230';

        // Data Piutang untuk generator pesan tagihan
        $allSales = Penjualan::with(['pelanggan', 'detailPenjualan.barang'])
            ->where('status_penjualan', 'selesai')
            ->whereNotNull('pelanggan_id')
            ->orderBy('tanggal_penjualan', 'desc')
            ->get();

        $unpaidSales = $allSales->filter(fn($s) => $s->sisa_tagihan > 0.001)->values();

        // Data Pelanggan yang memiliki piutang
        $pelangganBerutang = Pelanggan::all()->filter(fn($p) => $p->total_piutang > 0.001)->values();

        // Data Barang untuk broadcast promo / stok menipis
        $barangPromo = Barang::with(['kategori', 'satuan'])
            ->where('status_aktif', true)
            ->where('stok_saat_ini', '>', 0)
            ->orderBy('stok_saat_ini', 'asc')
            ->take(8)
            ->get();

        // Data Transaksi Terakhir untuk Struk Digital
        $recentSales = Penjualan::with(['pelanggan', 'detailPenjualan.barang'])
            ->where('status_penjualan', 'selesai')
            ->orderBy('tanggal_penjualan', 'desc')
            ->take(10)
            ->get();

        // Statistik Cepat
        $stats = [
            'total_pelanggan_piutang' => $pelangganBerutang->count(),
            'total_nominal_piutang' => $unpaidSales->sum('sisa_tagihan'),
            'total_barang_katalog' => Barang::where('status_aktif', true)->count(),
            'total_jatuh_tempo' => $unpaidSales->where('status_pembayaran', 'jatuh_tempo')->count(),
        ];

        return view('whatsapp.index', compact(
            'waNumber',
            'waNumberDisplay',
            'unpaidSales',
            'pelangganBerutang',
            'barangPromo',
            'recentSales',
            'stats'
        ));
    }

    /**
     * Endpoint simulasi chatbot (merespons pesan otomatis layaknya bot WA)
     */
    public function simulate(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $input = trim($request->input('message'));
        $response = $this->processChatbotMessage($input);

        return response()->json([
            'success' => true,
            'user_message' => $request->input('message'),
            'bot_reply' => $response['text'],
            'action_type' => $response['type'],
            'direct_wa_url' => 'https://wa.me/' . self::WA_NUMBER_INTL . '?text=' . urlencode($request->input('message')),
        ]);
    }

    /**
     * Logika respon percakapan cerdas Chatbot WhatsApp Warung
     */
    private function processChatbotMessage(string $rawMsg): array
    {
        $msg = trim(strtolower($rawMsg));
        // Remove punctuation for clean matching
        $cleanMsg = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $msg);
        $cleanMsg = trim(preg_replace('/\s+/', ' ', $cleanMsg));

        // 1. Salam, Bantuan, & Menu Utama
        if ($cleanMsg === 'menu' || $cleanMsg === 'bantuan' || $cleanMsg === 'info' || $cleanMsg === 'start' ||
            in_array($cleanMsg, ['halo', 'hai', 'hi', 'assalamualaikum', 'salam', 'permisi', 'p']) ||
            str_contains($cleanMsg, 'mau tanya') || str_contains($cleanMsg, 'bisa bantu') || str_contains($cleanMsg, 'selamat pagi') ||
            str_contains($cleanMsg, 'selamat siang') || str_contains($cleanMsg, 'selamat sore') || str_contains($cleanMsg, 'selamat malam')) {
            
            $text = "🏪 *SELAMAT DATANG DI CHATBOT WA WARUNG RESMI*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Nomor WhatsApp: *" . self::WA_NUMBER_RAW . "*\n\n"
                  . "Halo! Kami asisten virtual toko siap menjawab pertanyaan Anda secara otomatis. Anda bisa langsung bertanya bahasa bebas seperti:\n\n"
                  . "📦 *Tanya Stok & Harga:*\n"
                  . "_Contoh: \"apakah beras ramos ready?\", \"harga minyak bimoli berapa?\", \"ada mie sedaap?\"_\n\n"
                  . "💰 *Cek Tagihan / Utang:*\n"
                  . "_Contoh: \"cek utang Ibu Siti\", \"tagihan saya atas nama Budi\"_\n\n"
                  . "🎁 *Info Promo Hari Ini:*\n"
                  . "_Ketik: \"promo\" atau \"diskon hari ini\"_\n\n"
                  . "💳 *Rekening Pembayaran:*\n"
                  . "_Ketik: \"rekening\" atau \"cara transfer\"_\n\n"
                  . "🕒 *Jam Buka & Lokasi:*\n"
                  . "_Ketik: \"jam buka\" atau \"alamat warung\"_\n\n"
                  . "👤 *Hubungi Pemilik:*\n"
                  . "_Ketik: \"admin\" atau \"hubungi pemilik\"_\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Ketik pertanyaan Anda sekarang:";
            return ['type' => 'menu', 'text' => $text];
        }

        // 2. Info Rekening & Pembayaran
        if (str_contains($cleanMsg, 'rekening') || str_contains($cleanMsg, 'no rek') || str_contains($cleanMsg, 'transfer') || 
            str_contains($cleanMsg, 'qris') || str_contains($cleanMsg, 'bca') || str_contains($cleanMsg, 'bri') || 
            str_contains($cleanMsg, 'mandiri') || str_contains($cleanMsg, 'dana') || str_contains($cleanMsg, 'gopay') || 
            str_contains($cleanMsg, 'ovo') || str_contains($cleanMsg, 'cara bayar')) {
            $text = "💳 *REKENING PEMBAYARAN RESMI WARUNG*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Untuk pembayaran transaksi belanja atau pelunasan utang, silakan transfer ke:\n\n"
                  . "🏦 *Bank BCA*\n"
                  . "No. Rek: `123-456-7890`\n"
                  . "A.n: *Ayu Rianti (Warung Sembako)*\n\n"
                  . "🏦 *Bank BRI*\n"
                  . "No. Rek: `0123-01-098765-50-1`\n"
                  . "A.n: *Ayu Rianti*\n\n"
                  . "📱 *E-Wallet / QRIS*\n"
                  . "GOPAY / DANA / OVO: *" . self::WA_NUMBER_RAW . "*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Setelah transfer, kirimkan bukti transfer ke WhatsApp ini (*" . self::WA_NUMBER_RAW . "*). Kasir akan langsung memproses pelunasan! 🙏";
            return ['type' => 'rekening', 'text' => $text];
        }

        // 3. Jam Buka & Lokasi Warung
        if (str_contains($cleanMsg, 'jam') || str_contains($cleanMsg, 'buka') || str_contains($cleanMsg, 'tutup') || 
            str_contains($cleanMsg, 'lokasi') || str_contains($cleanMsg, 'alamat') || str_contains($cleanMsg, 'dimana') || 
            str_contains($cleanMsg, 'patokan') || str_contains($cleanMsg, 'tempat')) {
            $text = "🕒 *JAM OPERASIONAL & LOKASI TOKO*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "⏰ *Jadwal Buka:*\n"
                  . "• Senin - Sabtu : *06.30 - 21.00 WIB*\n"
                  . "• Minggu / Libur: *07.00 - 20.00 WIB*\n\n"
                  . "📍 *Alamat Toko:*\n"
                  . "Jl. Perjuangan No. 45, Cirebon, Jawa Barat\n"
                  . "_(Hanya 2 menit dari Kampus Universitas Muhammadiyah Cirebon - UMC)_\n\n"
                  . "📞 *Layanan WhatsApp:* *" . self::WA_NUMBER_RAW . "*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Kami siap melayani kebutuhan sembako dan belanja dapur harian Anda!";
            return ['type' => 'jam_lokasi', 'text' => $text];
        }

        // 4. Promo & Diskon Hari Ini
        if (str_contains($cleanMsg, 'promo') || str_contains($cleanMsg, 'diskon') || str_contains($cleanMsg, 'hemat') || 
            str_contains($cleanMsg, 'murah') || str_contains($cleanMsg, 'cuci gudang') || str_contains($cleanMsg, 'spesial')) {
            $promos = Barang::with(['satuan', 'kategori'])
                ->where('status_aktif', true)
                ->where('stok_saat_ini', '>', 0)
                ->inRandomOrder()
                ->take(4)
                ->get();

            $text = "🎁 *PROMO & REKOMENDASI SEMBAKO HARI INI*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Dapatkan harga terbaik untuk belanja dapur hemat hari ini:\n\n";

            foreach ($promos as $p) {
                $satuan = $p->satuan?->nama_satuan ?? 'pcs';
                $text .= "🌟 *{$p->nama_barang}*\n"
                       . "   Harga: *Rp " . number_format($p->harga_jual, 0, ',', '.') . "* / {$satuan}\n"
                       . "   Status: 🟢 Ready Stock (" . (int)$p->stok_saat_ini . " {$satuan})\n\n";
            }

            $text .= "━━━━━━━━━━━━━━━━━━━━━━━\n"
                   . "Kunjungi warung kami sekarang atau balas chat ini untuk pesan antar!";
            return ['type' => 'promo', 'text' => $text];
        }

        // 5. Cek Tagihan / Piutang Pelanggan
        if (str_contains($cleanMsg, 'tagihan') || str_contains($cleanMsg, 'utang') || str_contains($cleanMsg, 'kasbon') || 
            str_contains($cleanMsg, 'piutang') || str_contains($cleanMsg, 'bon') || str_contains($cleanMsg, 'cicilan') ||
            str_contains($cleanMsg, 'sisa bayar') || str_contains($cleanMsg, 'hutang')) {
            
            // Extract potential customer name
            $wordsToRemove = ['cek', 'tagihan', 'utang', 'kasbon', 'piutang', 'bon', 'cicilan', 'saya', 'atas', 'nama', 'berapa', 'apakah', 'ada', 'sisa', 'hutang', 'tolong', 'ya', 'kah', 'sih', 'dong', 'nih', 'tuh', 'kan', 'info'];
            $keyword = trim(str_replace($wordsToRemove, '', $cleanMsg));

            if (empty($keyword)) {
                return [
                    'type' => 'tagihan_prompt',
                    'text' => "💰 *CEK BUKU UTANG & KASBON PELANGGAN*\n\n"
                            . "Mohon sebutkan nama Anda untuk mengecek riwayat tagihan.\n"
                            . "Contoh ketik: _\"cek utang Siti\"_ atau _\"tagihan atas nama Budi\"_"
                ];
            }

            $pelanggan = Pelanggan::with(['penjualan' => function ($q) {
                $q->where('status_penjualan', 'selesai')
                  ->orderBy('tanggal_penjualan', 'desc');
            }])->where('nama_pelanggan', 'like', "%{$keyword}%")->first();

            if (!$pelanggan) {
                return [
                    'type' => 'tagihan_not_found',
                    'text' => "ℹ️ *DATA TIDAK DITEMUKAN*\n\n"
                            . "Nama *\"{$keyword}\"* tidak ditemukan di buku piutang pelanggan atau Anda tidak memiliki tagihan aktif saat ini. Alhamdulillah, catatan Anda bersih! 😊"
                ];
            }

            $unpaidSales = $pelanggan->penjualan->filter(fn($pj) => $pj->sisa_tagihan > 0.001);
            $totalSisa = $unpaidSales->sum('sisa_tagihan');

            if ($totalSisa <= 0) {
                return [
                    'type' => 'tagihan_lunas',
                    'text' => "✅ *TAGIHAN LUNAS*\n\nHalo *{$pelanggan->nama_pelanggan}*,\nCatatan belanja Anda berstatus *LUNAS*. Tidak ada tagihan tertunggak. Terima kasih atas kepercayaan Anda berbelanja di warung kami!"
                ];
            }

            $text = "📋 *RINCIAN BUKU UTANG PELANGGAN*\n"
                  . "Pelanggan: *{$pelanggan->nama_pelanggan}*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n";

            foreach ($unpaidSales as $pj) {
                $tempo = $pj->tanggal_jatuh_tempo ? $pj->tanggal_jatuh_tempo->format('d/m/Y') : '-';
                $status = $pj->status_pembayaran === 'jatuh_tempo' ? '⚠️ LEWAT TEMPO' : '⏳ Aktif';
                $text .= "\n• Faktur: *{$pj->nomor_faktur}*\n"
                       . "  Sisa: *Rp " . number_format($pj->sisa_tagihan, 0, ',', '.') . "*\n"
                       . "  Jatuh Tempo: {$tempo} ({$status})\n";
            }

            $text .= "\n━━━━━━━━━━━━━━━━━━━━━━━\n"
                   . "Total Harus Dibayar: *Rp " . number_format($totalSisa, 0, ',', '.') . "*\n\n"
                   . "Pembayaran dapat dicicil langsung di kasir warung atau transfer (ketik `rekening` untuk info transfer BCA/BRI). Terima kasih! 🙏";

            return ['type' => 'tagihan_found', 'text' => $text];
        }

        // 6. Hubungi Admin / Pemilik
        if (str_contains($cleanMsg, 'admin') || str_contains($cleanMsg, 'pemilik') || str_contains($cleanMsg, 'owner') || 
            str_contains($cleanMsg, 'kasir') || str_contains($cleanMsg, 'hubungi') || str_contains($cleanMsg, 'kontak') || 
            str_contains($cleanMsg, 'telepon') || str_contains($cleanMsg, 'nomor hp')) {
            $text = "👤 *KONTAK PENGELOLA & PEMILIK WARUNG*\n"
                  . "━━━━━━━━━━━━━━━━━━━━━━━\n"
                  . "Pemilik: *Ayu Rianti*\n"
                  . "Layanan WhatsApp: *" . self::WA_NUMBER_RAW . "*\n"
                  . "Status: Online (Siap Melayani Pesanan)\n\n"
                  . "Silakan langsung tuliskan pesanan atau keperluan Anda di ruang chat ini. Kami akan membalas secepat mungkin!";
            return ['type' => 'admin', 'text' => $text];
        }

        // 7. Cek Stok Barang & Harga (Natural Language Query Parsing)
        // Clean stopwords from user query to find the product name
        $stopWords = [
            'apakah', 'ada', 'gak', 'nggak', 'tidak', 'ya', 'stok', 'harga', 'berapa', 'dong', 
            'min', 'kak', 'gan', 'mas', 'mbak', 'tolong', 'cek', 'barang', 'produk', 'ready', 
            'masih', 'punya', 'tersedia', 'jual', 'mau', 'beli', 'katalog', 'info', 'cari', 'pesan'
        ];
        
        $tokens = explode(' ', $cleanMsg);
        $productTokens = array_filter($tokens, fn($w) => !in_array($w, $stopWords) && strlen($w) > 1);
        $searchKeyword = trim(implode(' ', $productTokens));

        // If after cleaning we have a search keyword OR user explicitly asked about stock/price
        $hasStockIntent = str_contains($cleanMsg, 'stok') || str_contains($cleanMsg, 'harga') || 
                          str_contains($cleanMsg, 'ready') || str_contains($cleanMsg, 'ada') || 
                          str_contains($cleanMsg, 'beli') || str_contains($cleanMsg, 'jual') ||
                          str_contains($cleanMsg, 'berapa') || !empty($searchKeyword);

        if ($hasStockIntent && !empty($searchKeyword)) {
            $items = Barang::with(['kategori', 'satuan'])
                ->where('status_aktif', true)
                ->where(function ($q) use ($searchKeyword, $productTokens) {
                    $q->where('nama_barang', 'like', "%{$searchKeyword}%")
                      ->orWhere('kode_barang', 'like', "%{$searchKeyword}%");
                    foreach ($productTokens as $tok) {
                        $q->orWhere('nama_barang', 'like', "%{$tok}%");
                    }
                })
                ->take(6)
                ->get();

            if ($items->isNotEmpty()) {
                $list = "📦 *INFORMASI STOK & HARGA REAL-TIME*\n"
                      . "Pencarian: _{$searchKeyword}_\n"
                      . "━━━━━━━━━━━━━━━━━━━━━━━\n";
                foreach ($items as $item) {
                    $satuan = $item->satuan?->nama_satuan ?? 'pcs';
                    $statusStok = $item->stok_saat_ini > $item->stok_minimum 
                        ? '🟢 Ready Stock' 
                        : ($item->stok_saat_ini > 0 ? '🟡 Stok Menipis' : '🔴 Sedang Habis');
                    
                    $sisaFisik = (float)$item->stok_saat_ini == (int)$item->stok_saat_ini 
                        ? (int)$item->stok_saat_ini 
                        : number_format($item->stok_saat_ini, 1, ',', '.');

                    $list .= "\n• *{$item->nama_barang}*\n"
                          . "  💰 Harga: *Rp " . number_format($item->harga_jual, 0, ',', '.') . "* / {$satuan}\n"
                          . "  📊 Status: {$statusStok} (Sisa: {$sisaFisik} {$satuan})\n";
                }
                $list .= "\n━━━━━━━━━━━━━━━━━━━━━━━\n"
                       . "Mau pesan atau simpan pesanan? Balas chat ini dengan format: *\"Pesan [Nama Barang] [Jumlah]\"*!";
                return ['type' => 'stok_found', 'text' => $list];
            }
        }

        // Fallback with smart recommendation
        $popular = Barang::where('status_aktif', true)->where('stok_saat_ini', '>', 0)->inRandomOrder()->take(3)->pluck('nama_barang')->implode(', ');
        
        $text = "🤖 *CHATBOT ASISTEN WARUNG*\n"
              . "━━━━━━━━━━━━━━━━━━━━━━━\n"
              . "Terima kasih telah menghubungi kami. Untuk mendapatkan jawaban instan, Anda bisa bertanya hal berikut:\n\n"
              . "• *Tanya Stok Barang*: Ketik nama sembako (contoh: _\"ada beras?\"_, _\"harga telur berapa?\"_, _\"stok minyak bimoli\"_)\n"
              . "• *Buku Utang*: Ketik _\"cek utang [nama Anda]\"_\n"
              . "• *Promo*: Ketik _\"promo hari ini\"_\n"
              . "• *Rekening*: Ketik _\"nomor rekening\"_\n"
              . "• *Jam Toko*: Ketik _\"jam buka\"_\n\n"
              . "💡 *Produk populer ready hari ini:* {$popular}\n\n"
              . "Atau hubungi pengelola warung langsung di WhatsApp *" . self::WA_NUMBER_RAW . "*!";

        return ['type' => 'fallback', 'text' => $text];
    }
}
