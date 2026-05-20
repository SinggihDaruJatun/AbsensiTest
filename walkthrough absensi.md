# Walkthrough: Aplikasi Absensi Karyawan

Aplikasi absensi karyawan dengan verifikasi lokasi 50 meter telah berhasil diimplementasikan sesuai dengan *Implementation Plan* yang disetujui. Berikut adalah rincian apa saja yang telah dikerjakan:

## 1. Instalasi dan Setup Dasar
- **Laravel Breeze**: Telah diinstal untuk menyediakan scaffolding Autentikasi yang cepat, aman, dan menggunakan ekosistem Tailwind CSS.
- **Konfigurasi Lingkungan (`.env`)**: Koordinat *dummy* (Monas) telah ditambahkan ke dalam file `.env`:
  ```env
  OFFICE_LATITUDE=-6.175110
  OFFICE_LONGITUDE=106.827153
  OFFICE_RADIUS=50
  ```
- **Custom Config (`config/office.php`)**: File konfigurasi ini memuat nilai latitude, longitude, dan radius dari `.env` agar mudah diakses di seluruh aplikasi menggunakan fungsi `config()`.

## 2. Struktur Database
- **Migration & Model `Attendance`**: Membuat tabel `attendances` yang mencatat siapa yang absen (`user_id`), tipe absen (`in` atau `out`), koordinat riil pengguna (`latitude` & `longitude`), serta kalkulasi `distance_from_office` dalam meter. Relasi *One-to-Many* antara `User` dan `Attendance` juga telah didefinisikan.

## 3. Logika Backend (Validasi Lokasi)
- **`AttendanceController`**: Dibuat khusus untuk menangani request absensi. Di dalam controller ini, koordinat yang dikirim oleh pengguna dari browser akan dihitung jaraknya dengan koordinat kantor menggunakan **Haversine Formula**.
  - Jika jarak **lebih dari 50 meter**, sistem akan menolak absensi dengan pesan peringatan.
  - Jika jarak **kurang dari atau sama dengan 50 meter**, absensi akan disimpan ke database.
  - Terdapat validasi tambahan yang mencegah karyawan melakukan absen lebih dari 1 kali untuk tipe absensi yang sama dalam satu hari.

## 4. Pembaruan Desain Antarmuka (UI/UX)
Saya telah melakukan perombakan UI secara ekstensif menggunakan Tailwind CSS untuk memberikan kesan *premium, modern, dan dinamis*:

### Halaman Login (Guest Layout)
- **Glassmorphism**: Mengganti latar belakang abu-abu polos dengan gradien dinamis (`from-indigo-600 via-purple-600 to-pink-500`) yang dilengkapi dengan elemen blur orb.
- Kotak Login diubah menjadi semi-transparan (`bg-white/80 backdrop-blur-md`) dengan efek *shadow-2xl*, menciptakan ilusi kartu kaca (glass card) yang mewah.

### Halaman Dashboard Absensi
- **Sistem Grid dan Card**: Menampilkan profil singkat pengguna beserta 2 kartu fungsional: **Absen Masuk** dan **Absen Pulang**.
- **Logika State Absensi**: Kartu akan menyesuaikan tampilannya secara cerdas:
  - Jika belum absen, tombol berwarna cerah dan bisa diklik.
  - Jika sudah absen hari itu, tombol akan dinonaktifkan (abu-abu) dan menampilkan jam berapa absensi dilakukan.
- **Integrasi Geolocation API HTML5**: Saat tombol Absen ditekan, aplikasi akan memunculkan *Loading Overlay* lalu meminta izin akses lokasi dari browser. Setelah mendapat kordinat, form tersembunyi akan otomatis di-submit ke *backend*.
- **Alert Visual**: Menampilkan pesan error (kotak merah) atau sukses (kotak hijau) di bagian atas layar sesuai balasan dari controller.

## Cara Melakukan Pengujian

1. **Jalankan Aplikasi:**
   Pastikan Anda menjalankan dua terminal di direktori proyek:
   - Terminal 1: `php artisan serve`
   - Terminal 2: `npm run dev` (untuk assets Tailwind CSS)
2. **Uji Coba Registrasi & Login:**
   Akses `http://localhost:8000/register` untuk membuat akun, kemudian lakukan *Login*.
3. **Uji Coba Absensi:**
   Di dalam Dashboard, klik tombol **"Absen Masuk"**. Browser akan meminta izin akses lokasi. Berikan izin tersebut.
   
> [!TIP]
> **Cara Mensimulasikan Lokasi Palsu di Browser (Google Chrome/Edge):**
> Jika Anda menguji di komputer (yang koordinatnya mungkin tidak sama dengan koordinat *dummy* di `.env`), Anda akan terus-menerus ditolak oleh sistem. Untuk mengujinya:
> 1. Buka **Developer Tools (F12)** di browser.
> 2. Tekan `Ctrl + Shift + P` (atau `Cmd + Shift + P` di Mac).
> 3. Ketik **Sensors** dan pilih *Show Sensors*.
> 4. Pada bagian **Location**, pilih **Other...** dan masukkan koordinat latitude/longitude yang sama persis dengan di `.env` (atau sedikit berbeda) untuk melihat apakah jaraknya masuk dalam radius 50 meter.
