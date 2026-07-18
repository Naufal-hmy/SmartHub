# Smart-Hub Management System

## Summary
Smart-Hub Management System adalah aplikasi berbasis web yang responsif untuk mengelola inventaris dan peminjaman alat laboratorium/kantor. Sistem ini memungkinkan *member* untuk mengajukan peminjaman alat, *ketua* (admin) untuk memberikan persetujuan dan mengatur jadwal, serta *superadmin* untuk mengelola seluruh master data secara komprehensif.

## Tech Stack
- **Backend:** Laravel (PHP)
- **Frontend:** Vue.js 3 (menggunakan Inertia.js) dengan Tailwind CSS v4
- **Database:** PostgreSQL (di-host menggunakan Supabase)
- **AI Recommendation:** Dikembangkan dengan bantuan AI Agent (Google Gemini / Antigravity) untuk modernisasi UI/UX, arsitektur *Role-Based Access Control*, dan implementasi logika *transaction pooler*.

## Application Flow
1. **Autentikasi & Otorisasi:** Pengguna login ke dalam sistem dan diarahkan ke antarmuka yang sesuai dengan peran mereka (`superadmin`, `admin`/ketua, atau `member`).
2. **Master Data (Superadmin):** Superadmin dapat menambah, mengubah, dan menghapus perlengkapan beserta foto visual barang.
3. **Proses Peminjaman (Member & Admin):** Pengguna melihat katalog perlengkapan yang tersedia dan membuat jadwal peminjaman. Ketua/Admin kemudian menyetujui atau menolak pengajuan tersebut.
4. **Dashboard Check-in/Out:** Pengguna melakukan *check-in* saat mengambil barang dan *check-out* saat mengembalikan barang melalui Dashboard interaktif, yang secara otomatis memperbarui status barang (Tersedia / Dipinjam) dan mencatat riwayat peminjaman secara *real-time*.

## Default Testing Credentials
Untuk mempermudah proses evaluasi dan testing aplikasi, Anda dapat menggunakan akun bawaan berikut (password semuanya sama: `password`):

- **Superadmin:**
  - Email: `admin@gmail.com`
- **Admin / Ketua:**
  - Email: `ketua@gmail.com`
- **Member:**
  - Email: `member@gmail.com`

