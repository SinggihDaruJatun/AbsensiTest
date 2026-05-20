# Tugas Implementasi Aplikasi Absensi Karyawan

- [ ] 1. **Instalasi & Setup Awal**
  - [ ] Instal Laravel Breeze (stack Blade).
  - [ ] Tambahkan konfigurasi `OFFICE_LATITUDE`, `OFFICE_LONGITUDE`, dan `OFFICE_RADIUS` di file `.env`.
  - [ ] Daftarkan konfigurasi tersebut di `config/app.php`.

- [ ] 2. **Database & Model**
  - [ ] Buat migration untuk tabel `attendances` (`user_id`, `type`, `latitude`, `longitude`, `distance_from_office`).
  - [ ] Buat model `Attendance` beserta relasi ke model `User`.
  - [ ] Jalankan migration database.

- [ ] 3. **Logika Backend (Controller & Route)**
  - [ ] Buat `AttendanceController`.
  - [ ] Implementasikan rumus Haversine untuk validasi jarak pada `AttendanceController@store`.
  - [ ] Tambahkan route untuk menyimpan data absensi di `routes/web.php`.

- [ ] 4. **Desain UI/UX (Tailwind CSS)**
  - [ ] Kustomisasi `resources/views/auth/login.blade.php` agar tampil lebih *premium*.
  - [ ] Rancang `resources/views/dashboard.blade.php` dengan UI yang estetik (*glassmorphism*, gradient).
  - [ ] Integrasikan Geolocation API di JavaScript pada Dashboard untuk tombol "Absen Masuk".
  - [ ] Tampilkan pesan berhasil/gagal absensi (misalnya via *toast* atau SweetAlert).

- [ ] 5. **Pengujian Internal**
  - [ ] Pastikan *build* aset berjalan lancar (`npm run build`).
  - [ ] Lakukan uji coba *dummy location* untuk mensimulasikan lokasi di dalam dan di luar radius 50 meter.
