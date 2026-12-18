# Dokumentasi Scrum & Bukti Kontribusi — SmartStore (BAWARA)

**Mata Kuliah:** Proyek Capstone / Rekayasa Perangkat Lunak (Metode Scrum)  
**Institusi:** Universitas Muhammadiyah Cirebon (UMC) — TI23B  
**Repositori:** [ayuryntii/SmartStore](https://github.com/ayuryntii/SmartStore)  
**Kontributor Utama (Pengembang Full-Stack):** Ayu Rianti (`92289840+ayuryntii@users.noreply.github.com`)  

---

## Ringkasan Tujuan Tugas

Dokumen dalam folder `docs/scrum/` ini disusun untuk memenuhi 5 tujuan evaluasi praktik metode Scrum:

1. **[01-sprint-planning.md](01-sprint-planning.md)** — Menyusun dokumen *Sprint Planning* realistis (Sprint Goal, Product & Sprint Backlog, estimasi Story Point, dan Definition of Done).
2. **[02-daily-standup.md](02-daily-standup.md)** — Mencatat *Daily Stand-up* secara konsisten (5 hari kerja sprint, melampaui batas minimal 3 hari).
3. **[03-hambatan-dan-tindak-lanjut.md](03-hambatan-dan-tindak-lanjut.md)** — Mengidentifikasi hambatan teknis maupun operasional serta tindak lanjut konkretnya.
4. **[04-bukti-kontribusi-git.md](04-bukti-kontribusi-git.md)** — Menunjukkan bukti kontribusi individu via riwayat Git (*Conventional Commits* & *feature phases*).
5. **[05-refleksi-aik-berkemajuan.md](05-refleksi-aik-berkemajuan.md)** — Merefleksikan nilai **Al-Islam dan Kemuhammadiyahan (AIK) Berkemajuan** dalam pengembangan sistem.

---

## Ringkasan Arsitektur & Fitur Terselesaikan

| Fase / Branch | Modul Utama | Status |
| :--- | :--- | :--- |
| `feat/phase1-setup-auth-rbac` | Setup Laravel, Tailwind CSS, Schema SQL (`bawara.sql`), Autentikasi, RBAC (`admin`, `kasir`, `gudang`) & Manajemen Staf | Selesai |
| `feat/phase2-catalog-inventory-fefo` | Master Barang, Kategori, Satuan, Pemasok, Pelanggan, Inventaris Multi-Batch FEFO & Pembelian | Selesai |
| `feat/phase3-pos-piutang-forecasting` | Kasir POS Dual-Mode (Tunai & Utang), Buku Piutang & Moving Average Forecasting | Selesai |
| `feat/phase4-analytics-reports-landing` | Dashboard Eksekutif, Analitik, 15 Laporan PDF/Excel & Landing Page Katalog | Selesai |
| `feat/phase5-whatsapp-chatbot-ui` | WhatsApp Business & Chatbot Interaktif (`bot-wa`), Penyempurnaan UI & Lisensi MIT | Selesai |
| `feat/phase6-sonarcloud-quality-fixes` | Perbaikan Quality Gate SonarCloud (Keamanan Dependensi, PDF, Bot WA & Aksesibilitas Blade) | Selesai |
| `feat/phase7-phpunit-testing-suite` | Konfigurasi Testing SQLite & 22 PHPUnit Automated Tests (Unit & Feature) | Selesai |
| `feat/sprint2-qa-scrum` | Dokumentasi Arsitektur Sistem, Sprint Planning, Daily Stand-up, Hambatan, Bukti Git & Refleksi AIK | Selesai |
