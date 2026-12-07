
# OS Attendance

Aplikasi pencatatan kehadiran karyawan outsourcing berdasarkan lokasi penempatan.

## Deskripsi

OS Attendance merupakan aplikasi berbasis web yang dibuat untuk membantu pencatatan dan pemantauan kehadiran karyawan outsourcing. Aplikasi ini memungkinkan pencatatan jam masuk dan jam pulang serta melihat riwayat absensi berdasarkan tanggal dan lokasi penempatan.

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- MySQL
- Bootstrap 5
- Blade Template

## Fitur Aplikasi

1. Dashboard
   - Menampilkan jumlah karyawan.
   - Menampilkan jumlah lokasi penempatan.
   - Menampilkan ringkasan kehadiran.
   - Menampilkan aktivitas absensi terbaru.
   - Menampilkan status kehadiran setiap karyawan.

2. Data Karyawan
   - Menampilkan nomor karyawan.
   - Menampilkan nama lengkap.
   - Menampilkan lokasi penempatan.

3. Absensi Masuk
   - Memilih karyawan.
   - Mencatat tanggal dan jam masuk secara otomatis.
   - Mencegah absensi masuk ganda pada hari yang sama.

4. Absensi Pulang
   - Memilih karyawan.
   - Mencatat jam pulang secara otomatis.
   - Memastikan karyawan sudah melakukan absensi masuk.
   - Mencegah absensi pulang ganda.

5. Riwayat dan Rekap Absensi
   - Menampilkan riwayat kehadiran.
   - Memfilter berdasarkan tanggal.
   - Memfilter berdasarkan lokasi penempatan.
   - Menyediakan tombol reset filter.

6. Tampilan Responsif
   - Mendukung tampilan desktop, tablet, dan smartphone.

## Persyaratan Sistem

- PHP 8.2 atau lebih baru yang kompatibel dengan Laravel 12.
- Composer.
- MySQL.
- Node.js dan NPM (jika diperlukan untuk pengembangan aset frontend).

## Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/TegarAdityaS/os-attendance.git
   ```

2. Masuk ke folder project:

   ```bash
   cd os-attendance
   ```

3. Instal dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama:

   ```text
   os_attendance
   ```

7. Atur koneksi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=os_attendance
   DB_USERNAME=root
   DB_PASSWORD=
   ```

8. Jalankan migration:

   ```bash
   php artisan migrate
   ```

9. Isi data awal:

   ```bash
   php artisan db:seed
   ```

10. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

11. Buka aplikasi melalui browser:

    ```text
    http://127.0.0.1:8000
    ```

## Data Awal

Aplikasi menyediakan data contoh berupa:

- 5 karyawan fiktif.
- 2 lokasi penempatan:
  - Kantor Pusat.
  - Gudang Surabaya.

## Pengembang

Nama: Mohammad Tegar Aditya Saputra
