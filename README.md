# PALLAWA — Platform Pekerja dan Pengelolaan Keuangan

Starter aplikasi PALLAWA berbasis **Laravel 12**, PHP 8.2+, MySQL/phpMyAdmin, Blade, dan Bootstrap 5.3.8. Antarmuka telah disusun ulang dengan gaya dashboard SaaS yang konsisten untuk role Worker, Company, dan Admin. Folder `vendor` tidak disertakan; Composer akan mengunduh dependensi saat instalasi.

## Persyaratan
- PHP **8.2 atau lebih baru** beserta ekstensi `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `tokenizer`, `xml`, `ctype`, dan `curl`.
- Composer 2.x.
- MySQL 8+ atau MariaDB, dapat dikelola melalui phpMyAdmin.
- Laragon atau XAMPP.
- Koneksi internet saat pertama kali menjalankan `composer install` (Bootstrap, Font Awesome, dan Google Fonts juga dimuat melalui CDN).

## Instalasi di Laragon
1. Ekstrak folder `PALLAWA` ke `C:\laragon\www\PALLAWA`.
2. Jalankan Apache/Nginx dan MySQL dari Laragon.
3. Buka phpMyAdmin, buat database bernama **`pallawa`** dengan collation `utf8mb4_unicode_ci`.
4. Salin `.env.example` menjadi `.env`.
5. Pastikan konfigurasi database pada `.env` sesuai dengan Laragon Anda:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pallawa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Jika MySQL Laragon menggunakan port selain `3306`, ubah `DB_PORT` sesuai port lokal.
6. Buka terminal di folder proyek dan jalankan:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

## Akun demo
Seeder menyediakan akun berikut:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@pallawa.test` | `Admin12345!` |
| Worker | `worker@pallawa.test` | `Worker12345!` |
| Company | `company@pallawa.test` | `Company12345!` |

Gunakan akun demo hanya untuk pengembangan lokal. Ganti password dan nonaktifkan akun demo sebelum aplikasi dipublikasikan.

## Isi proyek
- Autentikasi login/register/logout dan middleware role serta status akun.
- Dashboard terpisah untuk Worker, Company, dan Admin.
- Profil pekerja/perusahaan, riwayat kerja, skills, dokumen, transaksi dan target tabungan.
- CV digital, lowongan, lamaran, pelatihan, perlindungan, serta pengingat kontrak.
- Panel perusahaan untuk lowongan, pelamar, direktori pekerja, dan verifikasi riwayat.
- Panel admin untuk pengguna, verifikasi perusahaan, lowongan global, pelatihan, dan perlindungan.
- Migration relasional MySQL, model Eloquent, dan seeder akun demo.
- Sidebar responsif, active state navigasi, komponen statistik, tabel/form konsisten, alert dismissible, dan palet warna PALLAWA.

## Catatan penting
Arsip ini adalah **starter aplikasi pengembangan**, bukan klaim bahwa sistem sudah siap produksi. Dependensi belum dibundel di ZIP dan harus dipasang dengan Composer. Setelah instalasi, jalankan pengujian manual untuk setiap role dan setiap form. Sebelum deploy publik, tambahkan/verifikasi email, reset password, rate limiting, audit log, backup, kebijakan retensi, HTTPS, dan kontrol akses khusus untuk dokumen sensitif (terutama KTP). Pastikan file privat tidak dapat diakses publik hanya dengan menebak URL.

## Catatan versi
`composer.json` membatasi `laravel/framework` ke `^12.0` dan PHP ke `^8.2`. Jangan menjalankan `composer update` untuk menaikkan major version jika proyek harus tetap berada di Laravel 12.


## Perbaikan tabel dokumen pekerja

Versi ini menggunakan tabel `worker_documents` agar konsisten dengan model `WorkerDocument`. Migration tambahan `2026_11_08_000003_repair_worker_documents_table.php` akan:
- mengganti nama tabel lama `documents` menjadi `worker_documents` jika tabel lama ditemukan; atau
- membuat `worker_documents` jika belum ada.

Jalankan `php artisan migrate` setelah mengganti file proyek. Migration ini tidak menghapus data dokumen lama.

## Portal pelatihan resmi

Seeder menampilkan tautan katalog resmi Skillhub Kemnaker, Digital Talent Scholarship Komdigi, dan portal produktivitas Kemnaker. Tautan mengarah ke portal/katalog; jadwal, kelas, dan pendaftaran mengikuti informasi terbaru pada masing-masing penyelenggara.

## Foto profil pekerja

Preview foto memakai ukuran tetap dan `object-fit: cover`; file foto disimpan pada disk `public`. Setelah deploy, jalankan `php artisan storage:link`.


## Pembaruan direktori pekerja dan kuota lowongan
Setelah mengganti file proyek dengan versi ini, jalankan:
```bash
php artisan optimize:clear
php artisan migrate
```
Migration tambahan menambahkan kolom `required_workers` pada `job_vacancies` dengan nilai awal 1 untuk lowongan lama.
Perusahaan kini dapat membuat akun Worker dari halaman Direktori Pekerja. Akun baru mendapat role `worker`; password awal harus disampaikan kepada pemilik akun melalui kanal yang aman.
Kuota lowongan dihitung dari lamaran berstatus `accepted`. Saat jumlah accepted mencapai `required_workers`, lowongan otomatis menjadi nonaktif dan tidak tampil lagi di daftar lowongan pekerja. Jika status accepted dibatalkan sehingga kuota tersedia lagi, lowongan otomatis aktif kembali.
