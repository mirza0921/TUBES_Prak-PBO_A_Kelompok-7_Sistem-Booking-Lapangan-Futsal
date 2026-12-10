# FutsalBook API

> **FutsalBook API** adalah REST API berbasis Laravel 13 dan PHP 8.4 untuk sistem pemesanan lapangan futsal. API ini digunakan untuk mengelola data pengguna, lapangan, jadwal booking, pembayaran, serta laporan administrasi. Seluruh komunikasi menggunakan format JSON tanpa frontend atau tampilan web.

---

## Penjelasan Project

**Aplikasi apa:**

FutsalBook API merupakan backend sistem pemesanan lapangan futsal yang memungkinkan customer melihat informasi lapangan, memeriksa ketersediaan jadwal, melakukan pemesanan, dan mengirim konfirmasi pembayaran. Sistem juga menyediakan fitur administrasi untuk mengelola lapangan, booking, pembayaran, pengguna, serta laporan.

Data yang dikelola meliputi pengguna, lapangan, booking, pembayaran, dan token autentikasi.

**Untuk siapa:**

- **Customer:** Pengguna yang ingin mencari dan memesan lapangan futsal.
- **Admin:** Pengelola tempat futsal yang bertanggung jawab atas data lapangan, booking, pembayaran, dan laporan.
- **Aplikasi client:** Aplikasi lain yang membutuhkan backend pemesanan lapangan futsal.

**Fitur utama:**

1. Registrasi, login, logout, dan pengelolaan profil pengguna.
2. Melihat, mencari, memfilter, dan memeriksa ketersediaan lapangan.
3. Membuat, melihat, dan membatalkan booking.
4. Mengirim dan melihat konfirmasi pembayaran.
5. Mengelola lapangan melalui hak akses admin.
6. Memverifikasi dan menolak pembayaran.
7. Melihat dashboard, daftar pengguna, laporan pendapatan, dan rekap booking.

**Aturan bisnis yang dijaga:**

1. Registrasi publik hanya dapat membuat akun dengan role `customer`.
2. Kode booking menggunakan awalan `FB-` dan harus unik.
3. Kode pembayaran menggunakan awalan `PAY-` dan harus unik.
4. Booking hanya dapat dilakukan pada lapangan berstatus `AVAILABLE`.
5. Tanggal booking tidak boleh berada di masa lalu.
6. Jam mulai harus lebih awal daripada jam selesai.
7. Durasi booking minimal 60 menit dan merupakan kelipatan 60 menit.
8. Booking harus berada dalam jam operasional lapangan.
9. Booking berstatus `PENDING` dan `CONFIRMED` diperhitungkan dalam pemeriksaan benturan jadwal.
10. Total harga dihitung berdasarkan durasi dikalikan harga per jam.
11. Booking yang sudah dibayar tidak dapat dibatalkan melalui alur customer.
12. Satu booking hanya memiliki maksimal satu pembayaran.
13. Nominal pembayaran tidak boleh melebihi total harga booking.
14. Verifikasi pembayaran harus memiliki nominal yang sama dengan total harga booking.
15. Lapangan yang memiliki riwayat booking tidak dihapus secara fisik, melainkan dinonaktifkan.
16. Pembuatan booking dan pembayaran menggunakan database transaction.

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di Project |
|---|---|---|
| 1 | Minimal 8 class, satu tanggung jawab | Controller, Model, Service, Repository, Middleware, Enum, dan Exception dipisahkan berdasarkan tanggung jawab. |
| 2 | Inheritance dan composition | `BookingService` dan `PaymentService` mewarisi `BaseService`. Service menggunakan repository dan service lain melalui constructor. |
| 3 | Interface dengan minimal 2 implementasi | `BookingRepositoryInterface` diimplementasikan oleh `EloquentBookingRepository` dan `CachedBookingRepository`. |
| 4 | Enum dengan behavior | `BookingStatus`, `PaymentStatus`, dan `FieldStatus` memiliki method untuk membaca label dan memeriksa kondisi status. |
| 5 | Minimal 3 custom exception yang membawa data | `BookingConflictException`, `InvalidBookingException`, dan `PaymentException`. |
| 6 | Repository pattern dan DI lewat constructor | Binding repository berada di `app/Providers/AppServiceProvider.php`, sedangkan dependency diberikan melalui constructor. |
| 7 | Minimal 8 unit test lulus | Test tersedia di `tests/Unit` dan `tests/Feature`. Jumlah test yang lulus harus dicantumkan berdasarkan hasil `php artisan test`. |
| 8 | Class diagram dan ERD PlantUML | File diagram tersedia di `docs/diagram/erd.puml` dan `docs/diagram/class-diagram.puml`. |

---

## Instalasi

### Prasyarat

Sebelum menjalankan project, pastikan perangkat telah memiliki:

- **PHP** >= 8.4.
- **Composer**.
- **MySQL** 8+ melalui XAMPP atau Laragon.
- **Git**.
- **Postman** atau **Thunder Client**.
- Ekstensi PHP yang diperlukan Laravel, termasuk PDO MySQL, OpenSSL, Mbstring, XML, dan DOM.

### 1. Clone Repository

```bash
git clone https://github.com/[username]/[nama-repository].git
cd [nama-repository]/starter
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows CMD:

```bash
copy .env.example .env
```

Untuk PowerShell, Git Bash, Mac, atau Linux:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database di file `.env`:

```env
APP_NAME=FutsalBook
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=futsalbook
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `futsalbook` melalui phpMyAdmin atau MySQL.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Untuk menghapus seluruh tabel dan membuat ulang database beserta data demo:

```bash
php artisan migrate:fresh --seed
```

**Perhatian:** Perintah `migrate:fresh` akan menghapus seluruh tabel dan data pada database yang sedang dikonfigurasi. Gunakan hanya pada database pengembangan atau pengujian.

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses melalui:

```text
http://localhost:8000/api/v1
```

### 7. Jalankan Unit Test

```bash
php artisan test
```

Pastikan seluruh test berjalan tanpa error sebelum project dipresentasikan.

### 8. Import Collection API

Import file berikut ke Postman:

```text
docs/collection/FutsalBook_API.postman_collection.json
```

Gunakan collection tersebut untuk menguji endpoint customer dan admin.

**Akun demo berdasarkan DatabaseSeeder:**

| Role | Email | Password |
|---|---|---|
| Admin | admin@futsalbook.test | Admin12345! |
| Customer | customer1@futsalbook.test | Customer123! |
| Customer | customer2@futsalbook.test | Customer123! |
| Customer | customer3@futsalbook.test | Customer123! |
| Customer | customer4@futsalbook.test | Customer123! |
| Customer | customer5@futsalbook.test | Customer123! |

Ganti kredensial demo sebelum aplikasi digunakan di lingkungan publik.

---

## Alur Penggunaan

### A. Alur Customer

1. Customer melakukan registrasi melalui `POST /api/v1/auth/register`.
2. Customer login melalui `POST /api/v1/auth/login` untuk mendapatkan Bearer Token.
3. Customer melihat profil melalui `GET /api/v1/auth/profile`.
4. Customer melihat daftar lapangan melalui `GET /api/v1/fields`.
5. Customer melihat detail lapangan melalui `GET /api/v1/fields/{field}`.
6. Customer memeriksa jadwal lapangan melalui `GET /api/v1/fields/availability`.
7. Customer membuat booking melalui `POST /api/v1/bookings`.
8. Customer melihat daftar booking melalui `GET /api/v1/bookings`.
9. Customer melihat detail booking melalui `GET /api/v1/bookings/{booking}`.
10. Customer mengirim pembayaran melalui `POST /api/v1/bookings/{booking}/payment`.
11. Customer melihat informasi pembayaran melalui `GET /api/v1/payments/{payment}`.
12. Customer dapat membatalkan booking melalui `PUT /api/v1/bookings/{booking}/cancel` sesuai aturan bisnis.
13. Customer logout melalui `POST /api/v1/auth/logout`.

### B. Alur Admin

1. Admin login menggunakan akun yang tersedia pada DatabaseSeeder.
2. Admin mengelola data lapangan melalui endpoint `/api/v1/admin/fields`.
3. Admin melihat seluruh booking melalui `GET /api/v1/admin/bookings`.
4. Admin memperbarui status booking melalui `PUT /api/v1/admin/bookings/{booking}/status`.
5. Admin melihat seluruh pembayaran melalui `GET /api/v1/admin/payments`.
6. Admin memverifikasi pembayaran melalui `PUT /api/v1/admin/payments/{payment}/verify`.
7. Admin menolak pembayaran melalui `PUT /api/v1/admin/payments/{payment}/reject`.
8. Admin melihat dashboard melalui `GET /api/v1/admin/dashboard`.
9. Admin melihat daftar pengguna melalui `GET /api/v1/admin/users`.
10. Admin melihat laporan pendapatan melalui `GET /api/v1/admin/reports/revenue`.
11. Admin melihat rekap booking melalui `GET /api/v1/admin/reports/bookings`.

---

## Endpoint

Semua request menggunakan header:

```http
Accept: application/json
```

Endpoint yang membutuhkan autentikasi menggunakan:

```http
Authorization: Bearer <token>
```

Base URL:

```text
http://localhost:8000
```

**Catatan:** Kolom hasil respons di bawah perlu diisi menggunakan JSON asli dari Postman atau Thunder Client. Jangan menggunakan respons perkiraan sebagai hasil pengujian.

### Authentication

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| POST | `http://localhost:8000/api/v1/auth/register` | Registrasi customer. Body: `{"name":"Customer Demo","email":"demo@example.com","phone":"081234567890","password":"Password123"}` | Belum diuji |
| POST | `http://localhost:8000/api/v1/auth/login` | Login. Body: `{"email":"customer1@futsalbook.test","password":"Customer123!"}` | Belum diuji |
| POST | `http://localhost:8000/api/v1/auth/logout` | Logout pengguna aktif. | Belum diuji |
| GET | `http://localhost:8000/api/v1/auth/profile` | Melihat profil pengguna aktif. | Belum diuji |
| PUT | `http://localhost:8000/api/v1/auth/profile` | Memperbarui profil. Body: `{"name":"Nama Baru","phone":"081234567890"}` | Belum diuji |

### Fields

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `http://localhost:8000/api/v1/fields` | Melihat seluruh lapangan. | Belum diuji |
| GET | `http://localhost:8000/api/v1/fields/{field}` | Melihat detail lapangan. | Belum diuji |
| GET | `http://localhost:8000/api/v1/fields/availability?date=2027-01-10&start_time=10:00&end_time=12:00` | Memeriksa ketersediaan jadwal lapangan. | Belum diuji |
| POST | `http://localhost:8000/api/v1/admin/fields` | Menambahkan lapangan. Body: `{"name":"Lapangan Demo","field_code":"FLD-DEMO","field_type":"Vinyl","capacity":10,"price_per_hour":200000,"opening_time":"08:00","closing_time":"23:00","status":"AVAILABLE"}` | Belum diuji |
| PUT | `http://localhost:8000/api/v1/admin/fields/{field}` | Memperbarui data lapangan. Body: `{"name":"Lapangan Updated","price_per_hour":220000}` | Belum diuji |
| DELETE | `http://localhost:8000/api/v1/admin/fields/{field}` | Menghapus atau menonaktifkan lapangan sesuai aturan. | Belum diuji |

### Bookings

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `http://localhost:8000/api/v1/bookings` | Melihat booking milik customer. | Belum diuji |
| POST | `http://localhost:8000/api/v1/bookings` | Membuat booking. Body: `{"field_id":1,"booking_date":"2027-01-10","start_time":"10:00","end_time":"12:00","notes":"Booking demo"}` | Belum diuji |
| GET | `http://localhost:8000/api/v1/bookings/{booking}` | Melihat detail booking. | Belum diuji |
| PUT | `http://localhost:8000/api/v1/bookings/{booking}/cancel` | Membatalkan booking. | Belum diuji |

### Payments

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| POST | `http://localhost:8000/api/v1/bookings/{booking}/payment` | Mengirim pembayaran. Body: `{"payment_method":"Transfer","amount":320000}` | Belum diuji |
| GET | `http://localhost:8000/api/v1/payments/{payment}` | Melihat detail pembayaran. | Belum diuji |
| GET | `http://localhost:8000/api/v1/admin/payments` | Melihat seluruh pembayaran. | Belum diuji |
| PUT | `http://localhost:8000/api/v1/admin/payments/{payment}/verify` | Memverifikasi pembayaran. | Belum diuji |
| PUT | `http://localhost:8000/api/v1/admin/payments/{payment}/reject` | Menolak pembayaran. | Belum diuji |

### Admin

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `http://localhost:8000/api/v1/admin/dashboard` | Melihat statistik dashboard. | Belum diuji |
| GET | `http://localhost:8000/api/v1/admin/bookings` | Melihat seluruh booking. | Belum diuji |
| PUT | `http://localhost:8000/api/v1/admin/bookings/{booking}/status` | Memperbarui status booking. Body: `{"booking_status":"COMPLETED"}` | Belum diuji |
| GET | `http://localhost:8000/api/v1/admin/users` | Melihat seluruh pengguna. | Belum diuji |
| GET | `http://localhost:8000/api/v1/admin/reports/revenue` | Melihat laporan pendapatan. | Belum diuji |
| GET | `http://localhost:8000/api/v1/admin/reports/bookings` | Melihat rekap booking. | Belum diuji |

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
|---|---|---|
| Data tidak ditemukan | GET `/api/v1/fields/{id-tidak-ada}` | Isi dengan JSON asli hasil pengujian. |
| Validasi gagal | POST `/api/v1/bookings` | Isi dengan JSON asli hasil pengujian HTTP 422. |
| Booking bentrok | POST `/api/v1/bookings` | Isi dengan JSON asli hasil pengujian. |
| Pembayaran tidak sesuai | PUT `/api/v1/admin/payments/{payment}/verify` | Isi dengan JSON asli hasil pengujian. |

---

## ERD

ERD menggambarkan hubungan antarentitas dalam database FutsalBook API, yaitu:

- `users`
- `fields`
- `bookings`
- `payments`
- `personal_access_tokens`

Relasi utama:

1. User memiliki banyak Booking (1:N).
2. Field memiliki banyak Booking (1:N).
3. Booking memiliki nol atau satu Payment (1:0..1).
4. User memiliki banyak Personal Access Token melalui relasi polymorphic.

![Entity Relationship Diagram](docs/diagram/erd.png)
![Entity Relationship Diagram](docs/diagram/erd(1).png)


Source PlantUML: `docs/diagram/erd.puml`.

---

## Class Diagram

Class Diagram menggambarkan struktur class dan hubungan antarbagian aplikasi FutsalBook API.

Diagram mencakup:

- Model.
- Controller.
- Service.
- Repository Interface.
- Repository Implementation.
- Enum.
- Custom Exception.
- Middleware.

Hubungan yang ditampilkan meliputi inheritance, composition, dependency injection, realization, dan association.

![Class Diagram](docs/diagram/class-diagram.png)
![Class Diagram](docs/diagram/class-diagram(1).png)

Source PlantUML: `docs/diagram/class-diagram.puml`.


## Tim Pengembang

| Nama                              | NPM        | Kontribusi |
|-----------------------------------|------------|------------|
| Muhamad Aria Khalil Mirzahamzah   | 4525210094 | Pengembangan FutsalBook API |
| Ayu Arimbi                        | 4525210140 | Pengembangan FutsalBook API |

