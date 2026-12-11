# Progres Proyek 1 - Struktur MVC & CRUD Lengkap

## Cara Menjalankan untuk Demo Kelas
1. Pastikan MySQL berjalan dan `database/schema.sql` sudah diimpor.
2. Jalankan built-in PHP server dengan front controller `public/index.php`:
   ```bash
   php -S localhost:8000 public/index.php
   ```
3. Buka `http://localhost:8000/siswa` di browser untuk mendemonstrasikan:
   - Daftar data siswa (`GET /siswa`)
   - Tambah siswa (`GET /siswa/create` -> `POST /siswa/store`)
   - Ubah siswa (`GET /siswa/edit?id=...` -> `POST /siswa/update`)
   - Hapus siswa (`POST /siswa/delete`)
   - Controller kedua (`GET /kelas`)
