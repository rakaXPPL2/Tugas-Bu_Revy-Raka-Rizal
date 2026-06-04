# Task Management System - Untuk Guru & Murid

Sistem manajemen tugas modern yang memungkinkan guru memberikan tugas kepada murid dan memantau progress pengumpulannya.

## Fitur Utama

### Guru
- Dashboard Home dengan statistik tugas
- Buat dan kelola tugas dengan deadline
- Upload foto instruksi/soal
- Pantau pengumpulan tugas dari murid
- Lihat status: Tepat Waktu, Telat, Belum Dikumpulkan
- Statistik dengan diagram/chart
- Lihat detail pengumpulan setiap murid

### Murid
- Dashboard Home dengan status tugas
- Lihat semua tugas yang tersedia
- Upload file/foto hasil tugas
- Tulis deskripsi tentang tugas
- Pantau status pengumpulan
- Statistik pengumpulan pribadi dengan chart

## Teknologi

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Charts:** Chart.js
- **Design:** Tema Singularity (colorful, modern)

## Setup Instructions

### 1. Database Setup

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Import file `database.sql`:
   - Klik tab "Import"
   - Pilih file `database.sql`
   - Klik "Go"

### 2. Persiapan Folder

File sudah tersusun di:
```
Laporan Tugas/
├── frontend/
│   ├── guru/
│   │   ├── home.php
│   │   ├── task.php
│   │   ├── statistik.php
│   │   ├── detail_task.php
│   │   ├── style.css
│   │   └── script.js
│   ├── murid/
│   │   ├── home.php
│   │   ├── task.php
│   │   ├── statistik.php
│   │   ├── detail_task.php
│   │   ├── style.css
│   │   └── script.js
│   └── assets/
│       └── uploads/ (untuk file tugas)
├── backend/
│   ├── config.php
│   └── logout.php
├── index.php (login)
├── register.php (daftar)
└── database.sql
```

### 3. Menjalankan Aplikasi

1. Tempatkan folder di: `C:\xampp\htdocs\Laporan Tugas\`
2. Buka browser: `http://localhost/Laporan%20Tugas/`
3. Login atau Register

## Akun Test

Jika ingin test, buat akun baru melalui halaman Register:
- Role: Guru atau Murid
- Email: Bebas (misal: guru@test.com, murid@test.com)
- Password: Bebas

## Navigasi

### Login
- Masukkan email dan password
- Klik "Login"

### Guru
- **Home:** Statistik dan tugas terbaru
- **Task:** Buat tugas baru, lihat list tugas, lihat detail pengumpulan
- **Statistik:** Diagram status pengumpulan, tabel riwayat

### Murid
- **Home:** Statistik personal, tugas aktif
- **Task:** Lihat semua tugas, kumpulkan tugas dengan foto + deskripsi
- **Statistik:** Diagram status personal, riwayat pengumpulan

## Struktur Database

### users
- id (PK)
- nama
- email
- password
- role (guru/murid)
- kelas
- foto_profil

### tasks
- id (PK)
- guru_id (FK)
- judul
- deskripsi
- kelas
- deadline
- tipe_tugas (foto/online)
- foto_instruksi
- created_at

### task_submissions
- id (PK)
- task_id (FK)
- murid_id (FK)
- file_path
- deskripsi
- status (belum/tepat_waktu/telat)
- submitted_at

### notifications
- id (PK)
- user_id (FK)
- tipe
- judul
- pesan
- dibaca
- created_at

### chats
- id (PK)
- pengirim_id (FK)
- penerima_id (FK)
- pesan
- created_at

## Fitur Keamanan (Sederhana)

- Password hashing dengan PHP
- Session management untuk login
- Role-based access control (RBAC)
- Validation pada form

## Notes

- File upload disimpan di `frontend/assets/uploads/`
- Pastikan folder uploads writable oleh server
- Maksimal file size bisa diatur di `php.ini`
- Database credentials ada di `backend/config.php`

## Troubleshooting

### Halaman Blank
- Cek error di `php.ini`: Error reporting
- Lihat console browser (F12)

### File Tidak Upload
- Cek permission folder `assets/uploads/`
- Cek ukuran file (max 5MB default PHP)

### Login Gagal
- Cek database sudah ter-import
- Cek credentials benar

## Contact & Support

Untuk bantuan atau pertanyaan, hubungi developer.

---

**Version:** 1.0  
**Last Updated:** 2026-06-03  
**Status:** Ready for Deployment
