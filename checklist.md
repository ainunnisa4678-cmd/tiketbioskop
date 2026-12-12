# Checklist Pengerjaan Project CRUD Laravel 13
**Studi Kasus:** Data Entry Pemesanan Tiket Bioskop (Role: Admin & User)  
**Referensi:** [perancangan (1).md](./perancangan%20(1).md)

---

## 1. Setup Project & Konfigurasi Awal
- [x] Membuat project **Laravel 13** baru dan memastikan dependensi Composer terpasang
- [x] Membuat database MySQL **`db_bioskop`**
- [x] Mengatur konfigurasi koneksi database MySQL pada file `.env`
- [x] Menyiapkan **Bootstrap 5** dan aset **JavaScript** untuk tampilan responsif di `resources/views/layouts/`

---

## 2. Database, Migration, Model & Seeder
### A. Migration Tabel
- [x] Migration tabel `users` (`id`, `name`, `email` unik, `password`, `role` [`admin` / `user`], timestamps)
- [x] Migration tabel `movies` (`id`, `title`, `genre`, `duration` INT menit, `age_rating`, `description`, `poster` nullable, `status` [`tayang` / `tidak_tayang`], timestamps)
- [x] Migration tabel `schedules` (`id`, `movie_id` FK ke `movies`, `show_date` DATE, `show_time` TIME, `studio` VARCHAR(50), `ticket_price` DECIMAL(12,2), `seat_quota` INT, timestamps)
- [x] Migration tabel `bookings` (`id`, `booking_code` VARCHAR(30) unik, `user_id` FK ke `users`, `schedule_id` FK ke `schedules`, `booking_date` DATETIME, `quantity` INT, `total_price` DECIMAL(12,2), `status` [`menunggu` / `dikonfirmasi` / `dibatalkan`], timestamps)
- [x] Menjalankan `php artisan migrate` dan memastikan seluruh tabel & foreign key terbentuk di `db_bioskop`

### B. Model & Relasi Eloquent (`app/Models/`)
- [x] Model `User` dengan relasi `hasMany(Booking::class)`
- [x] Model `Movie` dengan relasi `hasMany(Schedule::class)`
- [x] Model `Schedule` dengan relasi `belongsTo(Movie::class)` dan `hasMany(Booking::class)`
- [x] Model `Booking` dengan relasi `belongsTo(User::class)` dan `belongsTo(Schedule::class)`
- [x] Mengatur `$fillable` / `$guarded` dan casting tipe data yang diperlukan pada setiap model

### C. Seeder (`database/seeders/`)
- [x] Membuat seeder akun awal **Admin** dan **User** (dengan password ter-hash)
- [x] Membuat seeder data contoh film & jadwal (opsional untuk mempermudah pengujian)

---

## 3. Autentikasi, Otorisasi & Keamanan
- [x] Menyiapkan halaman & proses **Login** (`resources/views/auth/`) untuk Admin dan User
- [x] Menyiapkan halaman & proses **Register** (`resources/views/auth/`) khusus role `user`
- [x] Menyiapkan proses **Logout**
- [x] Membuat & mendaftarkan middleware `role` (sesuai mekanisme Laravel 13) untuk membedakan akses `admin` dan `user`
- [x] Memastikan redirect setelah login sesuai role (Admin ke dashboard admin, User ke halaman utama/user)
- [x] Memastikan keamanan dasar diterapkan:
  - [x] Password di-hash menggunakan hashing Laravel
  - [x] Seluruh form menggunakan `@csrf`
  - [x] Output tampilan menggunakan escaping Blade (`{{ ... }}`) untuk mencegah XSS
  - [x] Query menggunakan Eloquent ORM / Query Builder
  - [x] Policy/pengecekan kepemilikan `booking->user_id === auth()->id()` untuk akses & pembatalan booking user

---

## 4. Routing (`routes/web.php`)
- [x] Route publik `GET /` → `HomeController@index` (`home`)
- [x] Route autentikasi (login, register, logout)
- [x] Route detail film & jadwal untuk user (sesuai kebutuhan tampilan)
- [x] Grup middleware `['auth', 'role:admin']` dengan prefix `admin` & name `admin.`:
  - [x] `GET /admin/dashboard` → `DashboardController@index` (`admin.dashboard`)
  - [x] `Route::resource('movies', MovieController::class)`
  - [x] `Route::resource('schedules', ScheduleController::class)`
  - [x] `GET /admin/bookings` → `AdminBookingController@index` (`admin.bookings.index`)
  - [x] `PATCH /admin/bookings/{booking}/status` → `AdminBookingController@updateStatus` (`admin.bookings.update-status`)
- [x] Grup middleware `['auth', 'role:user']` dengan prefix `user` & name `user.`:
  - [x] `GET /user/home` → `HomeController@index` (`user.home`)
  - [x] `POST /user/bookings` → `UserBookingController@store` (`user.bookings.store`)
  - [x] `GET /user/bookings` → `UserBookingController@index` (`user.bookings.index`)
  - [x] `PATCH /user/bookings/{booking}/cancel` → `UserBookingController@cancel` (`user.bookings.cancel`)

---

## 5. Fitur Admin (`app/Http/Controllers/Admin/` & `resources/views/admin/`)
### A. Dashboard Admin
- [x] `DashboardController` + view `admin/dashboard.blade.php`
- [x] Menampilkan ringkasan jumlah **film**, **jadwal**, dan **pemesanan**

### B. CRUD Data Film (`MovieController` & `admin/movies/`)
- [x] **Read:** Daftar film & detail film
- [x] **Create:** Form tambah film (judul, genre, durasi, klasifikasi usia, deskripsi, poster, status tayang)
- [x] **Update:** Form edit informasi film (termasuk pembaruan poster)
- [x] **Delete:** Hapus film hanya jika tidak digunakan / tidak terikat jadwal atau transaksi
- [x] **Validasi Film:**
  - [x] Judul, genre, durasi, klasifikasi usia, dan status wajib sesuai ketentuan
  - [x] `duration` berupa angka `> 0`
  - [x] `poster` boleh kosong; jika diisi harus file gambar dengan batas ukuran tertentu

### C. CRUD Jadwal Tayang (`ScheduleController` & `admin/schedules/`)
- [x] **Read:** Daftar jadwal tayang
- [x] **Create:** Form tambah jadwal (film, tanggal tayang, jam tayang, studio, harga tiket, kuota kursi)
- [x] **Update:** Form edit jadwal atau harga tiket
- [x] **Delete:** Hapus jadwal hanya jika tidak digunakan oleh pemesanan
- [x] **Validasi Jadwal:**
  - [x] `movie_id` harus dipilih dari data film yang tersedia
  - [x] `show_date` dan `show_time` valid
  - [x] `studio` wajib diisi
  - [x] `ticket_price` angka `> 0`
  - [x] `seat_quota` bilangan bulat `> 0`

### D. Kelola Pemesanan (`BookingController` & `admin/bookings/`)
- [x] Menampilkan seluruh data pemesanan (kode booking, pemesan, jadwal, tanggal pemesanan, jumlah tiket, total harga, status)
- [x] Mengubah status pemesanan menjadi `menunggu`, `dikonfirmasi`, atau `dibatalkan`

---

## 6. Fitur User (`app/Http/Controllers/User/` & `resources/views/user/`)
### A. Halaman Utama & Detail Film (`HomeController`, `user/home.blade.php`, `user/movies/`)
- [x] Halaman utama menampilkan daftar film
- [x] Halaman detail film menampilkan informasi film beserta daftar jadwal tayang & harga tiket
- [x] Form pemesanan tiket tersedia dari detail film / halaman pemesanan

### B. Pemesanan & Riwayat (`UserBookingController`, `user/bookings/`)
- [x] Membuat pemesanan tiket:
  - [x] Validasi jadwal tersedia
  - [x] Validasi jumlah tiket minimal `1` dan tidak melebihi kuota tersedia
  - [x] Menghitung `total_price` di sisi **server** (`quantity * schedule.ticket_price`)
  - [x] Mengisi `booking_code` unik, `booking_date`, dan status awal `menunggu` dari sistem
- [x] Menampilkan riwayat pemesanan milik user yang sedang login saja
- [x] Fitur batalkan pemesanan milik sendiri **hanya** jika status masih `menunggu`
- [x] Menolak akses jika user mencoba melihat atau membatalkan booking milik user lain

---

## 7. Checklist Pengujian Aplikasi (13 Skenario)
- [x] **Test 1 — Login Admin:** Admin login dan masuk ke dashboard Admin
- [x] **Test 2 — Login User:** User login dan masuk ke halaman User
- [x] **Test 3 — Pembatasan Akses Admin:** User membuka dashboard Admin → akses ditolak
- [x] **Test 4 — Admin Tambah Film:** Data film berhasil tersimpan
- [x] **Test 5 — Admin Ubah Film:** Data film berhasil diperbarui
- [x] **Test 6 — Admin Hapus Film:** Film terhapus jika tidak terikat transaksi (dan tertahan jika terikat)
- [x] **Test 7 — Admin Kelola Jadwal:** Tambah, lihat, ubah, dan hapus jadwal berjalan baik
- [x] **Test 8 — User Lihat Film:** Daftar film dan detail jadwal tampil dengan benar
- [x] **Test 9 — User Pesan Tiket:** Pemesanan tersimpan dengan kuota tervalidasi & total harga terhitung di server
- [x] **Test 10 — User Lihat Riwayat:** Hanya pemesanan milik user tersebut yang tampil
- [x] **Test 11 — Isolasi Data Booking:** User membuka/membatalkan booking orang lain → akses ditolak
- [x] **Test 12 — Admin Ubah Status Booking:** Status pemesanan berhasil diperbarui
- [x] **Test 13 — User Logout:** Sesi pengguna berakhir
