@extends('layouts.app', ['title' => 'WhatsApp Business & Chatbot Warung', 'breadcrumb' => 'Layanan > WhatsApp & Chatbot'])

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="p-6 rounded-3xl bg-gradient-to-r from-emerald-900 via-navy-900 to-navy-950 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 relative z-10">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    WhatsApp Business Resmi &bull; Terhubung
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Pusat WhatsApp Business & Chatbot Warung</h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Sistem otomasi pesan pelanggan, penagihan piutang ramah konsumen, struk digital, dan chatbot cek stok interaktif. 
                    <strong class="text-emerald-300">Mandiri tanpa Meta Developer API</strong> — hemat biaya, praktis, dan 100% siap diaplikasikan pada operasional UMKM.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-3 shrink-0">
                <div class="bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/15">
                    <span class="text-[10px] text-emerald-200 block uppercase font-semibold">Nomor WA Business:</span>
                    <span class="text-lg font-black tracking-wider text-white font-mono">{{ $waNumberDisplay }}</span>
                </div>
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo RetailCore, saya ingin mengetahui informasi dan layanan warung.') }}" 
                   target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-md shadow-emerald-950/30 transition hover:-translate-y-0.5">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Buka WhatsApp Resmi</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold block mb-1">Pelanggan Berutang</span>
                <span class="text-2xl font-black text-slate-900">{{ $stats['total_pelanggan_piutang'] }} Orang</span>
                <span class="text-[11px] text-emerald-600 block mt-1">Siap dikirimi notifikasi</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold block mb-1">Nominal Piutang Aktif</span>
                <span class="text-2xl font-black text-rose-600">Rp {{ number_format($stats['total_nominal_piutang'], 0, ',', '.') }}</span>
                <span class="text-[11px] text-rose-500 block mt-1">{{ $stats['total_jatuh_tempo'] }} faktur jatuh tempo</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="credit-card" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold block mb-1">Katalog Produk Terpantau</span>
                <span class="text-2xl font-black text-brand-700">{{ $stats['total_barang_katalog'] }} Item</span>
                <span class="text-[11px] text-slate-400 block mt-1">Bisa dicek via command bot</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center">
                <i data-lucide="package-search" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold block mb-1">Status Integrasi</span>
                <span class="text-2xl font-black text-emerald-600">Aktif (WA.me)</span>
                <span class="text-[11px] text-slate-400 block mt-1">Deep-link & Quick Replies</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="smartphone" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Main Grid: Live Simulator & Message Generator -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- LEFT: Interactive Chatbot Simulator (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col h-[640px]">
            <!-- WA Header -->
            <div class="bg-[#075E54] text-white p-4 flex items-center justify-between shadow">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-emerald-800 flex items-center justify-center text-white font-bold border-2 border-emerald-400/40">
                            🏪
                        </div>
                        <span class="w-3 h-3 rounded-full bg-emerald-400 absolute bottom-0 right-0 border-2 border-[#075E54]"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold leading-tight">Chatbot Warung Sembako</h3>
                        <p class="text-[10px] text-emerald-200">{{ $waNumberDisplay }} &bull; Online 24 Jam</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-800/80 text-emerald-200 border border-emerald-600">
                        Simulator
                    </span>
                </div>
            </div>

            <!-- Quick Action Suggestion Chips -->
            <div class="p-2.5 bg-slate-50 border-b border-slate-200/80 flex items-center gap-1.5 overflow-x-auto text-[11px] whitespace-nowrap">
                <button type="button" onclick="sendSimulatedMessage('!menu')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    📋 !menu
                </button>
                <button type="button" onclick="sendSimulatedMessage('!stok beras')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    📦 !stok beras
                </button>
                <button type="button" onclick="sendSimulatedMessage('!stok minyak')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    🍳 !stok minyak
                </button>
                <button type="button" onclick="sendSimulatedMessage('!tagihan Siti')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    💰 !tagihan Siti
                </button>
                <button type="button" onclick="sendSimulatedMessage('!promo')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    🎁 !promo
                </button>
                <button type="button" onclick="sendSimulatedMessage('!rekening')" class="px-2.5 py-1 rounded-full bg-white border border-slate-300 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 transition">
                    💳 !rekening
                </button>
            </div>

            <!-- Chat History Area -->
            <div id="chatHistory" class="flex-1 p-4 overflow-y-auto space-y-3 bg-[#E5DDD5]/40 text-xs">
                <!-- Initial Welcome Message from Bot -->
                <div class="flex items-start gap-2">
                    <div class="bg-white p-3.5 rounded-2xl rounded-tl-none shadow-sm max-w-[85%] border border-slate-200/60 leading-relaxed text-slate-800 whitespace-pre-line">
🏪 *SELAMAT DATANG DI LAYANAN CHATBOT WA WARUNG*
━━━━━━━━━━━━━━━━━━━━━━━
Nomor Resmi: *082125198230*

Halo! Saya asisten virtual toko. Silakan ketik perintah cepat untuk mendapatkan info instan:
• `!menu` : Daftar menu lengkap
• `!stok beras` : Cek ketersediaan beras
• `!tagihan [nama]` : Cek sisa utang kasbon
• `!promo` : Promo diskon sembako hari ini
• `!rekening` : Pembayaran BCA/BRI/QRIS
• `!jam` : Jam buka & lokasi warung
<span class="text-[9px] text-slate-400 block mt-1 text-right">Otomatis &bull; Baru Saja</span>
                    </div>
                </div>
            </div>

            <!-- Chat Input Bar -->
            <div class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                <label for="chatInput" class="sr-only">Pesan Perintah Chatbot</label>
                <input type="text" id="chatInput" placeholder="Ketik perintah (contoh: !stok beras atau !menu)..." 
                       class="flex-1 text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                       onkeydown="if(event.key === 'Enter') handleSendButton()">
                <button type="button" onclick="handleSendButton()"
                        class="p-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow transition">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </div>
            
            <div class="px-4 py-2 bg-slate-50 border-t border-slate-200/80 text-[10px] text-slate-500 flex items-center justify-between">
                <span>Ingin tes langsung di WhatsApp asli?</span>
                <button type="button" onclick="openCurrentMessageInRealWA()" class="font-bold text-emerald-700 hover:underline">
                    Buka Chat WA Resmi &rarr;
                </button>
            </div>
        </div>

        <!-- RIGHT: One-Click Generator Tools & Guides (7 cols) -->
        <div class="lg:col-span-7 space-y-6" x-data="{ activeTab: 'tagihan' }">
            
            <!-- Tab Navigation Bar -->
            <div class="bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-2 text-xs font-bold">
                <button type="button" @click="activeTab = 'tagihan'"
                        :class="activeTab === 'tagihan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                        class="flex-1 py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i data-lucide="bell-ring" class="w-4 h-4"></i>
                    <span>Tagihan Piutang</span>
                </button>
                <button type="button" @click="activeTab = 'struk'"
                        :class="activeTab === 'struk' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                        class="flex-1 py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                    <span>Struk Digital</span>
                </button>
                <button type="button" @click="activeTab = 'promo'"
                        :class="activeTab === 'promo' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                        class="flex-1 py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i data-lucide="tag" class="w-4 h-4"></i>
                    <span>Promo & FEFO</span>
                </button>
                <button type="button" @click="activeTab = 'panduan'"
                        :class="activeTab === 'panduan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                        class="flex-1 py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    <span>Panduan Setup</span>
                </button>
            </div>

            <!-- TAB 1: TAGIHAN PIUTANG GENERATOR -->
            <div x-show="activeTab === 'tagihan'" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Generator Tagihan Piutang via WhatsApp</h3>
                        <p class="text-xs text-slate-500">Pilih catatan piutang konsumen untuk menghasilkan pesan penagihan yang sopan, terperinci, dan resmi</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        {{ $unpaidSales->count() }} Tagihan Aktif
                    </span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="selectFakturTagihan" class="block text-xs font-bold text-slate-700 mb-1">Pilih Faktur Piutang Pelanggan</label>
                        <select id="selectFakturTagihan" onchange="generateTagihanMessage()" 
                                class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">-- Pilih Faktur Pelanggan --</option>
                            @foreach($unpaidSales as $sale)
                                <option value="{{ $sale->id }}"
                                        data-faktur="{{ $sale->nomor_faktur }}"
                                        data-pelanggan="{{ $sale->pelanggan?->nama_pelanggan ?? 'Pelanggan Umum' }}"
                                        data-telepon="{{ $sale->pelanggan?->nomor_telepon ?? '' }}"
                                        data-total="{{ number_format($sale->total_tagihan, 0, ',', '.') }}"
                                        data-sisa="{{ number_format($sale->sisa_tagihan, 0, ',', '.') }}"
                                        data-tempo="{{ $sale->tanggal_jatuh_tempo ? $sale->tanggal_jatuh_tempo->format('d/m/Y') : '-' }}"
                                        data-status="{{ $sale->status_pembayaran === 'jatuh_tempo' ? 'LEWAT JATUH TEMPO' : 'Menjelang Jatuh Tempo' }}">
                                    {{ $sale->nomor_faktur }} - {{ $sale->pelanggan?->nama_pelanggan }} (Sisa: Rp {{ number_format($sale->sisa_tagihan, 0, ',', '.') }} &bull; Tempo: {{ $sale->tanggal_jatuh_tempo ? $sale->tanggal_jatuh_tempo->format('d/m/Y') : '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label for="targetPhoneTagihan" class="block text-[11px] font-bold text-slate-500 mb-1">Nomor WhatsApp Tujuan</label>
                            <input type="text" id="targetPhoneTagihan" placeholder="08xxxxxxxxxx" 
                                   class="w-full p-2.5 rounded-xl border border-slate-300 font-mono text-xs">
                        </div>
                        <div>
                            <label for="rekeningInfo" class="block text-[11px] font-bold text-slate-500 mb-1">Rekening Transfer Warung</label>
                            <input type="text" id="rekeningInfo" value="BCA 123-456-7890 a.n Ayu Rianti" 
                                   class="w-full p-2.5 rounded-xl border border-slate-300 text-xs">
                        </div>
                    </div>

                    <div>
                        <label for="previewPesanTagihan" class="block text-xs font-bold text-slate-700 mb-1">Pratinjau Pesan WhatsApp Siap Kirim</label>
                        <textarea id="previewPesanTagihan" rows="9" 
                                  class="w-full text-xs p-3.5 rounded-2xl border border-slate-300 font-mono bg-slate-50 leading-relaxed focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                  placeholder="Pilih faktur pelanggan di atas untuk memunculkan teks pesan tagihan otomatis..."></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="text-[11px] text-slate-400">
                            *Pesan akan terbuka langsung di aplikasi WhatsApp Anda (Web / HP)
                        </span>
                        <button type="button" onclick="kirimTagihanViaWA()" 
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition hover:-translate-y-0.5">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Tagihan via WhatsApp (1-Klik)</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 2: STRUK DIGITAL GENERATOR -->
            <div x-show="activeTab === 'struk'" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5" x-cloak>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Kirim Struk Belanja Digital via WhatsApp</h3>
                        <p class="text-xs text-slate-500">Hemat kertas struk fisik dengan mengirimkan rincian belanja digital langsung ke kontak pembeli</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200">
                        Paperless POS
                    </span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="selectFakturStruk" class="block text-xs font-bold text-slate-700 mb-1">Pilih Transaksi Penjualan</label>
                        <select id="selectFakturStruk" onchange="generateStrukMessage()" 
                                class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">-- Pilih Transaksi Kasir --</option>
                            @foreach($recentSales as $sale)
                                <option value="{{ $sale->id }}"
                                        data-faktur="{{ $sale->nomor_faktur }}"
                                        data-pelanggan="{{ $sale->pelanggan?->nama_pelanggan ?? 'Pelanggan Umum' }}"
                                        data-telepon="{{ $sale->pelanggan?->nomor_telepon ?? '' }}"
                                        data-tanggal="{{ $sale->tanggal_penjualan->format('d/m/Y H:i') }}"
                                        data-total="{{ number_format($sale->total_tagihan, 0, ',', '.') }}"
                                        data-items="{{ $sale->detailPenjualan->map(fn($d) => $d->barang?->nama_barang . ' (' . (int)$d->jumlah . 'x @' . number_format($d->harga_satuan, 0, ',', '.') . ' = Rp ' . number_format($d->subtotal, 0, ',', '.') . ')')->implode("\n• ") }}">
                                    {{ $sale->nomor_faktur }} - {{ $sale->pelanggan?->nama_pelanggan ?? 'Pelanggan Umum' }} (Rp {{ number_format($sale->total_tagihan, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="targetPhoneStruk" class="block text-[11px] font-bold text-slate-500 mb-1">Nomor WhatsApp Penerima (Pelanggan)</label>
                        <input type="text" id="targetPhoneStruk" placeholder="08xxxxxxxxxx" 
                               class="w-full p-2.5 rounded-xl border border-slate-300 font-mono text-xs">
                    </div>

                    <div>
                        <label for="previewPesanStruk" class="block text-xs font-bold text-slate-700 mb-1">Pratinjau Format Struk WhatsApp</label>
                        <textarea id="previewPesanStruk" rows="8" 
                                  class="w-full text-xs p-3.5 rounded-2xl border border-slate-300 font-mono bg-slate-50 leading-relaxed focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                  placeholder="Pilih transaksi untuk menyusun teks struk digital otomatis..."></textarea>
                    </div>

                    <div class="flex items-center justify-end pt-2">
                        <button type="button" onclick="kirimStrukViaWA()" 
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition hover:-translate-y-0.5">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Struk ke Pelanggan</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PROMO & FEFO BROADCAST -->
            <div x-show="activeTab === 'promo'" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5" x-cloak>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Broadcast Promo Sembako & Cuci Gudang FEFO</h3>
                        <p class="text-xs text-slate-500">Susun pesan penawaran promo cepat untuk dibagikan ke grup pelanggan atau status WhatsApp Warung</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Marketing UMKM
                    </span>
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="block text-xs font-bold text-slate-700 mb-2">Pilih Barang yang Masuk Promo Hari Ini:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-2 rounded-2xl border border-slate-200 bg-slate-50">
                            @foreach($barangPromo as $item)
                                <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 hover:border-emerald-400 cursor-pointer text-xs">
                                    <input type="checkbox" name="promoItems" value="{{ $item->nama_barang }} - Rp {{ number_format($item->harga_jual, 0, ',', '.') }}" 
                                           onchange="generatePromoMessage()" class="rounded text-emerald-600 focus:ring-emerald-500" checked>
                                    <div class="flex-1 overflow-hidden">
                                        <span class="font-bold text-slate-800 block truncate">{{ $item->nama_barang }}</span>
                                        <span class="text-[10px] text-slate-500">Harga: Rp {{ number_format($item->harga_jual, 0, ',', '.') }} &bull; Sisa: {{ (int)$item->stok_saat_ini }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="previewPesanPromo" class="block text-xs font-bold text-slate-700 mb-1">Pratinjau Pesan Broadcast WhatsApp</label>
                        <textarea id="previewPesanPromo" rows="7" 
                                  class="w-full text-xs p-3.5 rounded-2xl border border-slate-300 font-mono bg-slate-50 leading-relaxed focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" onclick="copyPromoText()" 
                                class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 font-bold text-xs text-slate-700 transition">
                            Salin Teks
                        </button>
                        <a id="btnSharePromoWA" href="https://wa.me/?text=" target="_blank"
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition hover:-translate-y-0.5">
                            <i data-lucide="share-2" class="w-4 h-4"></i>
                            <span>Sebarkan ke Status / Kontak WA</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PANDUAN SETUP WA BUSINESS -->
            <div x-show="activeTab === 'panduan'" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-5" x-cloak>
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Arsitektur & Panduan Setup Tanpa Meta Developer</h3>
                    <p class="text-xs text-slate-500">
                        Cara menerapkan chatbot dan pesan otomatis langsung dari aplikasi WhatsApp Business di nomor <strong class="text-emerald-700">{{ $waNumberDisplay }}</strong> tanpa perlu server berbayar atau akun Meta Developer API.
                    </p>
                </div>

                <div class="space-y-4 text-xs text-slate-700">
                    <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 space-y-2">
                        <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                            <span>1. Fitur Balas Cepat (Quick Replies) di HP</span>
                        </div>
                        <p class="leading-relaxed">
                            Di aplikasi WhatsApp Business Anda (<code class="bg-white px-1.5 py-0.5 rounded text-emerald-800 font-mono">082125198230</code>), buka menu <strong>Alat Bisnis &gt; Balas Cepat</strong>, lalu tambahkan pintasan berikut:
                        </p>
                        <ul class="list-disc list-inside space-y-1 pl-2 text-slate-600">
                            <li><strong class="font-mono text-emerald-900">/menu</strong>: Mengirimkan daftar informasi warung dan layanan belanja.</li>
                            <li><strong class="font-mono text-emerald-900">/rekening</strong>: Mengirim nomor rekening BCA/BRI/QRIS untuk pembayaran transfer.</li>
                            <li><strong class="font-mono text-emerald-900">/jam</strong>: Mengirim jam buka toko (06.30 - 21.00 WIB) & lokasi warung.</li>
                        </ul>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 text-slate-800 font-bold text-sm">
                            <i data-lucide="bell" class="w-5 h-5 text-brand-600"></i>
                            <span>2. Pesan Salam Otomatis (Greeting Message)</span>
                        </div>
                        <p class="leading-relaxed">
                            Aktifkan <strong>Pesan Salam</strong> agar setiap pelanggan yang mengirim chat pertama kali langsung mendapatkan balasan instan bot berisi menu layanan dan kata kunci cek stok.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 text-slate-800 font-bold text-sm">
                            <i data-lucide="moon" class="w-5 h-5 text-amber-600"></i>
                            <span>3. Pesan Di Luar Jam Kerja (Away Message)</span>
                        </div>
                        <p class="leading-relaxed">
                            Atur jadwal otomatis saat warung tutup malam hari, sehingga pelanggan mengetahui bahwa pesan mereka akan dilayani saat toko buka esok hari.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/80 space-y-2">
                        <div class="flex items-center gap-2 text-blue-900 font-bold text-sm">
                            <i data-lucide="link" class="w-5 h-5 text-blue-600"></i>
                            <span>4. Integrasi Deep-Link Website ke WhatsApp (Click-to-Chat)</span>
                        </div>
                        <p class="leading-relaxed">
                            Aplikasi web RetailCore secara otomatis menyusun tautan <code class="bg-white px-1.5 py-0.5 rounded text-blue-800 font-mono">https://wa.me/6282125198230?text=...</code> sehingga kasir dapat mengirimkan tagihan, struk, dan jawaban tanpa perlu mengetik ulang secara manual.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const OFFICIAL_WA_NUMBER = "{{ $waNumber }}";

    // Auto-initialize promo text on load
    document.addEventListener('DOMContentLoaded', function() {
        generatePromoMessage();
    });

    // 1. CHATBOT SIMULATOR LOGIC
    let lastSimulatedText = '!menu';

    function sendSimulatedMessage(text) {
        document.getElementById('chatInput').value = text;
        handleSendButton();
    }

    function handleSendButton() {
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text) return;

        lastSimulatedText = text;
        appendUserMessage(text);
        input.value = '';

        // Call backend simulate endpoint
        fetch("{{ route('whatsapp.simulate') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: text })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                appendBotReply(data.bot_reply);
            }
        })
        .catch(err => {
            appendBotReply("Maaf, terjadi kesalahan koneksi simulator.");
        });
    }

    function appendUserMessage(text) {
        const history = document.getElementById('chatHistory');
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        const div = document.createElement('div');
        div.className = 'flex items-end justify-end gap-2';
        div.innerHTML = `
            <div class="bg-[#DCF8C6] p-3 rounded-2xl rounded-tr-none shadow-sm max-w-[85%] border border-emerald-200 leading-relaxed text-slate-800">
                <span class="block font-medium">${escapeHtml(text)}</span>
                <span class="text-[9px] text-slate-400 block mt-1 text-right">${time}</span>
            </div>
        `;
        history.appendChild(div);
        history.scrollTop = history.scrollHeight;
    }

    function appendBotReply(replyText) {
        const history = document.getElementById('chatHistory');
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        const div = document.createElement('div');
        div.className = 'flex items-start gap-2';
        div.innerHTML = `
            <div class="bg-white p-3.5 rounded-2xl rounded-tl-none shadow-sm max-w-[85%] border border-slate-200/60 leading-relaxed text-slate-800 whitespace-pre-line">
                ${escapeHtml(replyText)}
                <span class="text-[9px] text-slate-400 block mt-1 text-right">Bot &bull; ${time}</span>
            </div>
        `;
        history.appendChild(div);
        history.scrollTop = history.scrollHeight;
    }

    function openCurrentMessageInRealWA() {
        const url = `https://wa.me/${OFFICIAL_WA_NUMBER}?text=${encodeURIComponent(lastSimulatedText)}`;
        window.open(url, '_blank');
    }

    function escapeHtml(str) {
        return str.replace(/&/g, "&amp;")
                  .replace(/</g, "&lt;")
                  .replace(/>/g, "&gt;")
                  .replace(/"/g, "&quot;")
                  .replace(/'/g, "&#039;");
    }

    // 2. TAGIHAN PIUTANG GENERATOR
    function generateTagihanMessage() {
        const select = document.getElementById('selectFakturTagihan');
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) {
            document.getElementById('previewPesanTagihan').value = '';
            document.getElementById('targetPhoneTagihan').value = '';
            return;
        }

        const faktur = opt.getAttribute('data-faktur');
        const pelanggan = opt.getAttribute('data-pelanggan');
        const telepon = opt.getAttribute('data-telepon');
        const sisa = opt.getAttribute('data-sisa');
        const total = opt.getAttribute('data-total');
        const tempo = opt.getAttribute('data-tempo');
        const status = opt.getAttribute('data-status');
        const rek = document.getElementById('rekeningInfo').value;

        document.getElementById('targetPhoneTagihan').value = telepon;

        const msg = `Halo Bapak/Ibu *${pelanggan}*,\n\n`
                  + `Semoga selalu dalam keadaan sehat. Kami dari kasir *Warung Sembako (RetailCore)* ingin menyampaikan pengingat ramah mengenai catatan transaksi belanja:\n\n`
                  + `🧾 *No. Faktur:* ${faktur}\n`
                  + `💵 *Total Belanja:* Rp ${total}\n`
                  + `💰 *Sisa Tagihan:* Rp ${sisa}\n`
                  + `📅 *Jatuh Tempo:* ${tempo} (${status})\n\n`
                  + `Pembayaran dapat dilakukan langsung di kasir toko atau melalui transfer ke:\n`
                  + `🏦 ${rek}\n\n`
                  + `Jika sudah melakukan pembayaran, mohon konfirmasi dengan membalas pesan ini atau hubungi WhatsApp resmi kami di *082125198230*.\n\n`
                  + `Terima kasih banyak atas kerjasamanya! 🙏😊`;

        document.getElementById('previewPesanTagihan').value = msg;
    }

    function kirimTagihanViaWA() {
        const text = document.getElementById('previewPesanTagihan').value;
        if (!text) {
            alert('Silakan pilih faktur tagihan terlebih dahulu!');
            return;
        }

        let phone = document.getElementById('targetPhoneTagihan').value.trim();
        // Convert local phone 08xxx to 628xxx
        if (phone.startsWith('08')) {
            phone = '628' + phone.substring(2);
        } else if (!phone) {
            phone = OFFICIAL_WA_NUMBER;
        }

        const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank');
    }

    // 3. STRUK DIGITAL GENERATOR
    function generateStrukMessage() {
        const select = document.getElementById('selectFakturStruk');
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) {
            document.getElementById('previewPesanStruk').value = '';
            document.getElementById('targetPhoneStruk').value = '';
            return;
        }

        const faktur = opt.getAttribute('data-faktur');
        const pelanggan = opt.getAttribute('data-pelanggan');
        const telepon = opt.getAttribute('data-telepon');
        const tanggal = opt.getAttribute('data-tanggal');
        const total = opt.getAttribute('data-total');
        const items = opt.getAttribute('data-items');

        document.getElementById('targetPhoneStruk').value = telepon;

        const msg = `🧾 *STRUK PEMBELIAN RESMI WARUNG*\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `No. Faktur : *${faktur}*\n`
                  + `Waktu      : ${tanggal}\n`
                  + `Pelanggan  : *${pelanggan}*\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `*Rincian Belanja:*\n`
                  + `• ${items}\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `*TOTAL BELANJA : Rp ${total}*\n`
                  + `Status         : Lunas / Tercatat Resmi\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `Terima kasih telah berbelanja di Warung Sembako kami!\n`
                  + `Layanan Pelanggan WhatsApp: *082125198230*`;

        document.getElementById('previewPesanStruk').value = msg;
    }

    function kirimStrukViaWA() {
        const text = document.getElementById('previewPesanStruk').value;
        if (!text) {
            alert('Silakan pilih transaksi terlebih dahulu!');
            return;
        }

        let phone = document.getElementById('targetPhoneStruk').value.trim();
        if (phone.startsWith('08')) {
            phone = '628' + phone.substring(2);
        } else if (!phone) {
            phone = OFFICIAL_WA_NUMBER;
        }

        const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank');
    }

    // 4. PROMO BROADCAST GENERATOR
    function generatePromoMessage() {
        const checkboxes = document.querySelectorAll('input[name="promoItems"]:checked');
        let itemsList = '';
        checkboxes.forEach(cb => {
            itemsList += `• 🌟 *${cb.value}*\n`;
        });

        if (!itemsList) {
            itemsList = '• Beras Ramos 5kg - Rp 72.000\n• Minyak Goreng Bimoli 1L - Rp 19.500\n• Telur Ayam 1kg - Rp 27.500\n';
        }

        const msg = `🎁 *PROMO SPESIAL SEMBAKO HARI INI*\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `Halo Bunda & Sahabat Warung! Jangan lewatkan promo harga hemat kebutuhan dapur hari ini:\n\n`
                  + itemsList + `\n`
                  + `━━━━━━━━━━━━━━━━━━━━━━━\n`
                  + `📍 Kunjungi langsung warung kami atau pesan antar via WhatsApp:\n`
                  + `👉 *https://wa.me/${OFFICIAL_WA_NUMBER}* (082125198230)\n`
                  + `*Stok terbatas, siapa cepat dia dapat!* ✨`;

        document.getElementById('previewPesanPromo').value = msg;
        document.getElementById('btnSharePromoWA').href = `https://wa.me/?text=${encodeURIComponent(msg)}`;
    }

    function copyPromoText() {
        const text = document.getElementById('previewPesanPromo');
        text.select();
        document.execCommand('copy');
        alert('Teks promo berhasil disalin ke clipboard!');
    }
</script>
@endpush
