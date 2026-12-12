# PERANCANGAN PROJECT CRUD LARAVEL 13
## Studi Kasus: Data Entry Pemesanan Tiket Bioskop
### Role: Admin dan User

---

## 1. Deskripsi Project

Project ini merupakan aplikasi web pemesanan tiket bioskop menggunakan **Laravel 13**, **PHP**, **MySQL**, **Blade**, dan **Bootstrap 5**. Aplikasi digunakan untuk mengelola data film, jadwal tayang, serta pemesanan tiket. Terdapat dua role, yaitu Admin dan User, dengan hak akses yang berbeda.

## 2. Tujuan Project

1. Menerapkan CRUD (Create, Read, Update, Delete) menggunakan Laravel 13.
2. Membuat sistem data entry pemesanan tiket bioskop.
3. Menerapkan login, registrasi, dan pembagian hak akses.
4. Mengelola data menggunakan database MySQL.
5. Membuat aplikasi yang mudah digunakan.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel 13 | Framework backend |
| PHP | Bahasa pemrograman |
| MySQL | Database |
| Bootstrap 5 | Tampilan responsif |
| Blade | Template halaman |
| JavaScript | Interaksi halaman |
| Composer | Mengelola dependensi Laravel |

## 4. Role dan Hak Akses

### A. Admin

- Login ke dashboard admin.
- Melihat ringkasan jumlah film, jadwal, dan pemesanan.
- Menambah, melihat, mengubah, dan menghapus data film.
- Menambah, melihat, mengubah, dan menghapus jadwal tayang.
- Melihat seluruh data pemesanan.
- Mengubah status pemesanan menjadi menunggu, dikonfirmasi, atau dibatalkan.
- Logout.

### B. User

- Registrasi akun dan login.
- Melihat daftar dan detail film.
- Melihat jadwal tayang dan harga tiket.
- Melakukan pemesanan tiket.
- Melihat riwayat pemesanan miliknya sendiri.
- Membatalkan pemesanan miliknya yang masih berstatus menunggu.
- Logout.

**Pembatasan akses:** User tidak boleh membuka dashboard admin atau mengelola data milik pengguna lain.

## 5. Rancangan Fitur CRUD

### A. Data Film (Admin)

Field: judul film, genre, durasi, klasifikasi usia, deskripsi, poster, dan status tayang.

- **Create:** Admin menambahkan film.
- **Read:** Admin melihat daftar dan detail film.
- **Update:** Admin mengubah informasi film.
- **Delete:** Admin menghapus film yang tidak digunakan dan tidak terikat transaksi.

### B. Jadwal Tayang (Admin)

Field: film, tanggal tayang, jam tayang, studio, harga tiket, dan kuota kursi.

- **Create:** Admin menambahkan jadwal.
- **Read:** Admin melihat jadwal.
- **Update:** Admin mengubah jadwal atau harga.
- **Delete:** Admin menghapus jadwal yang tidak digunakan.

### C. Pemesanan Tiket

Field: kode booking, pemesan, jadwal, tanggal pemesanan, jumlah tiket, total harga, dan status.

- Admin dapat melihat seluruh pemesanan dan memperbarui statusnya.
- User dapat membuat pemesanan dan melihat pemesanannya sendiri.
- User hanya dapat membatalkan pemesanan miliknya yang masih menunggu.
- Total harga dihitung oleh sistem berdasarkan jumlah tiket dan harga jadwal.

## 6. Rancangan Database

Nama database: **db_bioskop**.

### A. Tabel `users`

| Field | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(255) | Nama pengguna |
| email | VARCHAR(255) | Email, unik |
| password | VARCHAR(255) | Password yang di-hash |
| role | VARCHAR(20) | admin atau user |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### B. Tabel `movies`

| Field | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary key |
| title | VARCHAR(255) | Judul film |
| genre | VARCHAR(100) | Genre film |
| duration | INT | Durasi dalam menit |
| age_rating | VARCHAR(10) | Klasifikasi usia |
| description | TEXT | Deskripsi film |
| poster | VARCHAR(255) | Lokasi file poster, boleh kosong |
| status | VARCHAR(20) | tayang atau tidak_tayang |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### C. Tabel `schedules`

| Field | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary key |
| movie_id | BIGINT | Foreign key ke movies |
| show_date | DATE | Tanggal tayang |
| show_time | TIME | Jam tayang |
| studio | VARCHAR(50) | Nama/nomor studio |
| ticket_price | DECIMAL(12,2) | Harga tiket |
| seat_quota | INT | Kuota kursi |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### D. Tabel `bookings`

| Field | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary key |
| booking_code | VARCHAR(30) | Kode booking, unik |
| user_id | BIGINT | Foreign key ke users |
| schedule_id | BIGINT | Foreign key ke schedules |
| booking_date | DATETIME | Waktu pemesanan |
| quantity | INT | Jumlah tiket |
| total_price | DECIMAL(12,2) | Total harga |
| status | VARCHAR(20) | menunggu, dikonfirmasi, dibatalkan |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### E. Relasi Antar Tabel

- Satu user dapat memiliki banyak booking (**User hasMany Booking**).
- Satu booking dimiliki satu user (**Booking belongsTo User**).
- Satu film dapat memiliki banyak jadwal (**Movie hasMany Schedule**).
- Satu jadwal dimiliki satu film (**Schedule belongsTo Movie**).
- Satu jadwal dapat memiliki banyak booking (**Schedule hasMany Booking**).
- Satu booking mengacu pada satu jadwal (**Booking belongsTo Schedule**).

**Catatan:** Rancangan dasar ini menggunakan jumlah tiket dan kuota. Jika diperlukan pemilihan nomor kursi satu per satu dan pencegahan kursi ganda, tambahkan tabel detail kursi/booking serta validasi transaksi.

## 7. Alur Sistem

### A. Alur Admin

1. Admin membuka halaman login.
2. Admin memasukkan email dan password.
3. Sistem memeriksa akun dan role.
4. Jika role admin, sistem menampilkan dashboard admin.
5. Admin memilih menu film, jadwal, atau pemesanan.
6. Admin mengelola data sesuai hak akses.
7. Admin logout.

### B. Alur User

1. User melakukan registrasi atau login.
2. Sistem memeriksa akun user.
3. User masuk ke halaman utama dan melihat daftar film.
4. User memilih film serta jadwal tayang.
5. User memasukkan jumlah tiket.
6. Sistem memeriksa kuota dan menghitung total harga.
7. User mengirim pemesanan.
8. Sistem menyimpan pemesanan dengan status menunggu.
9. User dapat melihat riwayat pemesanan miliknya.
10. User logout.

## 8. Rancangan Halaman

| No. | Halaman | Hak Akses | Keterangan |
|---:|---|---|---|
| 1 | Login | Admin dan User | Masuk aplikasi |
| 2 | Register | User | Membuat akun |
| 3 | Dashboard Admin | Admin | Ringkasan data |
| 4 | Data Film | Admin | Daftar dan CRUD film |
| 5 | Form Film | Admin | Tambah/edit film |
| 6 | Data Jadwal | Admin | Daftar dan CRUD jadwal |
| 7 | Form Jadwal | Admin | Tambah/edit jadwal |
| 8 | Data Pemesanan | Admin | Seluruh pemesanan |
| 9 | Halaman Utama | User | Daftar film |
| 10 | Detail Film | User | Informasi dan jadwal film |
| 11 | Form Pemesanan | User | Memesan tiket |
| 12 | Riwayat Pemesanan | User | Pemesanan milik user |

## 9. Rancangan Route

Contoh pengelompokan route pada `routes/web.php`:

```php
use App\\Http\\Controllers\\Admin\\DashboardController;
use App\\Http\\Controllers\\Admin\\MovieController;
use App\\Http\\Controllers\\Admin\\ScheduleController;
use App\\Http\\Controllers\\Admin\\BookingController as AdminBookingController;
use App\\Http\\Controllers\\User\\HomeController;
use App\\Http\\Controllers\\User\\UserBookingController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('movies', MovieController::class);
        Route::resource('schedules', ScheduleController::class);
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    });

    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');
        Route::post('/bookings', [UserBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings', [UserBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}/cancel', [UserBookingController::class, 'cancel'])->name('bookings.cancel');
    });
});
```

**Catatan implementasi:** Route di atas adalah rancangan awal. Middleware `role` harus dibuat atau disediakan oleh solusi autentikasi/otorisasi yang dipilih dan didaftarkan sesuai mekanisme Laravel 13. Pastikan route user memeriksa kepemilikan booking. Tambahkan route detail film dan jadwal sesuai kebutuhan tampilan.

## 10. Validasi Data

### Validasi Film
- Judul, genre, durasi, klasifikasi usia, dan status wajib sesuai ketentuan.
- Durasi harus berupa angka lebih dari 0.
- Poster harus berupa file gambar dengan batas ukuran.

### Validasi Jadwal
- Film harus dipilih dari data film yang tersedia.
- Tanggal dan jam tayang harus valid.
- Studio wajib diisi.
- Harga tiket harus angka lebih dari 0.
- Kuota kursi harus bilangan bulat lebih dari 0.

### Validasi Pemesanan
- Jadwal harus tersedia.
- Jumlah tiket minimal 1 dan tidak melebihi kuota tersedia.
- Total harga dihitung di server, bukan dipercaya dari input browser.
- Status pemesanan ditentukan oleh sistem.
- User hanya boleh mengakses pemesanannya sendiri.

## 11. Keamanan Aplikasi

1. Menggunakan autentikasi untuk membatasi akses.
2. Password disimpan menggunakan hashing Laravel.
3. Menerapkan middleware atau policy untuk membedakan Admin dan User.
4. Menggunakan CSRF token pada form.
5. Memvalidasi setiap input.
6. Menggunakan Eloquent ORM atau Query Builder untuk mengurangi risiko SQL Injection.
7. Menggunakan escaping Blade untuk mengurangi risiko XSS.
8. Memeriksa kepemilikan booking sebelum user melihat atau membatalkan pesanan.
9. Menghitung total harga dan memeriksa kuota di sisi server.
10. Membatasi tipe dan ukuran file poster.

## 12. Struktur Folder yang Direncanakan

```text
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── DashboardController.php
│   │   ├── MovieController.php
│   │   ├── ScheduleController.php
│   │   └── BookingController.php
│   └── User/
│       ├── HomeController.php
│       └── UserBookingController.php
├── Models/
│   ├── User.php
│   ├── Movie.php
│   ├── Schedule.php
│   └── Booking.php
resources/views/
├── layouts/
├── auth/
├── admin/
│   ├── dashboard.blade.php
│   ├── movies/
│   ├── schedules/
│   └── bookings/
└── user/
    ├── home.blade.php
    ├── movies/
    └── bookings/
database/
├── migrations/
└── seeders/
routes/
└── web.php
```

## 13. Tahapan Pengerjaan

1. Membuat project Laravel 13.
2. Mengatur koneksi database MySQL.
3. Membuat migration tabel users, movies, schedules, dan bookings.
4. Membuat model serta relasi antar tabel.
5. Menyiapkan autentikasi login dan register.
6. Membuat role Admin dan User serta pembatasan akses.
7. Membuat dashboard Admin.
8. Membuat CRUD data film.
9. Membuat CRUD jadwal tayang.
10. Membuat halaman daftar dan detail film untuk User.
11. Membuat fitur pemesanan tiket.
12. Membuat halaman riwayat pemesanan User.
13. Membuat pengelolaan status pemesanan oleh Admin.
14. Mengatur tampilan menggunakan Bootstrap.
15. Menguji seluruh fitur aplikasi.

## 14. Pengujian Aplikasi

| No. | Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Login Admin | Admin masuk dashboard Admin |
| 2 | Login User | User masuk halaman User |
| 3 | User membuka dashboard Admin | Akses ditolak |
| 4 | Admin menambah film | Data film tersimpan |
| 5 | Admin mengubah film | Data film diperbarui |
| 6 | Admin menghapus film | Data terhapus jika tidak terikat transaksi |
| 7 | Admin mengelola jadwal | Data jadwal dapat dikelola |
| 8 | User melihat film | Daftar film tampil |
| 9 | User memesan tiket | Pemesanan tersimpan |
| 10 | User melihat riwayat | Hanya pemesanan miliknya tampil |
| 11 | User membuka booking orang lain | Akses ditolak |
| 12 | Admin mengubah status booking | Status diperbarui |
| 13 | User logout | Sesi pengguna berakhir |

## 15. Kesimpulan

Aplikasi Data Entry Pemesanan Tiket Bioskop berbasis Laravel 13 dirancang untuk mempermudah pengelolaan data film, jadwal tayang, dan transaksi pemesanan tiket. Aplikasi memiliki dua role, yaitu Admin dan User, dengan hak akses berbeda. Admin dapat mengelola data film, jadwal, dan seluruh pemesanan, sedangkan User dapat melihat film, memesan tiket, serta memeriksa riwayat pemesanan sendiri. Project ini menerapkan konsep CRUD, autentikasi, otorisasi, relasi database, validasi, dan keamanan aplikasi web.

---

**Catatan:** Dokumen ini merupakan perancangan project. Implementasi kode, tampilan, middleware role, dan pengujian dilakukan pada tahap pembangunan aplikasi.
