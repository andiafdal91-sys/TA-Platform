# Deployment Guide — TA Productivity Platform (MVP)

## 1. Isi Paket Ini

Paket ini berisi **kode custom aplikasi** (migration, model, controller, routes, RBAC middleware, tes, konfigurasi Docker) untuk 6 modul MVP:
Vacancy Management, Candidate Pipeline, Interview Management, Reminder Automation (struktur data + scheduling), Recruitment Dashboard, dan Monitoring Center.

**Catatan penting:** `backend/` berisi kode aplikasi Laravel, **bukan** hasil `laravel new` yang lengkap (file inti seperti `artisan`, `public/index.php`, `config/app.php` default, dsb belum di-generate di sini). Sebelum deploy, gabungkan kode ini ke dalam skeleton Laravel 12 resmi — langkah tepatnya ada di bagian 3.

## 2. Prasyarat

- Docker & Docker Compose v2
- Akses internet ke `packagist.org` (composer) dan `registry.npmjs.org` (npm) saat build image
- (Opsional, untuk fitur penuh) Kredensial Outlook/Google Calendar API, WhatsApp Business API, webhook Microsoft Teams

## 3. Menyatukan dengan Skeleton Laravel 12

```bash
# 1. Buat skeleton Laravel resmi di folder terpisah
composer create-project laravel/laravel laravel-skeleton "12.*"

# 2. Salin file inti yang belum ada di paket ini
cp -r laravel-skeleton/artisan laravel-skeleton/public laravel-skeleton/storage \
      laravel-skeleton/config/app.php laravel-skeleton/config/database.php \
      laravel-skeleton/config/sanctum.php laravel-skeleton/config/cache.php \
      laravel-skeleton/config/queue.php laravel-skeleton/config/session.php \
      backend/

# 3. Install Sanctum (paket auth token yang dipakai AuthController)
cd backend
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 4. Pastikan config/services.php hasil publish digabung dengan yang sudah ada di paket ini
#    (tambahkan kembali blok calendar/whatsapp/teams jika ter-overwrite)
```

## 4. Konfigurasi Environment

```bash
cp backend/.env.example backend/.env
php artisan key:generate --env=backend/.env   # atau generate manual lalu isi APP_KEY
```

Isi minimal yang wajib diubah sebelum deploy:
- `DB_PASSWORD` — jangan pakai default `change_me`
- `APP_URL` dan `FRONTEND_URL` — sesuaikan domain produksi
- `SANCTUM_STATEFUL_DOMAINS` — domain frontend produksi (tanpa `https://`)
- `MAIL_*` — kredensial SMTP untuk reminder email (Modul 9)

Fitur berikut **nonaktif secara default** (`*_ENABLED=false`) dan bisa dinyalakan saat integrasi pihak ketiga siap:
`CALENDAR_ENABLED`, `WHATSAPP_API_ENABLED`, `TEAMS_WEBHOOK_ENABLED`.

## 5. Menjalankan dengan Docker Compose

```bash
docker compose build
docker compose up -d
```

Service yang berjalan:
| Service | Fungsi | Port |
|---|---|---|
| `db` | PostgreSQL | 5432 |
| `app` | Laravel API (php-fpm) — otomatis migrate + seed saat start | - |
| `webserver` | Nginx di depan `app` | 8000 |
| `queue` | Worker untuk reminder & job async (`GenerateProbationSchedule`, dll) | - |
| `scheduler` | Menjalankan `php artisan schedule:run` tiap menit (perlu untuk reminder H-1) | - |
| `frontend` | React app (build statis via Nginx) | 3000 |

Setelah naik, cek:
```bash
curl http://localhost:8000/up      # Laravel health check
open http://localhost:3000         # Frontend
```

## 6. Akun Demo (dari DemoDataSeeder)

Semua akun demo memakai password `password` — **wajib diganti/dihapus sebelum go-live**.

| Email | Role |
|---|---|
| ta@example.com | Talent Acquisition |
| hrmanager@example.com | HR Manager |
| hiringmanager@example.com | Hiring Manager |
| interviewer@example.com | Interviewer |
| depthead@example.com | Department Head |
| director@example.com | Director |

## 7. Menjalankan Test

```bash
docker compose exec app php artisan test
```

Test yang tersedia: alur approval vacancy (`VacancyWorkflowTest`) dan transisi pipeline kandidat (`CandidatePipelineTest`). Keduanya memvalidasi RBAC (role yang salah mendapat 403) dan pencatatan history otomatis.

## 8. Reminder Otomatis (Modul 9) — Cara Kerja

`InterviewController` membuat baris `reminders` (H-1 hari & H-1 jam) saat interview dijadwalkan. Untuk benar-benar mengirim reminder tersebut pada waktunya, tambahkan scheduled command di `routes/console.php`:

```php
Schedule::command('reminders:send-due')->everyFiveMinutes();
```

Command `reminders:send-due` (perlu dibuat sesuai kebutuhan channel: email dulu di MVP, WhatsApp/Teams menyusul) membaca `reminders` yang `status = pending` dan `scheduled_at <= now()`, mengirim, lalu update `sent_at` dan `status = sent`.

## 9. Checklist Sebelum Go-Live

- [ ] Ganti semua password demo / hapus akun demo
- [ ] `APP_DEBUG=false`, `APP_ENV=production`
- [ ] HTTPS aktif di depan Nginx (reverse proxy / load balancer terpisah, tidak termasuk di compose ini)
- [ ] Backup otomatis untuk volume `db_data`
- [ ] Kredensial calendar/WhatsApp/Teams diisi jika modul tersebut ingin dipakai penuh
- [ ] Review kebijakan retensi `activity_logs` (tabel ini akan terus tumbuh)

## 10. Roadmap Setelah MVP

Fase 2 (Probation Evaluation, KPI Monitoring, Document Management, Dashboard Eksekutif) dan Fase 3 (AI Features) belum termasuk di paket ini — lihat PRD bagian 4 untuk urutan pengerjaannya. Struktur `activity_logs`, `notifications`, dan `reminders` sudah dirancang generik agar modul-modul tersebut tinggal menambah `reference_type` baru tanpa migration besar.
