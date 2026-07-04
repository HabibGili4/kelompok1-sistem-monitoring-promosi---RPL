# SI-MONIKA — Sistem Informasi Monitoring Kinerja

**SI-MONIKA** adalah aplikasi web untuk monitoring performa campaign dan promo organisasi. Dibangun dengan **Laravel 13** dan **Filament 5**, sistem ini menyediakan dashboard eksekutif, manajemen anggaran dengan workflow approval, perhitungan KPI otomatis, serta export laporan PDF/Excel.

Semua domain field menggunakan Bahasa Indonesia (mis. `nama_campaign`, `periode_mulai`, `alokasi_anggaran_awal`).

---

## Fitur Utama

- **Manajemen Campaign** — CRUD campaign dengan tipe Online, Offline, atau Hybrid
- **Workflow Anggaran** — 7 tahap: Draft → Submit → Review → Approve → Realisasi → Closed (atau Tolak)
- **Input Matrik Iklan Harian** — Reach, Impression, Click per saluran promosi per hari
- **Parameter KPI** — Definisi indikator (CTR, Reach, Impression, Click, ROAS) dengan rumus dan target
- **Dashboard Eksekutif** — Statistik ringkas, trend chart, rekomendasi otomatis, sistem alert, aktivitas terbaru
- **Analitik Campaign** — Skor otomatis (KPI 40% + Budget 30% + ROAS 30%) dengan label rekomendasi
- **Export Laporan** — PDF (DomPDF) dan Excel untuk ringkasan eksekutif dan per-campaign
- **Audit Trail** — Log append-only dengan JSON before/after untuk semua aktivitas CRUD
- **RBAC** — Role-based access control via Filament Shield + Spatie Permission
- **Notifikasi Database** — Deadline KPI (H-3, H-1), approval anggaran, feedback baru dari Direksi
- **Scheduled Command** — Pengecekan deadline KPI otomatis setiap jam 08:00
- **Dokumentasi Kegiatan** — Upload foto/video/dokumen untuk setiap kegiatan campaign
- **Feedback** — Umpan balik dari Direksi dengan mekanisme lock (immutable setelah disimpan)

---

## Tech Stack

| Komponen | Versi |
|---|---|
| PHP | >= 8.3 |
| Laravel | 13.x |
| Filament | 5.x |
| Filament Shield | 4.x (RBAC) |
| Spatie Permission | via Shield |
| Database | SQLite (default) |
| Vite | 8.x |
| Tailwind CSS | 4.x |
| laravel-vite-plugin | 3.x |
| DomPDF | 3.x (export PDF) |
| PHPUnit | 12.x |
| Laravel Pint | 1.x (code style) |
| Laravel Pail | 1.x (log streaming) |

---

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js >= 18 + npm
- SQLite (default, tidak perlu konfigurasi tambahan)

---

## Instalasi

### 1. Clone Repository

```bash
git clone <url-repo>
cd si-monika
```

### 2. Setup Otomatis

```bash
composer setup
```

Perintah ini akan secara otomatis:
1. `composer install` — Install dependensi PHP
2. Copy `.env.example` → `.env` (jika belum ada)
3. `php artisan key:generate` — Generate application key
4. `php artisan migrate --force` — Jalankan migrasi database
5. `npm install --ignore-scripts` — Install dependensi Node.js
6. `npm run build` — Build aset frontend (Vite + Tailwind)

### 3. Seed Database

```bash
php artisan db:seed
```

Menjalankan seeder berikut secara berurutan:
- `RoleSeeder` — 5 role (super_admin, admin_promosi, direktur, wakil_direktur, divisi_keuangan)
- `UserSeeder` — 5 akun pengguna
- `SaluranPromosiSeeder` — 14 saluran promosi
- `DummyDataSeeder` — Data contoh lengkap (campaign, anggaran, KPI, matrik iklan, dokumentasi, feedback, audit log)

### 4. Jalankan Development Server

```bash
composer dev
```

Perintah ini menjalankan secara bersamaan (via `concurrently`):
- `php artisan serve` — Web server (http://localhost:8000)
- `php artisan queue:listen --tries=1 --timeout=0` — Queue worker untuk notifikasi
- `php artisan pail --timeout=0` — Log viewer real-time
- `npm run dev` — Vite dev server (hot reload)

Akses aplikasi di: **http://localhost:8000/admin/login**

---

## Akun Pengguna (Default)

Semua akun menggunakan password: **`password`**

| # | Nama Lengkap | Username | Email | Role | Deskripsi |
|---|---|---|---|---|---|
| 1 | Tim LSI (Super Admin) | `lsi_admin` | `lsi@simonika.local` | `super_admin` | Super Administrator — akses penuh ke semua fitur dan pengaturan role |
| 2 | Admin Promosi | `admin_promosi` | `admin.promosi@simonika.local` | `admin_promosi` | Staf Operasional — membuat campaign, input matrik iklan, kelola anggaran |
| 3 | Direktur | `direktur` | `direktur@simonika.local` | `direktur` | Manajemen Eksekutif — submit feedback, review performa campaign |
| 4 | Wakil Direktur | `wakil_direktur` | `wadir@simonika.local` | `wakil_direktur` | Manajer Taktis — review anggaran, berikan evaluasi campaign |
| 5 | Divisi Keuangan | `divisi_keuangan` | `keuangan@simonika.local` | `divisi_keuangan` | Auditor & Verifikator — approve/tolak/realisasi anggaran |

---

## Struktur Project

```
si-monika/
├── app/
│   ├── Concerns/
│   │   └── Exportable.php                    # Trait validasi tanggal untuk export
│   ├── Console/Commands/
│   │   └── CheckKpiDeadlines.php             # Command: cek deadline KPI (H-3, H-1)
│   ├── Filament/
│   │   ├── Exports/
│   │   │   ├── AnggaranExporter.php          # Export data anggaran ke Excel
│   │   │   ├── CampaignExporter.php          # Export data campaign ke Excel
│   │   │   └── ExecutiveSummaryExporter.php  # Export ringkasan eksekutif ke Excel
│   │   ├── Pages/
│   │   │   ├── CampaignAnalytics.php         # Halaman analitik campaign
│   │   │   ├── EvaluationForm.php            # Form evaluasi (Direktur/Wakil Direktur)
│   │   │   ├── ExecutiveDashboard.php        # Dashboard eksekutif utama
│   │   │   └── ReportingCenter.php           # Pusat export PDF/Excel
│   │   ├── Resources/
│   │   │   ├── Anggarans/                    # Manajemen anggaran (budget)
│   │   │   ├── AuditLogs/                    # Log audit (read-only viewer)
│   │   │   ├── Campaigns/                    # Manajemen campaign
│   │   │   ├── DokumentasiKegiatans/         # Dokumentasi kegiatan
│   │   │   ├── Feedback/                     # Feedback dari Direksi
│   │   │   ├── KpiParameters/                # Parameter KPI
│   │   │   ├── MatrikIklanHarians/           # Input matrik iklan harian
│   │   │   ├── Roles/                        # Manajemen role (Shield)
│   │   │   ├── SaluranPromosis/              # Master data saluran promosi
│   │   │   └── Users/                        # Manajemen pengguna
│   │   └── Widgets/
│   │       ├── BudgetStatusChart.php         # Chart status anggaran
│   │       ├── CampaignAnalyticsTable.php    # Tabel analitik campaign
│   │       ├── HighestBurnRateWidget.php     # Top 3 campaign tertinggi burn rate
│   │       ├── KpiTrendChart.php             # Chart trend KPI
│   │       ├── RecommendationWidget.php      # Widget rekomendasi otomatis
│   │       └── TopPerformerWidget.php        # Top 3 campaign terbaik
│   ├── Http/Responses/
│   │   └── LoginResponse.php                 # Redirect ke /admin setelah login
│   ├── Models/                               # 9 model domain
│   │   ├── Anggaran.php                      # Anggaran/budget dengan workflow
│   │   ├── AuditLog.php                      # Log audit append-only
│   │   ├── Campaign.php                      # Campaign (entitas pusat)
│   │   ├── DokumentasiKegiatan.php           # Dokumentasi kegiatan campaign
│   │   ├── Feedback.php                      # Feedback (immutable setelah lock)
│   │   ├── KpiParameter.php                  # Parameter/target KPI
│   │   ├── MatrikIklanHarian.php             # Data iklan harian per saluran
│   │   ├── SaluranPromosi.php                # Master saluran promosi
│   │   └── User.php                          # Pengguna dengan role
│   ├── Notifications/
│   │   ├── BudgetApprovalNotification.php    # Notifikasi approve/tolak/realisasi anggaran
│   │   ├── KpiDeadlineNotification.php       # Notifikasi deadline KPI (H-3, H-1)
│   │   └── NewFeedbackNotification.php       # Notifikasi feedback baru dari Direksi
│   ├── Observers/                            # 6 observer (auto audit trail)
│   │   ├── AnggaranObserver.php
│   │   ├── CampaignObserver.php
│   │   ├── DokumentasiKegiatanObserver.php
│   │   ├── FeedbackObserver.php
│   │   ├── KpiParameterObserver.php
│   │   └── MatrikIklanHarianObserver.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── Filament/AdminPanelProvider.php   # Konfigurasi panel Filament
│   └── Services/
│       ├── CampaignAnalyticsService.php      # Skor campaign + rekomendasi
│       ├── DashboardService.php              # Agregasi data dashboard (cache 5 menit)
│       ├── KpiAchievementService.php         # Mesin perhitungan KPI
│       └── ReportingService.php              # Generate laporan PDF
├── config/
│   ├── database.php                          # SQLite sebagai default
│   ├── filament-shield.php                   # Konfigurasi RBAC
│   └── permission.php                        # Konfigurasi Spatie Permission
├── database/
│   ├── database.sqlite                       # File SQLite
│   ├── factories/                            # 9 model factory
│   ├── migrations/                           # 14 migrasi
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── SaluranPromosiSeeder.php
│       └── DummyDataSeeder.php
├── resources/views/
│   ├── filament/dashboard/                   # Blade: activity-list, alert-list
│   ├── filament/reports/                     # Blade: campaign-report, executive-summary
│   └── welcome.blade.php
├── routes/
│   ├── web.php                               # Redirect / → /admin/login
│   └── console.php                           # Schedule: monika:check-kpi-deadlines
└── tests/
    ├── Feature/
    └── Unit/
```

---

## Perintah yang Tersedia

| Perintah | Fungsi |
|---|---|
| `composer setup` | Setup awal (install deps, .env, key, migrate, npm install, build) |
| `composer dev` | Jalankan server + queue + pail + vite dev secara bersamaan |
| `composer test` | Clear config cache lalu jalankan PHPUnit |
| `./vendor/bin/pint` | PHP code style fixer (Laravel Pint) |
| `php artisan db:seed` | Seed database dengan data dummy |
| `php artisan monika:check-kpi-deadlines` | Cek & kirim notifikasi deadline KPI |
| `npm run build` | Build aset frontend untuk production |
| `npm run dev` | Jalankan Vite dev server dengan hot reload |
| `php artisan test --filter <TestName>` | Jalankan test spesifik |

---

## Arsitektur Sistem

### Alur Data

```
┌─────────────┐     ┌─────────────┐     ┌──────────────────┐
│  Campaign    │────▶│  Anggaran   │────▶│  Workflow        │
│  (dibuat)    │     │  (diajukan) │     │  Approval        │
└─────────────┘     └─────────────┘     └──────────────────┘
       │                                       │
       ▼                                       ▼
┌─────────────────┐                    ┌──────────────────┐
│ Matrik Iklan    │                    │  Anggaran        │
│ Harian          │                    │  (Approved/      │
│ (reach, imp,    │                    │   Realized)      │
│  click)         │                    └──────────────────┘
└─────────────────┘
       │
       ▼
┌─────────────────┐     ┌──────────────────┐     ┌────────────────┐
│ KPI Achievement │────▶│ Campaign         │────▶│ Rekomendasi    │
│ Service         │     │ Analytics        │     │ Auto-label     │
│ (perhitungan)   │     │ (skoring)        │     │                │
└─────────────────┘     └──────────────────┘     └────────────────┘
                               │
                               ▼
                        ┌──────────────────┐
                        │ Dashboard        │
                        │ Eksekutif        │
                        │ (chart, alert,   │
                        │  top performers) │
                        └──────────────────┘
                               │
                               ▼
                        ┌──────────────────┐
                        │ Reporting Center │
                        │ (PDF / Excel)    │
                        └──────────────────┘
```

### Role & Akses

| Role | Keterangan | Akses Utama |
|---|---|---|
| `super_admin` | Tim LSI — Super Administrator | Semua fitur, manajemen role & user |
| `admin_promosi` | Staf Operasional | CRUD campaign, input matrik iklan, kelola anggaran, dokumentasi |
| `direktur` | Manajemen Eksekutif | Dashboard, analitik, feedback (locked), review performa |
| `wakil_direktur` | Manajer Taktis | Dashboard, analitik, evaluasi, review anggaran |
| `divisi_keuangan` | Auditor & Verifikator | Approve/tolak/realisasi anggaran, audit log |

### Workflow Anggaran

```
Draft ──▶ Submit ──▶ Review ──▶ Approve ──▶ Realisasi ──▶ Closed
                       │
                       ▼
                     Tolak
```

- **Draft** — Anggaran baru dibuat, bisa diedit
- **Submit** — Diajukan untuk review
- **Review** — Dalam proses review oleh Wakil Direktur
- **Approve** — Disetujui oleh Divisi Keuangan
- **Realisasi** — Anggaran mulai direalisasikan
- **Closed** — Realisasi selesai, sisa saldo final
- **Tolak** — Ditolak (dengan alasan penolakan)

### Rekomendasi Otomatis

Sistem menghitung skor campaign menggunakan formula:

```
Skor = (KPI Score × 40%) + (Budget Score × 30%) + (ROAS Score × 30%)
```

| Label | Kriteria |
|---|---|
| **Layak Diperluas** | Skor ≥ 75, KPI tercapai, anggaran within tolerance |
| **Perlu Evaluasi** | Skor 50-74, ada indikator yang perlu perbaikan |
| **Wajib Dihentikan** | Skor < 50, atau anggaran over-budget signifikan |

---

## Data Dummy

Setelah menjalankan `php artisan db:seed`, database akan terisi dengan:

| Data | Jumlah | Keterangan |
|---|---|---|
| Campaign | 8 | 6 Aktif, 2 Non-Aktif (tipe Online/Offline/Hybrid) |
| Anggaran | 14 | Semua status workflow (Draft s/d Closed + Tolak) |
| KPI Parameter | 3-5 per campaign | CTR, Reach, Impression, Click, ROAS |
| Matrik Iklan Harian | Ratusan baris | Data harian untuk campaign aktif, 2-4 saluran |
| Saluran Promosi | 14 | Meta Ads, Google Ads, TikTok, YouTube, dll. |
| Dokumentasi | 10 | Foto, video, dokumen dari berbagai kegiatan |
| Feedback | 8 | Campuran locked (immutable) dan unlocked |
| Audit Log | 15 | Login, Create, Edit, Delete, Approval, Export, Feedback |

---

## Saluran Promosi (Default)

| # | Nama Saluran |
|---|---|
| 1 | Meta Ads (Facebook & Instagram) |
| 2 | Google Ads (Search & Display) |
| 3 | TikTok Ads |
| 4 | YouTube Ads |
| 5 | X (Twitter) Ads |
| 6 | LinkedIn Ads |
| 7 | Spotify Ads |
| 8 | Billboard / Spanduk Fisik |
| 9 | Kegiatan Lapangan (Event) |
| 10 | Flyer / Brosur |
| 11 | SMS Blast |
| 12 | Email Marketing |
| 13 | WhatsApp Broadcast |
| 14 | Lainnya |

---

## Notifikasi

Sistem mengirim notifikasi database (via queue) untuk:

| Notifikasi | Trigger | Penerima |
|---|---|---|
| **BudgetApprovalNotification** | Anggaran di-approve/tolak/realisasi | Admin Promosi |
| **KpiDeadlineNotification** | Campaign mendekati deadline (H-3, H-1) | Pemilik Campaign |
| **NewFeedbackNotification** | Feedback baru dari Direksi | Admin Promosi |

Deadline KPI diperiksa otomatis setiap hari jam 08:00 via scheduled command `monika:check-kpi-deadlines`.

---

## Testing

### Konfigurasi

- **Framework**: PHPUnit 12.x
- **Database**: SQLite in-memory (`:memory:`)
- **Queue**: Sync (testing langsung)
- **Cache**: Array

### Menjalankan Test

```bash
# Jalankan semua test
composer test

# Jalankan test spesifik
php artisan test --filter TestName

# Jalankan test unit saja
php artisan test --testsuite=Unit

# Jalankan test feature saja
php artisan test --testsuite=Feature
```

---

## Environment Variables

Variabel penting di `.env` (ditangani otomatis oleh `composer setup`):

| Variabel | Default | Keterangan |
|---|---|---|
| `APP_NAME` | `SI-MONIKA` | Nama aplikasi |
| `APP_ENV` | `local` | Environment (local/production) |
| `APP_KEY` | (auto-generated) | Encryption key |
| `APP_DEBUG` | `true` | Debug mode |
| `APP_URL` | `http://localhost` | URL aplikasi |
| `DB_CONNECTION` | `sqlite` | Database driver |
| `SESSION_DRIVER` | `database` | Session storage |
| `SESSION_LIFETIME` | `30` | Session timeout (menit) |
| `QUEUE_CONNECTION` | `database` | Queue driver |
| `CACHE_STORE` | `database` | Cache driver |

---

## Changelog

### v1.1.0 — Perbaikan & Optimasi (Commit ke-2)

**Bug Fix:**
- Perbaiki badge warna `format_file` di DokumentasiKegiatansTable (sesuaikan dengan enum DB: Foto/Video/Dokumen/Lainnya)
- Perbaiki duplicate key warna di AuditLogsTable (setiap jenis aktivitas punya warna unik)

**Performance:**
- Refactor `KpiAchievementService` — gunakan `SUM()` SQL alih-alih load semua rows ke PHP
- Tambah eager loading di `CampaignAnalyticsService::analyzeAllActive()`
- Fix N+1 queries di `DashboardService::getSummaryMetrics()`, `getMonthlyTrendData()`, `getSystemAlerts()`
- Tambah eager loading di `ReportingService::getSummaryData()`
- Tambah database indexes untuk performa query:
  - `matrik_iklan_harians.tanggal_input`
  - `anggarans.status_workflow`
  - `audit_logs.timestamp`
  - `audit_logs.jenis_aktivitas` + `audit_logs.nama_modul` (composite)

**Security & UX:**
- Aktifkan session encryption (`SESSION_ENCRYPT=true`)
- Aktifkan secure cookie (`SESSION_SECURE_COOKIE=true`)
- Tambah double-submit prevention pada PDF generation di ReportingCenter

### v1.0.0 — Initial Prototype UI (Commit ke-1)

- Setup Laravel 13 + Filament 5
- 9 Model Eloquent dengan relasi dan SoftDeletes
- 10 Filament Resources dengan CRUD lengkap
- 4 Custom Pages (ExecutiveDashboard, CampaignAnalytics, ReportingCenter, EvaluationForm)
- 6 Widgets (KPI Trend, Budget Status, Top Performer, Burn Rate, Recommendation, Analytics Table)
- 4 Services (KpiAchievement, CampaignAnalytics, Dashboard, Reporting)
- 6 Observers untuk audit trail otomatis
- 3 Notifikasi database (Budget Approval, KPI Deadline, Feedback Baru)
- Workflow Anggaran 7 tahap
- RBAC via Filament Shield (5 role)
- Export PDF & Excel
- Data dummy lengkap (8 campaign, 14 anggaran, 14 saluran promosi)

---

## License

MIT License
