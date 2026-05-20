# Rencana Implementasi: Aplikasi Absensi Karyawan

Dokumen ini berisi rencana teknis untuk membangun aplikasi web absensi karyawan dengan batasan radius 50 meter dari kantor. Aplikasi ini akan dibangun di atas framework Laravel yang sudah ada, menggunakan Tailwind CSS untuk antarmuka yang modern, dinamis, dan premium.

## Fitur Utama
1. **Otentikasi (Login)** dengan antarmuka yang menarik.
2. **Dashboard Karyawan** dengan informasi profil dan status absensi hari ini.
3. **Sistem Verifikasi Lokasi** menggunakan Geolocation API (HTML5) yang menghitung jarak antara lokasi karyawan dan lokasi kantor menggunakan *Haversine formula* di backend.

## User Review Required

> [!IMPORTANT]
> **Keputusan Desain & Alur Kerja**
> Secara standar keamanan dan User Experience, sangat disarankan agar **proses Login hanya memerlukan Email/Username dan Password**. Sedangkan verifikasi radius 50 meter dilakukan di dalam **Dashboard saat karyawan menekan tombol "Absen / Check In"**. 
> Namun, jika Anda benar-benar ingin verifikasi lokasi dilakukan *bersamaan dengan proses Login*, kita bisa menanamkan kordinat di *hidden field* pada form Login.

## Open Questions

> [!CAUTION]
> Mohon konfirmasi beberapa hal berikut sebelum saya memulai implementasi:
> 1. **Kapan lokasi divalidasi?** Apakah saat menekan tombol "Login" (tidak bisa masuk aplikasi jika jauh), atau saat menekan tombol "Absen Masuk" di dalam Dashboard? (Saran saya: di dalam Dashboard).
> 2. **Kordinat Kantor Pusat:** Berapa titik kordinat (Latitude & Longitude) pasti dari kantor Anda yang akan dijadikan acuan pusat radius 50 meter? (Untuk sementara saya akan menggunakan kordinat *dummy* yang nanti bisa Anda ubah di file `.env`).
> 3. **Alat Scaffold Login:** Apakah Anda setuju jika saya menginstal **Laravel Breeze** (menggunakan Blade + Tailwind) agar proses pembuatan fitur login dan dashboard dasar lebih cepat, aman, dan siap untuk dikustomisasi desainnya?

## Proposed Changes

### 1. Persiapan & Dependensi
- Menginstal **Laravel Breeze** (Blade stack) sebagai fondasi autentikasi.
- Menambahkan kordinat kantor dan batas radius pada file konfigurasi (ditambahkan ke `.env` dan `config/app.php`).

### 2. Modifikasi Database (Migrations)
Akan dibuat tabel untuk mencatat data absensi.

#### [NEW] `database/migrations/xxxx_xx_xx_xxxxxx_create_attendances_table.php`
- Membuat tabel `attendances` dengan kolom: `user_id`, `type` (in/out), `latitude`, `longitude`, `distance_from_office`, dan `created_at`.

### 3. Backend Logic & Controllers

#### [NEW] `app/Http/Controllers/AttendanceController.php`
- Menangani logika *check-in* dan perhitungan jarak.
- Mengimplementasikan rumus Haversine untuk menghitung jarak akurat dalam satuan meter antara koordinat yang dikirim oleh perangkat karyawan dan koordinat kantor.

#### [MODIFY] `routes/web.php`
- Menambahkan rute untuk dashboard absensi dan endpoint untuk proses penyerahan data koordinat absensi.

### 4. Desain Antarmuka (Tailwind CSS)

Saya akan merancang antarmuka yang **premium, dinamis, dan sangat estetis**, memastikan tampilan tidak kaku.

#### [MODIFY] `resources/views/auth/login.blade.php` (Jika menggunakan Breeze)
- Merombak halaman login menjadi lebih modern (efek *glassmorphism*, gradient halus, animasi tombol).

#### [MODIFY] `resources/views/dashboard.blade.php`
- Membuat halaman utama tempat karyawan melakukan absensi.
- Menambahkan kartu (*card*) status absensi.
- Menambahkan tombol **"Absen Sekarang"** yang terintegrasi dengan JavaScript (Geolocation API) untuk membaca kordinat, lalu mengirimnya ke server.
- Menampilkan pesan sukses atau gagal (misal: "Anda berada 120 meter dari kantor, absensi ditolak").

## Verification Plan

### Manual Verification
1. Menjalankan server lokal (`php artisan serve` & `npm run dev`).
2. Mengakses halaman Login dan melihat desain UI/UX.
3. Masuk ke Dashboard, menekan tombol Absen. 
4. Aplikasi akan meminta izin lokasi browser.
5. Saya akan melakukan simulasi lokasi untuk memastikan logika penolakan (jika > 50m) dan penerimaan (jika <= 50m) berjalan dengan baik.
