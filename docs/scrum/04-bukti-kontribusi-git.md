# 04. Bukti Kontribusi Individu via Git

Dokumen ini merangkum bukti teknis kontribusi individu pada repositori **[ayuryntii/SmartStore](https://github.com/ayuryntii/SmartStore)** dengan memetakan seluruh fitur yang dikerjakan pada **18 November 2026**, **6 Desember 2026**, serta **aktivitas finalisasi pada 18 Desember 2026** menggunakan standar **Conventional Commits**.

---

## 1. Identitas Kontributor Git

- **Nama Author:** `Ayu Rianti`
- **Email Author:** `92289840+ayuryntii@users.noreply.github.com`
- **Akun GitHub:** `ayuryntii`
- **Branch Utama:** `main`

---

## 2. Kronologi & Daftar Commit Kontribusi (45 Commit)

### A. Pembangunan Fitur Inti Aplikasi (18 November 2026)
- `9e2b251` — `first commit`
- `chore(laravel): initialize Laravel framework, Vite, Tailwind config, and runtime directories`
- `feat(database): add relational SQL schema (bawara.sql), factories, and role seeders`
- `style(theme): configure earthy sage, ivory cream, and forest olive UI shell and brand assets`
- `feat(auth): implement session authentication and RBAC role middleware (admin, kasir, gudang)`
- `feat(users): add staff account management and system settings modules`
- `feat(catalog): implement product master, category, and unit CRUD management`
- `feat(partners): add supplier and customer directory management`
- `feat(inventory): implement multi-batch FEFO stock tracking, adjustments, and activity audit logs`
- `feat(purchasing): add supplier purchase orders and batch receiving workflow`
- `feat(pos): implement dual-mode cash/credit POS checkout and printable thermal receipts`
- `feat(piutang): add customer credit ledger and installment payment tracking`
- `feat(forecasting): implement moving average demand forecasting and shopping plans`
- `feat(analytics): add executive dashboards and expiry/best-seller/stockout analysis`
- `feat(reports): add 15 operational/financial reports with PDF (DomPDF) and Excel/CSV export`
- `feat(landing): build public storefront landing page, routing, and CLI verification suite`

### B. Integrasi Chatbot WhatsApp, Pembaruan UI & Lisensi (6 Desember 2026)
- `feat(whatsapp): implement WhatsApp Business chatbot controller and Node.js Baileys gateway`
- `feat(whatsapp): add WhatsApp Business center, billing reminder, digital receipt, and widget`
- `style(ui): refine landing catalog, dashboard WA shortcut, and layout integration`
- `docs(license): add MIT License for open-source distribution`

### C. Finalisasi: Perbaikan Kualitas CI, Pengujian Otomatis & Dokumentasi Scrum (18 Desember 2026)
- `fix(security): add root npm lockfile for predictable build dependencies`
- `fix(bot-wa): handle startup promise rejection in WhatsApp bot runner`
- `fix(pdf): add semantic table headers to financial PDF report template`
- `fix(piutang): handle nullable payment notes safely in PiutangController`
- `fix(accessibility): improve form label bindings in catalog and master data views`
- `fix(accessibility): improve form label bindings in user management and audit logs`
- `fix(accessibility): improve form label bindings in inventory and forecasting views`
- `fix(accessibility): improve form label bindings in POS, purchasing, and reports`
- `fix(accessibility): improve form label bindings in storefront and WhatsApp center`
- `test(setup): configure SQLite in-memory testing environment and schema builder`
- `test(unit): add domain unit tests for stock thresholds, FEFO expiry, and receivables`
- `test(auth): add feature tests for login, RBAC role guards, and inactive user logout`
- `test(catalog): add feature tests for product catalog, category, unit, and partner CRUD`
- `test(purchasing): add feature tests for supplier purchase orders and batch receiving`
- `test(inventory): add feature tests for FEFO batch depletion and stock forecasting`
- `test(pos): add feature tests for credit POS checkout, piutang payment, and cancellation`
- `test(forecasting): add feature tests for moving average forecasting and shopping plans`
- `test(reports): add feature tests for dashboards, analytics, and CSV/Excel exports`
- `test(whatsapp): add feature tests for storefront catalog and WhatsApp chatbot commands`
- `docs(architecture): document system architecture, RBAC matrix, and FEFO/Moving Average specs`
- `docs(scrum): add Sprint Planning with realistic backlog and Story Points`
- `docs(scrum): add 5-day Daily Stand-up logs and progress tracking`
- `docs(scrum): document technical blockers and CI quality resolutions`
- `docs(scrum): add individual Git contribution evidence log`
- `docs(aik): add AIK Berkemajuan reflection in software engineering`
