# KarirKampus — Portal Lowongan Magang & Kerja Mahasiswa

Aplikasi web berbasis **Laravel**, **Tailwind CSS**, dan **MySQL** untuk menjembatani Admin Kampus, Perusahaan, dan Mahasiswa/Pelamar dalam pengelolaan lowongan magang dan kerja.

## Daftar Fitur
- **Multi-Role Authentication & Authorization (403):** Pembagian hak akses untuk `admin`, `perusahaan`, dan `pelamar` menggunakan middleware kustom.
- **Dashboard Admin:** Mengelola master data Bidang Pekerjaan (CRUD).
- **Dashboard Perusahaan:** Melengkapi profil perusahaan, mempublikasikan lowongan baru, melihat pelamar masuk, mengunduh CV, dan memperbarui status lamaran (`menunggu`, `diproses`, `diterima`, `ditolak`).
- **Dashboard Pelamar:** Melengkapi profil mahasiswa (NIM, Jurusan, No. HP), mencari lowongan aktif, mengirim lamaran dengan upload CV (PDF, Laravel Storage), serta memantau riwayat lamaran.
- **RESTful API (`/api/v1`):** Endpoint JSON konsisten (`success`, `message`, `data`) untuk manajemen lowongan dan aturan bisnis penutupan lowongan (`PATCH /api/v1/lowongan/{id}/tutup`).
- **Integrasi API Dashboard (`/api-dashboard`):** Halaman Blade yang menampilkan data lowongan secara dinamis menggunakan `fetch()`.
- **Automated Testing:** 5 Feature Test PHPUnit (`php artisan test`) mencakup login, otorisasi 403, CRUD bidang, API v1, dan aturan bisnis penutupan lowongan.

## Langkah Instalasi (Lokal)
1. Clone repositori dan masuk ke folder proyek.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`, lalu atur koneksi database MySQL.
4. Jalankan `php artisan key:generate`.
5. Jalankan `php artisan migrate --seed`.
6. Jalankan `php artisan storage:link`.
7. Jalankan server lokal dengan `php artisan serve` dan buka `http://127.0.0.1:8000`.

## Akun Uji Setiap Role
| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@test.com` | `password` |
| Perusahaan | `perusahaan@test.com` | `password` |
| Pelamar | `pelamar@test.com` | `password` |

## Dokumentasi Debugging (3 Masalah & Perbaikan)
1. **Error `NOT NULL constraint failed: bidang.slug` saat Automated Test**
   - **Gejala:** Pengujian `KarirKampusTest` pada endpoint API gagal dengan `SQLSTATE[23000]` pada database SQLite in-memory.
   - **Penyebab:** Tabel `bidang` mewajibkan kolom `slug` (`NOT NULL`), namun data dummy pada test hanya mengisi `nama_bidang`.
   - **Perbaikan:** Menambahkan field `slug` saat pemanggilan `Bidang::create()` di file `tests/Feature/KarirKampusTest.php`.
2. **Ketidaksesuaian Redirect Login pada Test (`Expected /admin/dashboard, Actual /dashboard`)**
   - **Gejala:** Feature test login gagal pada assertion `assertRedirect('/admin/dashboard')`.
   - **Penyebab:** Alur autentikasi bawaan mengarahkan pengguna ke rute `/dashboard` terlebih dahulu setelah berhasil login.
   - **Perbaikan:** Menyesuaikan ekspektasi redirect di test menjadi `assertRedirect('/dashboard')` agar sesuai dengan alur aplikasi.
3. **File CV Pelamar Tidak Bisa Diakses dari Browser (`404 Not Found`)**
   - **Gejala:** Tautan **Lihat CV** yang mengarah ke `asset('storage/' . $lamar->cv_path)` tidak membuka file PDF.
   - **Penyebab:** Belum terdapat symbolic link dari `public/storage` ke `storage/app/public`.
   - **Perbaikan:** Menjalankan perintah `php artisan storage:link` agar berkas CV yang diunggah ke disk `public` dapat diakses melalui URL.