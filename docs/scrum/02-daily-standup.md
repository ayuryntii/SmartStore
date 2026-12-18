# 02. Catatan Daily Stand-up (Log Harian Scrum)

Catatan *Daily Stand-up* ini mendokumentasikan progres harian selama pengerjaan dan penyempurnaan sistem **SmartStore (BAWARA)** selama **5 hari kerja** (melebihi ketentuan minimal 3 hari).

---

### Hari 1 — Setup Arsitektur, Skema Database, Auth & RBAC
- **Peserta:** Ayu Rianti (Developer)
- **Apa yang sudah dikerjakan kemarin:**
  - Menginisialisasi proyek Laravel, konfigurasi Vite + Tailwind CSS, serta menyusun skema database relasional pada `bawara.sql`.
- **Apa yang dikerjakan hari ini:**
  - Membangun modul autentikasi (`AuthController`), proteksi peran (`RoleMiddleware`) untuk peran `admin`, `kasir`, dan `gudang`, serta CRUD manajemen pengguna (`PenggunaController`).
  - Menyiapkan `DatabaseSeeder` agar akun default dapat langsung diuji.
- **Hambatan (Blockers):**
  - Perlu memastikan pengguna dengan `status_aktif = 0` langsung keluar sesi saat mencoba mengakses halaman operasional.
  - *Tindak lanjut:* Menambahkan pengecekan status aktif pada `RoleMiddleware` dengan `Auth::logout()` dan invalidasi sesi.

---

### Hari 2 — Master Data, Modul Pengadaan & Mesin Stok FEFO
- **Peserta:** Ayu Rianti (Developer)
- **Apa yang sudah dikerjakan kemarin:**
  - Modul login, RBAC, dan manajemen akun staf selesai diuji.
- **Apa yang dikerjakan hari ini:**
  - Membangun master data (`BarangController`, `KategoriController`, `SatuanController`, `PemasokController`, `PelangganController`).
  - Mengimplementasikan `StockService` dan `PurchaseService` agar setiap penerimaan barang (`PembelianController`) otomatis membentuk `BatchBarang` dengan nomor batch dan tanggal kedaluwarsa, serta mencatat `RiwayatStok`.
- **Hambatan (Blockers):**
  - Risiko ketidaksinkronan stok total `barang.stok_saat_ini` dengan akumulasi `batch_barang.sisa_jumlah` apabila terjadi transaksi paralel.
  - *Tindak lanjut:* Membungkus mutasi stok dalam `DB::transaction()` dan `lockForUpdate()`.

---

### Hari 3 — Point of Sale (POS), Buku Piutang & Pembayaran Bertahap
- **Peserta:** Ayu Rianti (Developer)
- **Apa yang sudah dikerjakan kemarin:**
  - Modul master barang dan pencatatan stok masuk per batch telah berjalan.
- **Apa yang dikerjakan hari ini:**
  - Mengembangkan antarmuka kasir POS (`penjualan/create.blade.php`) yang mendukung mode **Tunai** dan **Utang/Tempo**.
  - Menghubungkan `SalesService` ke `StockService` sehingga pengurangan stok otomatis mengikuti urutan **FEFO** (*First Expired, First Out*).
  - Membangun modul piutang (`PiutangController` dan `DebtPaymentService`) untuk mencatat cicilan dan pelunasan faktur tertua.
- **Hambatan (Blockers):**
  - Status faktur utang perlu membedakan antara `belum_dibayar`, `dibayar_sebagian`, `jatuh_tempo`, dan `lunas` secara dinamis tanpa update cron manual.
  - *Tindak lanjut:* Mengimplementasikan accessor `getStatusPembayaranAttribute()` pada model `Penjualan`.

---

### Hari 4 — Moving Average Forecasting, Analisis Bisnis, Laporan & Chatbot WhatsApp
- **Peserta:** Ayu Rianti (Developer)
- **Apa yang sudah dikerjakan kemarin:**
  - Alur transaksi kasir POS, FEFO batch depletion, dan pencatatan piutang selesai.
- **Apa yang dikerjakan hari ini:**
  - Membangun `ForecastService` (metode *Moving Average*) dan `RencanaBelanjaController` untuk rekomendasi belanja kulakan.
  - Menyelesaikan `AnalisisController`, `LaporanController` (ekspor PDF via DomPDF & Excel), dan `DashboardController`.
  - Mengintegrasikan pusat WhatsApp (`WhatsAppController`, `bot-wa/bot.js`, `whatsapp-widget.blade.php`) dengan perintah `!stok`, `!menu`, `!rekening`, `!jam`, serta generator tagihan/struk 1-klik.
- **Hambatan (Blockers):**
  - Biaya integrasi Meta WhatsApp Cloud API berbayar tidak cocok untuk skala UMKM warung.
  - *Tindak lanjut:* Membangun arsitektur *zero-cost* berbasis webhook lokal (`bot-wa/bot.js`) yang memanggil endpoint `/whatsapp/simulate` dan tautan `wa.me`.

---

### Hari 5 — Audit Kualitas Kode (SonarCloud), Automated Testing & Dokumentasi Scrum
- **Peserta:** Ayu Rianti (Developer)
- **Apa yang sudah dikerjakan kemarin:**
  - Seluruh fitur utama website dan chatbot WhatsApp sudah berfungsi di lingkungan lokal dan terunggah ke GitHub.
- **Apa yang dikerjakan hari ini:**
  - Mengecek hasil analisis statis **SonarCloud** yang sebelumnya gagal Quality Gate (Reliability Rating C) karena 103 isu aksesibilitas label form pada view Blade, missing `<th>` pada tabel PDF, dan unhandled promise di `bot-wa/bot.js`.
  - Memperbaiki seluruh 103 isu tersebut, menambahkan *Unit & Feature Tests* PHPUnit dengan skema SQLite in-memory (`CreatesBawaraSchema`), serta menyusun dokumen Scrum (`docs/scrum/`).
  - Menata ulang commit Git menjadi *Conventional Commits* yang modular dan profesional.
- **Hambatan (Blockers):**
  - Proyek sebelumnya hanya memiliki file dump `bawara.sql` tanpa file migrasi Laravel sehingga `php artisan test` dengan `:memory:` SQLite gagal jika tabel belum dibuat.
  - *Tindak lanjut:* Membuat trait `tests/Concerns/CreatesBawaraSchema.php` yang mereplikasi seluruh 17 tabel `bawara.sql` secara otomatis saat pengujian berjalan.
