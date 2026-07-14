# TA Productivity Platform — MVP

Aplikasi internal untuk menghilangkan pekerjaan administratif tim Talent Acquisition.
Lihat dokumen lengkap di folder `docs/`:

- `PRD_TA_Productivity_Platform.md` — requirement lengkap & fasing modul
- `ERD_MVP.mermaid` — struktur database (buka di https://mermaid.live atau editor dengan plugin Mermaid)
- `DEPLOYMENT_GUIDE.md` — cara menyatukan kode ini dengan skeleton Laravel 12 dan menjalankan via Docker
- `USER_MANUAL.md` — panduan pemakaian untuk setiap role

## Struktur folder

```
backend/    Kode custom Laravel API (migrations, models, controllers, routes, tests)
frontend/   React + TypeScript app (Vite)
docker/     Konfigurasi Nginx untuk backend
docs/       PRD, ERD, deployment guide, user manual
docker-compose.yml
```

## Quick start

```bash
# Baca docs/DEPLOYMENT_GUIDE.md dulu — backend/ perlu digabung dengan
# skeleton Laravel 12 resmi sebelum bisa di-build.
docker compose build
docker compose up -d
```

Modul MVP yang sudah diimplementasikan: Vacancy Management, Candidate Pipeline, Interview Management,
Reminder Automation, Recruitment Dashboard, Monitoring Center. Modul lanjutan (Probation Evaluation,
KPI Monitoring, Document Management, Dashboard Eksekutif, AI Features) ada di roadmap PRD bagian 4.
