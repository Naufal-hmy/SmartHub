# Smart-Hub Management System (UTS Project)

Sistem Manajemen Smart-Hub ini dirancang untuk mengelola peminjaman ruang kerja dan peralatan studio bagi komunitas kreatif. Proyek ini dibangun menggunakan Laravel 13 sebagai bagian dari UTS Pemrograman Fullstack.

## 🔑 Kredensial Login (Testing)

Silakan gunakan akun berikut untuk menguji fitur Role-Based Access:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` |
| **Member** | `member@gmail.com` | `password` |

## 🗄️ Basis Data (MySQL)

Sistem ini menggunakan migrasi Laravel untuk mengelola skema database.

### Instalasi Awal:
1. Jalankan `composer install`.
2. Salin `.env.example` menjadi `.env` dan sesuaikan koneksi DB.
3. Jalankan `php artisan key:generate`.
4. Jalankan `php artisan migrate --seed` untuk membuat tabel dan data awal.

### Hasil Export Database (.sql):
Jika Anda membutuhkan file export database manual, silakan letakkan di direktori berikut:
`database/sql/smart_hub_db.sql`

## ✨ Fitur Utama (Standard UTS)

- **Manajemen Inventaris**: CRUD lengkap untuk peralatan dan gedung studio.
- **Approval System**: Alur persetujuan Admin untuk setiap permohonan pinjam dari member.
- **Tampilan Tablet (Member UI)**: Antarmuka khusus member yang touch-friendly untuk check-in/out di lokasi.
- **Anti-Overlap Logic**: Pencegahan cerdas jadwal tumpang tindih pada alat yang sama.
- **Auto-Available**: Fitur otomatis mengembalikan status alat jika waktu peminjaman telah habis.
- **Keamanan API**: Autentikasi menggunakan Laravel Sanctum untuk proses check-in tablet yang aman.

## 🚀 Strategi Pengembangan (Git Strategy)

Proyek ini mengikuti strategi **Git Flow**:
- Branch `main`: Kode produksi stabil.
- Branch `feature/*`: Untuk pengembangan fitur paralel (misal: Notifikasi Email).
- Merge dilakukan melalui Pull Request setelah melalui proses testing.

tes

---
**Dibuat untuk UTS Pemrograman Fullstack - Semester 6**
