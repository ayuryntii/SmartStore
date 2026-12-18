# 01. Dokumen Sprint Planning — SmartStore (BAWARA)

**Nama Proyek:** SmartStore / BAWARA (*Sistem Informasi Operasional & POS Warung Sembako*)  
**Kerangka Kerja:** Scrum  
**Durasi Sprint:** 1 Sprint Implementasi Terstruktur (5 Hari Kerja Efektif)  
**Pengembang / Scrum Team:** Ayu Rianti (Full-Stack Engineer & Product Implementer)  

---

## 1. Sprint Goal (Tujuan Sprint)

> *"Membangun dan memverifikasi sistem operasional warung berbasis web yang mencakup manajemen stok multi-batch FEFO, kasir POS tunai/utang, buku piutang pelanggan, peramalan kebutuhan stok (Moving Average), pelaporan keuangan, serta asisten WhatsApp Chatbot yang lolos pengujian otomatis dan Quality Gate SonarCloud."*

---

## 2. Capacity & Velocity Planning

- **Kapasitas Harian Efektif:** ~6 jam/hari × 5 hari = 30 jam fokus pengembangan.
- **Total Target Story Points:** 34 Story Points (SP), dibagi ke dalam 5 fase pengembangan agar setiap *increment* dapat diuji secara bertahap sebelum digabungkan ke branch `main`.

---

## 3. Sprint Backlog (Realistis & Terukur)

| ID | User Story / Product Backlog Item | Tugas Teknis (Task Breakdown) | Estimasi (SP) | Prioritas | Acceptance Criteria |
| :--- | :--- | :--- | :---: | :---: | :--- |
| **SB-01** | Sebagai pengembang, saya memerlukan fondasi proyek & skema basis data relasional agar seluruh modul berjalan konsisten. | Konfigurasi Laravel, Tailwind/Vite, import skema `bawara.sql`, `DatabaseSeeder` (admin/kasir/gudang), `LICENSE` & `README.md`. | 3 | Tinggi | Aplikasi ter-boot tanpa error, tabel relasional lengkap, akun default dapat login. |
| **SB-02** | Sebagai pemilik warung (Admin), saya ingin pembatasan hak akses berbasis peran (RBAC) agar kasir tidak dapat mengubah data sensitif. | Implementasi `AuthController`, `RoleMiddleware`, `PenggunaController`, serta halaman login & manajemen pengguna. | 5 | Tinggi | Guest diarahkan ke `/login`; `kasir` hanya akses POS/pelanggan/piutang/WA; `admin` akses penuh; akun nonaktif otomatis logout. |
| **SB-03** | Sebagai Admin, saya ingin mengelola katalog barang, kategori, satuan, pemasok, dan pelanggan secara terpusat. | CRUD `BarangController`, `KategoriController`, `SatuanController`, `PemasokController`, `PelangganController` beserta view Blade. | 5 | Tinggi | Master data dapat ditambah, diubah, dicari, dan terhubung ke transaksi. |
| **SB-04** | Sebagai Admin/Gudang, saya ingin stok barang dilacak per batch kedaluwarsa (FEFO) agar barang yang lebih cepat kedaluwarsa terjual lebih dulu. | Implementasi `StockService` (FIFO/FEFO depletion), `BatchBarang`, `RiwayatStok`, `PembelianController`, `PurchaseService`. | 8 | Sangat Tinggi | Pembelian diterima membuat `batch_barang` baru; penjualan memotong batch dengan `tanggal_kedaluwarsa` terdekat terlebih dahulu. |
| **SB-05** | Sebagai Kasir, saya ingin memproses transaksi tunai maupun kasbon/utang dan mencatat cicilan pelanggan secara akurat. | Implementasi `PenjualanController`, `SalesService`, `PiutangController`, `DebtPaymentService`, cetak struk & kartu piutang. | 5 | Sangat Tinggi | Transaksi tunai lunas otomatis; transaksi utang tercatat ke piutang pelanggan; cicilan memperbarui `total_bayar` dan status `lunas`. |
| **SB-06** | Sebagai Admin, saya ingin melihat prediksi restok (Moving Average), analisis produk, dan ekspor laporan keuangan PDF/Excel. | Implementasi `ForecastService`, `RencanaBelanjaController`, `AnalisisController`, `LaporanController`, `ReportService`, `DashboardController`. | 4 | Sedang | Prediksi kebutuhan hari ke depan terhitung otomatis; laporan PDF (DomPDF) dan Excel dapat diunduh. |
| **SB-07** | Sebagai Pelanggan & Kasir, saya ingin berinteraksi lewat WhatsApp Chatbot untuk cek stok, rekening, dan mengirim pengingat piutang 1-klik. | Implementasi `WhatsAppController` (`/whatsapp`, `/whatsapp/simulate`), `bot-wa/bot.js`, widget floating WA, dan tombol kirim struk/tagihan. | 4 | Sedang | Endpoint simulasi merespons `!stok`, `menu`, `!rekening`, `!jam`; halaman WA menyediakan generator tagihan & struk. |

---

## 4. Definition of Done (DoD)

Sebuah item Sprint Backlog dinyatakan **Selesai (Done)** apabila memenuhi seluruh kriteria berikut:
1. Kode diimplementasikan sesuai arsitektur MVC + Service Layer Laravel (`app/Services/`, `app/Http/Controllers/`, `app/Models/`).
2. Seluruh input form pada antarmuka Blade memiliki atribut `id` dan asosiasi `<label>` yang valid (aksesibilitas & SonarCloud Reliability Rating **A**).
3. Pengujian otomatis PHPUnit (`Unit` dan `Feature`) berjalan dan lulus 100%.
4. Perubahan di-commit menggunakan format **Conventional Commits** yang deskriptif dan terstruktur ke repositori GitHub.
