# User Manual — TA Productivity Platform (MVP)

## 1. Masuk ke Aplikasi

Buka URL aplikasi (misalnya `https://ta-platform.perusahaan-anda.com`), masukkan email dan password. Setiap orang punya satu akun dengan satu role (Talent Acquisition, HR Manager, Hiring Manager, Interviewer, Department Head, atau Director) yang menentukan menu apa saja yang terlihat.

## 2. Dashboard

Halaman pertama yang muncul setelah login. Semua angka (vacancy open/closed, time to fill, pipeline kandidat, aging vacancy) **update otomatis** — tidak perlu refresh manual atau minta rekap ke siapa pun.

## 3. Vacancy Management (Talent Acquisition & HR Manager)

**Membuat permintaan rekrutmen (role: Talent Acquisition)**
1. Menu *Vacancy* → *+ Buat vacancy*.
2. Isi posisi, departemen, hiring manager, target join date, prioritas, jenis pekerjaan, alasan hiring, dan budget (opsional).
3. Klik *Simpan sebagai draft*.
4. Saat siap, buka daftar vacancy dan klik *Submit* — sistem otomatis mengirim ke HR Manager untuk persetujuan (dan ke Director jika budget di atas ambang batas).

**Menyetujui vacancy (role: HR Manager / Director)**
1. Buka menu *Vacancy* — vacancy yang menunggu persetujuan Anda muncul dengan tombol *Setujui* / *Tolak*.
2. Klik salah satu. Status vacancy berubah otomatis; tidak perlu update manual di tempat lain.

## 4. Candidate Pipeline (Talent Acquisition & HR Manager)

Papan kanban dengan 10 kolom status: Applied → Screening → HR Interview → User Interview → Technical Test → Offering → Medical Check Up → Hiring → Join → Rejected.

**Memindahkan kandidat:** cukup **seret kartu kandidat** dari satu kolom ke kolom lain. Begitu dilepas, sistem otomatis:
- Mencatat riwayat perpindahan (siapa, kapan, dari status apa).
- Mengirim notifikasi ke hiring manager/pihak terkait.
- Memperbarui angka di Dashboard.

Tidak ada form terpisah yang perlu diisi untuk update status — cukup drag & drop.

## 5. Interview Management (Talent Acquisition, Interviewer, Hiring Manager, HR Manager)

**Menjadwalkan interview (role: Talent Acquisition):** buat jadwal melalui menu *Interview*. Undangan kalender dan reminder H-1 hari & H-1 jam terkirim otomatis ke interviewer — tidak perlu kirim invite manual.

**Mengisi penilaian (role: Interviewer / Hiring Manager / HR Manager):**
1. Menu *Interview* → cari baris dengan status *scheduled* → klik *Isi penilaian*.
2. Isi skor (1–10), rekomendasi (strong hire / hire / no hire / strong no hire), dan catatan.
3. Klik *Simpan*. Hasil otomatis tersimpan di profil kandidat — tidak perlu kirim hasil via email/Excel terpisah.

## 6. Monitoring Center (Semua role)

Satu halaman berisi semua hal yang perlu ditindaklanjuti hari ini:
- Vacancy yang melewati SLA (lebih dari 30 hari aktif tanpa closed)
- Interview hari ini
- Offering yang belum ada respons lebih dari 3 hari
- Kandidat di tahap screening yang belum dijadwalkan interview

Cek halaman ini di awal hari sebagai pengganti membuka banyak file Excel terpisah.

## 7. Pertanyaan Umum

**Kenapa saya tidak bisa membuat vacancy?**
Hanya role Talent Acquisition yang bisa membuat vacancy baru. Role lain hanya bisa melihat atau menyetujui.

**Kenapa kandidat tidak bisa saya pindah ke status tertentu?**
Beberapa transisi mewajibkan data tambahan (misalnya alasan wajib diisi saat memindahkan ke *Rejected*).

**Reminder tidak masuk ke email/WhatsApp saya?**
Untuk MVP, reminder email aktif secara default. Reminder WhatsApp dan Microsoft Teams menyusul setelah integrasi API pihak ketiga diaktifkan oleh admin sistem — tanyakan ke tim IT/HR Ops jika channel ini dibutuhkan segera.

## 8. Bantuan

Jika menemukan bug atau data yang tidak sesuai, hubungi admin sistem (tim IT/HR Ops) dengan menyertakan: halaman yang diakses, waktu kejadian, dan tangkapan layar bila memungkinkan.
