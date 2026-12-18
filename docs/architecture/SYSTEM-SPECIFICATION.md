# Spesifikasi Arsitektur & Fitur Sistem — SmartStore (BAWARA)

Dokumen ini merangkum seluruh modul, aturan akses, arsitektur layanan (*Service Layer*), serta alur bisnis yang telah diimplementasikan pada sistem **SmartStore (BAWARA)**.

---

## 1. Gambaran Umum Arsitektur

Aplikasi dibangun menggunakan **Laravel (MVC + Service Layer)**, **Blade Templates + Tailwind CSS** (palet *Earthy Sage, Ivory Cream, Forest Olive, Warm Yellow*), **Chart.js** untuk visualisasi KPI, **DomPDF** untuk ekspor PDF, dan **Node.js (`@whiskeysockets/baileys`)** untuk gateway bot WhatsApp.

| Layer | Lokasi | Tanggung Jawab |
| :--- | :--- | :--- |
| **Routing & RBAC** | `routes/web.php`, `app/Http/Middleware/RoleMiddleware.php` | Pengaturan rute publik, terautentikasi, dan pembatasan akses `admin`, `kasir`, serta `gudang`. |
| **Controllers** | `app/Http/Controllers/` | Validasi request HTTP, orkestrasi response view/JSON, dan pemanggilan Service Layer. |
| **Service Layer** | `app/Services/` | Logika bisnis inti transaksional (`DB::transaction` + `lockForUpdate`) agar integritas data terjaga. |
| **Eloquent Models** | `app/Models/` | Representasi tabel relasional `bawara.sql`, relasi ORM, serta atribut turunan (`status_stok`, `status_pembayaran`, `status_kedaluwarsa`). |
| **WhatsApp Gateway** | `bot-wa/bot.js` & `WhatsAppController.php` | Endpoint simulasi chatbot (`/whatsapp/simulate`) dan integrasi WhatsApp tanpa API berbayar. |

---

## 2. Daftar Modul Utama Aplikasi

1. **Autentikasi & Matriks Hak Akses (RBAC)**
   - Login/logout berbasis sesi (`AuthController`), validasi akun aktif pada `RoleMiddleware`, serta manajemen akun staf (`PenggunaController`).
   - Kasir hanya memiliki akses operasional (Dashboard Kasir, Informasi Barang, Transaksi POS, Pelanggan, Piutang, Chatbot WA), sedangkan Admin memiliki akses penuh termasuk Pengadaan, Penyesuaian Stok, Analisis, Laporan Keuangan, dan Pengaturan.
2. **Master Data Katalog & Mitra**
   - Pengelolaan produk (`BarangController`), kategori (`KategoriController`), satuan (`SatuanController`), pemasok (`PemasokController`), dan pelanggan (`PelangganController`).
3. **Manajemen Stok Multi-Batch FEFO & Pengadaan**
   - Penerimaan pembelian (`PembelianController`, `PurchaseService`) membuat record `BatchBarang` dengan nomor batch dan tanggal kedaluwarsa.
   - `StockService` melakukan pengurangan stok berdasarkan **FEFO (*First Expired, First Out*)** dan mencatat seluruh pergerakan ke `riwayat_stok` serta `riwayat_stok_habis`.
4. **Kasir POS Dual-Mode & Buku Piutang**
   - `SalesService` menangani transaksi tunai maupun tempo/utang pelanggan, diskon, cetak struk, dan pembatalan transaksi yang mengembalikan stok secara otomatis.
   - `DebtPaymentService` & `PiutangController` mengelola cicilan bertahap per faktur maupun pelunasan otomatis mulai dari faktur tertua.
5. **Peramalan Moving Average & Rencana Belanja**
   - `ForecastService` menghitung rata-rata penjualan harian dalam periode historis (7/14/30/60 hari) untuk memproyeksikan kebutuhan periode mendatang (`kebutuhanPeriode + stokMinimum - stokSaatIni`).
   - `ShoppingPlanService` & `RencanaBelanjaController` menghasilkan rekomendasi restok dan melacak status item rencana belanja.
6. **Dashboard Eksekutif, Analisis Bisnis & Pelaporan**
   - `DashboardController` menyajikan ringkasan KPI khusus Admin maupun Kasir.
   - `AnalisisController` menampilkan barang terlaris, pantauan kedaluwarsa, barang sering habis, dan prediksi stok.
   - `LaporanController` & `ReportService` mendukung 15 jenis laporan beserta ekspor PDF (`laporan/pdf.blade.php`) dan Excel/CSV.
7. **WhatsApp Business & Chatbot Interaktif**
   - `WhatsAppController` menyediakan pusat layanan (`/whatsapp`) dengan generator tagihan piutang 1-klik, struk digital, broadcast promo FEFO, serta endpoint chatbot `/whatsapp/simulate` yang mendukung perintah `menu`, `!stok`, `!tagihan`, `!promo`, `!rekening`, dan `!jam`.
   - `bot-wa/bot.js` dan widget floating (`components/whatsapp-widget.blade.php`) menghubungkan pelanggan ke chatbot secara langsung.
