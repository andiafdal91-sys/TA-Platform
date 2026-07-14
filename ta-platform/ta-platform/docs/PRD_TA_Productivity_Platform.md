# Product Requirement Document (PRD)
## Talent Acquisition Productivity Platform

**Versi:** 1.0
**Status:** Draft untuk review
**Tanggal:** 14 Juli 2026

---

## 1. Latar Belakang & Tujuan

Tim Talent Acquisition (TA) saat ini menghabiskan sebagian besar waktu untuk pekerjaan administratif berulang: rekap Excel, follow-up manual via chat, penjadwalan interview manual, dan monitoring status yang tersebar di banyak file. Aplikasi ini dibangun **bukan sebagai ATS/HRIS generik**, melainkan sebagai *productivity layer* yang menghilangkan pekerjaan administratif sehingga tim TA bisa fokus ke sourcing, interview, employer branding, dan strategic hiring.

**Prinsip inti:** *Input sekali, digunakan berkali-kali.*

**Target keberhasilan (Success Metrics):**
| Metrik | Baseline (asumsi awal) | Target |
|---|---|---|
| Waktu admin per rekruter/minggu | ~15 jam | ≤ 4-5 jam (turun ≥70%) |
| Jumlah file Excel aktif untuk tracking | banyak & tersebar | 0 (digantikan dashboard) |
| Reminder manual via chat/WA pribadi | rutin harian | 0 (semua otomatis via sistem) |
| Waktu update dashboard ke manajemen | manual, berkala | real-time, on-demand |

> Catatan: angka baseline perlu dikonfirmasi dengan data aktual tim TA sebelum dijadikan KPI resmi proyek.

---

## 2. Non-Goals (Batasan Lingkup)

Agar scope tidak melebar, aplikasi ini **tidak** akan:
- Menggantikan payroll, absensi, atau administrasi kepegawaian penuh (bukan HRIS).
- Menyediakan job board publik / career site untuk kandidat eksternal (fokus internal tool).
- Menangani kontrak legal secara penuh (e-signature bisa integrasi pihak ketiga di fase lanjut, bukan dibangun sendiri).

---

## 3. Role & RBAC

| Role | Akses Utama |
|---|---|
| Talent Acquisition | Full akses modul rekrutmen, buat vacancy, kelola pipeline, jadwal interview |
| HR Manager | Approval vacancy, review KPI, akses semua dashboard |
| Hiring Manager | Approval kebutuhan posisi di departemennya, lihat pipeline kandidat departemennya |
| Interviewer | Isi form penilaian interview, lihat jadwal sendiri |
| Department Head | Isi KPI departemen, lihat dashboard departemennya |
| Director | Read-only, akses Dashboard Eksekutif saja |

RBAC diterapkan di level modul **dan** level data (row-level: user hanya lihat data departemen/vacancy yang relevan, kecuali role dengan akses global).

---

## 4. Fasing (MVP → Fase 2)

Karena scope penuh (10 modul + AI) besar, dibangun bertahap. Prioritas ditentukan dari **dampak langsung ke pengurangan kerja admin** dan **ketergantungan antar modul**.

### MVP (Fase 1) — fondasi + penghilang admin terbesar
1. **Vacancy Management** — tanpa ini tidak ada data untuk modul lain.
2. **Candidate Pipeline** — inti proses rekrutmen, drag & drop status.
3. **Interview Management** — penyebab admin terbesar (jadwal manual, form Excel/Word).
4. **Reminder Automation** — cross-cutting, dibutuhkan modul 2 & 3 agar "reminder manual via chat" benar-benar hilang sejak MVP.
5. **Recruitment Dashboard** — visibilitas real-time, pengganti rekap Excel.
6. **Monitoring Center** — agregasi semua yang perlu ditindaklanjuti dalam satu halaman.

### Fase 2 — perluasan siklus hidup karyawan & governance
7. New Employee Evaluation (Probation)
8. KPI Monitoring
9. Document Management (Employee Digital Folder)
10. Dashboard Eksekutif

### Fase 3 — AI & optimisasi
- Semua AI Features (ringkasan interview/probation, rekomendasi, insight bottleneck, executive summary otomatis)
- Integrasi WhatsApp API & Teams penuh (MVP bisa mulai dengan Email + In-App Notification dulu, WA/Teams menyusul karena butuh setup API pihak ketiga)

---

## 5. Spesifikasi Modul

### 5.1 Recruitment Dashboard (MVP)
**Tujuan:** Visibilitas real-time tanpa rekap manual.
**Data ditampilkan:** Vacancy Open/Closed, Time to Fill, Time to Hire, Candidate Pipeline (funnel), Offer Accepted/Declined, Candidate Join/Withdraw, Aging Vacancy, Hiring Progress per Department.
**Sumber data:** Dihitung otomatis dari event di Modul Vacancy Management & Candidate Pipeline (bukan input manual).
**Acceptance Criteria:**
- Dashboard update dalam ≤5 detik setelah perubahan status kandidat/vacancy.
- Filter per departemen, per rekruter, per periode.
- Semua angka bisa di-drill-down ke daftar detail.

### 5.2 Vacancy Management (MVP)
**Field:** Position, Department, Hiring Manager, Target Join Date, Priority, Employment Type, Reason Hiring, Budget, Status.
**Workflow:** Draft → Approval HR Manager → Approval Director (opsional, tergantung threshold budget/level) → Vacancy Active → Recruitment Process → Closed.
**Acceptance Criteria:**
- Approval berbasis role, dengan notifikasi otomatis ke approver berikutnya.
- Status berubah otomatis saat approval selesai (tidak ada update manual).
- History approval tersimpan (siapa, kapan, keputusan, catatan).

### 5.3 Candidate Pipeline (MVP)
**Status (drag & drop):** Applied → Screening → HR Interview → User Interview → Technical Test → Offering → Medical Check Up → Hiring → Join → Rejected.
**Efek otomatis setiap perpindahan status:**
- Update dashboard real-time.
- Catat history (siapa memindahkan, kapan, dari status apa ke apa).
- Kirim notifikasi ke pihak terkait (kandidat/interviewer/hiring manager sesuai konteks status).
- Hitung ulang KPI rekrutmen terkait (time in stage, conversion rate).
**Acceptance Criteria:**
- Perpindahan status via drag & drop di UI kanban, tanpa perlu form terpisah.
- Rejected wajib isi alasan (dropdown + catatan opsional) untuk data insight.

### 5.4 Interview Management (MVP)
**Fitur:** Penjadwalan interview, sinkronisasi Outlook/Google Calendar, undangan otomatis ke kandidat & interviewer, reminder H-1 dan H-1 jam, form penilaian digital, rekap hasil otomatis.
**Acceptance Criteria:**
- Sekali jadwal dibuat → invite calendar + email otomatis terkirim ke semua pihak, tanpa TA perlu kirim manual.
- Form penilaian interview wajib diisi sebelum kandidat bisa dipindah ke status berikutnya (validasi sistem, bukan kepatuhan manual).
- Hasil interview otomatis terekap dan tampil di profil kandidat.

### 5.5 Reminder Automation (MVP, cross-cutting)
**Cakupan reminder:** Jadwal interview, probation, KPI, offering letter, target join date, kontrak, dokumen belum lengkap.
**Channel:** Email, Microsoft Teams, WhatsApp API, In-App Notification (WA/Teams bisa menyusul di iterasi berikutnya bila integrasi pihak ketiga belum siap; Email + In-App wajib ada sejak awal).
**Acceptance Criteria:**
- Reminder terjadwal otomatis berbasis event/tanggal, tanpa trigger manual dari user.
- User bisa lihat log reminder apa saja yang sudah terkirim (audit trail).

### 5.6 Monitoring Center (MVP)
**Isi:** Probation jatuh tempo, KPI belum diisi, vacancy lewat SLA, interview hari ini, offering belum respons, kandidat belum dijadwalkan interview, kontrak segera berakhir.
**Acceptance Criteria:**
- Satu halaman, semua item actionable (klik langsung ke record terkait).
- Bisa di-assign/ditindaklanjuti langsung dari halaman ini (tidak perlu pindah ke modul lain untuk aksi cepat).

### 5.7 New Employee Evaluation / Probation (Fase 2)
Auto-generate jadwal evaluasi 30/60/90 hari saat kandidat "Join", reminder ke supervisor, form evaluasi digital, skor otomatis, riwayat tersimpan.

### 5.8 KPI Monitoring (Fase 2)
TA buat periode KPI → Department Manager isi KPI + evidence → HR review → status (Belum Diisi/Sedang Direview/Disetujui/Ditolak/Terlambat) → reminder otomatis ke yang belum isi.

### 5.9 Document Management (Fase 2)
Employee Digital Folder per kandidat/karyawan: CV, Interview Result, Offering Letter, PKWT, PKWTT, KTP, NPWP, BPJS, Ijazah, Sertifikat. Fitur: drag & drop upload, preview, version history, full text search, download, activity log.

### 5.10 Dashboard Eksekutif (Fase 2)
Recruitment Progress, Hiring Performance, Time to Fill, Candidate Source Effectiveness, KPI Completion Rate, Probation Status, Outstanding Tasks, HR Workload — read-only untuk Director.

### 5.11 AI Features (Fase 3)
Ringkasan hasil interview & evaluasi probation, rekomendasi kelulusan probation, laporan HR bulanan otomatis, insight bottleneck recruitment, deteksi keterlambatan KPI, executive summary otomatis.
**Catatan implementasi:** Setiap output AI (rekomendasi, ringkasan) ditandai sebagai *draft/assist*, bukan keputusan final — tetap butuh konfirmasi manusia (HR/Hiring Manager), terutama untuk rekomendasi kelulusan probation.

---

## 6. Automation Rule Contoh (End-to-End)

```
Candidate Join
   ↓
Generate Employee Record (auto, dari data kandidat — tidak input ulang)
   ↓
Generate Probation Schedule (30/60/90 hari)
   ↓
Generate Reminder (ke supervisor, sesuai jadwal)
   ↓
Generate Evaluation Form (siap diisi saat jatuh tempo)
   ↓
Update Dashboard (real-time, tanpa aksi manual tambahan)
```

Prinsip: begitu satu event terjadi (misal status → "Join"), seluruh rantai berikutnya jalan otomatis tanpa re-entry data.

---

## 7. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|---|---|
| Performance | Dashboard load ≤2 detik untuk data hingga beberapa ribu kandidat aktif |
| Availability | Target 99% (internal tool, jam kerja kritis) |
| Security | JWT auth, RBAC row-level, enkripsi dokumen sensitif (KTP/NPWP/BPJS) at rest |
| Audit | Semua perubahan status, approval, dan reminder tercatat di activity log |
| Skalabilitas | Arsitektur modular agar Fase 2 & 3 bisa ditambah tanpa refactor besar |
| Integrasi | Outlook/Google Calendar, WhatsApp Business API, Microsoft Teams (opsional, fase lanjut) |

---

## 8. Tech Stack

- **Backend:** Laravel 12
- **Frontend:** React + TypeScript
- **Database:** PostgreSQL
- **Auth:** JWT + RBAC
- **Deployment:** Docker

---

## 9. Output Proyek Selanjutnya (Roadmap Dokumen)

Setelah PRD ini disetujui, urutan pengerjaan berikutnya:

| Tahap | Output | Status |
|---|---|---|
| 1 | PRD | ✅ Selesai (dokumen ini) |
| 2 | Database ERD (untuk 6 modul MVP dulu) | Berikutnya |
| 3 | Use Case & Activity Diagram (MVP) | Menyusul |
| 4 | Wireframe UI/UX (MVP) | Menyusul |
| 5 | REST API Design (MVP) | Menyusul |
| 6 | Database Migration + Source Code Backend | Menyusul |
| 7 | Source Code Frontend | Menyusul |
| 8 | Testing | Menyusul |
| 9 | Deployment Guide (Docker) | Menyusul |
| 10 | User Manual | Menyusul |

Fase 2 & 3 (modul 7-11) akan dibuatkan dokumen serupa setelah MVP di atas selesai/stabil.

---

## 10. Open Questions (perlu keputusan Anda)

1. Approval Director untuk vacancy — apakah berdasarkan threshold budget tertentu, atau semua vacancy wajib?
2. WhatsApp Business API — sudah ada akun/provider (misal Twilio, Qontak, dll), atau perlu direkomendasikan?
3. Skala pengguna awal (berapa rekruter, berapa vacancy aktif per bulan) — untuk sizing infrastruktur.
4. Apakah ada sistem existing (HRIS/payroll) yang perlu diintegrasikan datanya (misal saat kandidat "Join")?
