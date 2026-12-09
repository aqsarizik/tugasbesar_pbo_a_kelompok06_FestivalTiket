# Festival Tiket

> **Festival Tiket** adalah REST API yang dibangun menggunakan Laravel 13.45.0 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini digunakan untuk mengelola festival musik, kategori tiket, akun pengguna, pemesanan tiket, pembayaran simulasi, dan E-Ticket. Seluruh respons API menggunakan format JSON tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Festival Tiket merupakan backend API untuk sistem pemesanan tiket festival musik. Sistem mengelola data festival, kategori tiket, kuota dan jumlah tiket terjual, booking, pembayaran, serta E-Ticket yang dibuat setelah pembayaran berhasil.

**Untuk siapa:** API ini ditujukan untuk aplikasi klien yang membutuhkan backend pemesanan tiket festival musik, serta pengelola yang mengelola data festival dan kategori tiket.

**Fitur utama:**

- Mengelola data festival musik (tambah, lihat, ubah, dan hapus).
- Mengelola kategori tiket, harga, kuota, dan jumlah tiket terjual.
- Registrasi, login, dan logout menggunakan Laravel Sanctum.
- Membuat dan melihat booking milik pengguna yang sedang login.
- Membatalkan booking yang masih berstatus pending.
- Melakukan simulasi pembayaran melalui bank transfer atau e-wallet.
- Membuat E-Ticket secara otomatis setelah pembayaran berhasil.
- Melihat E-Ticket dari booking yang sudah dibayar.

**Aturan bisnis yang dijaga:**

1. Jumlah tiket yang dipesan tidak boleh melebihi kuota yang masih tersedia.
2. Jumlah tiket terjual bertambah ketika booking dibuat dan dikembalikan ketika booking pending dibatalkan.
3. Booking hanya dapat dibayar ketika statusnya masih `pending` dan belum memiliki pembayaran.
4. E-Ticket hanya dapat dilihat setelah pembayaran berhasil.
5. Kategori tiket yang sudah memiliki tiket terjual tidak dapat dihapus.
6. Kuota kategori tiket tidak boleh diubah menjadi lebih kecil daripada jumlah tiket yang sudah terjual.
7. Pengguna hanya dapat melihat, membayar, dan membatalkan booking miliknya sendiri.
8. Pembayaran pada project ini merupakan simulasi, bukan integrasi transaksi uang sungguhan.

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
| -- | ------ | ---------------- |
| 1 | Minimal 8 class, satu tanggung jawab | Class dipisahkan pada folder `app/Models`, `app/Http/Controllers/Api`, `app/Repositories`, `app/Services`, `app/Services/Payments`, `app/Exceptions`, dan `app/Enums`. Contohnya `FestivalController`, `BookingController`, `PaymentController`, `FestivalRepository`, `PaymentService`, `Booking`, dan `TicketCategory`. |
| 2 | Inheritance dan composition | Inheritance: `FestivalException` menjadi parent dari `BookingNotFoundException`, `TicketQuotaExceededException`, dan `PaymentFailedException`. Composition: `Booking` memiliki `BookingDetail`, sedangkan `BookingDetail` memiliki `ETicket`; relasi database menggunakan foreign key dengan cascade delete. |
| 3 | Interface dengan minimal 2 implementasi | `PaymentProcessorInterface` diimplementasikan oleh `BankTransferPaymentProcessor` dan `EWalletPaymentProcessor`. |
| 4 | Enum dengan behavior | `App\Enums\BookingStatus` memiliki method `label()` dan `canBePaid()`. |
| 5 | Minimal 3 custom exception yang membawa data | `BookingNotFoundException` membawa `bookingId`; `TicketQuotaExceededException` membawa jumlah diminta dan jumlah tersedia; `PaymentFailedException` membawa `bookingCode`. |
| 6 | Repository pattern dan DI lewat constructor | `FestivalRepositoryInterface` diimplementasikan oleh `FestivalRepository`, binding dilakukan di `app/Providers/AppServiceProvider.php`, dan digunakan melalui constructor injection pada `FestivalController`. `PaymentService` juga menerima processor melalui constructor. |
| 7 | Minimal 8 unit test lulus | Pengujian terakhir: **10 test passed**. Test unit berada di `tests/Unit/`, yaitu `BookingStatusTest.php` dan `PaymentProcessorTest.php`; terdapat juga test bawaan Laravel. |
| 8 | Class diagram (PlantUML) dan ERD | File diagram akan ditempatkan di `docs/diagram/`. Tambahkan file diagram dan ekspor gambarnya ke folder tersebut sebelum pengumpulan akhir. |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4
- **Composer**
- **MySQL** (melalui XAMPP atau Laragon; nyalakan MySQL terlebih dahulu)
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/aqsarizik/ProjekTubesPBO.git
cd ProjekTubesPBO
```

> Jika folder hasil clone bukan folder project Laravel, masuk ke folder `FestivalTiket` yang berisi file `artisan`.

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=festival_tiket
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `festival_tiket` sudah dibuat melalui phpMyAdmin atau MySQL.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Jalankan migration untuk membuat tabel:

```bash
php artisan migrate
```

Project ini menggunakan migration untuk membuat struktur tabel. Jalankan `php artisan migrate:fresh` hanya jika ingin menghapus dan membuat ulang seluruh tabel; perintah tersebut akan menghapus data yang ada.

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses melalui:

```text
http://127.0.0.1:8000/api
```

### 7. Jalankan Unit Test

```bash
php artisan test
```

Hasil pengujian terakhir:

```text
Tests: 10 passed (10 assertions)
```

### 8. Import Collection API

Collection Thunder Client/Postman perlu diekspor dan disimpan di `docs/collection/` sebelum bagian ini digunakan. Setelah file collection tersedia, import file JSON tersebut ke Thunder Client atau Postman, lalu jalankan request sesuai urutan pada bagian **Alur Penggunaan**.

---

## Alur Penggunaan

1. **Registrasi akun** melalui `POST /api/register`.
2. **Login** melalui `POST /api/login` untuk mendapatkan Bearer Token.
3. **Melihat daftar festival musik** melalui `GET /api/festivals`.
4. **Melihat kategori tiket** melalui `GET /api/ticket-categories`.
5. **Membuat booking** melalui `POST /api/bookings` dengan mengirim daftar kategori tiket dan jumlah tiket. Endpoint ini memerlukan Bearer Token.
6. **Melihat detail booking** melalui `GET /api/bookings/{id}`.
7. **Melakukan simulasi pembayaran** melalui `POST /api/bookings/{bookingId}/payment`, dengan metode `bank_transfer` atau `e_wallet`.
8. **Melihat E-Ticket** melalui `GET /api/bookings/{bookingId}/tickets` setelah pembayaran berhasil.
9. **Logout** melalui `POST /api/logout`.

Endpoint yang berada di dalam middleware `auth:sanctum` harus menyertakan header:

```http
Authorization: Bearer <token>
Accept: application/json
```

---

## Endpoint

Semua request memakai header `Accept: application/json`. Endpoint yang dilindungi menggunakan autentikasi juga membutuhkan header `Authorization: Bearer <token>`.

Base URL:

```text
http://127.0.0.1:8000
```

### Autentikasi

| Method | URL | Deskripsi |
| ------ | --- | --------- |
| POST | `http://127.0.0.1:8000/api/register` | Registrasi pengguna baru. Body JSON: `name`, `email`, dan `password`. |
| POST | `http://127.0.0.1:8000/api/login` | Login pengguna. Body JSON: `email` dan `password`; respons memberikan token autentikasi. |
| POST | `http://127.0.0.1:8000/api/logout` | Logout dan mengakhiri token aktif. Memerlukan Bearer Token. |

### Festival

| Method | URL | Deskripsi |
| ------ | --- | --------- |
| GET | `http://127.0.0.1:8000/api/festivals` | Menampilkan seluruh festival. |
| POST | `http://127.0.0.1:8000/api/festivals` | Menambahkan festival. Body JSON berisi `name`, `description`, `location`, `start_date`, `end_date`, dan `status`. |
| GET | `http://127.0.0.1:8000/api/festivals/{id}` | Menampilkan detail festival berdasarkan ID. |
| PUT/PATCH | `http://127.0.0.1:8000/api/festivals/{id}` | Mengubah data festival berdasarkan ID. Kirim field yang didukung validasi controller. |
| DELETE | `http://127.0.0.1:8000/api/festivals/{id}` | Menghapus festival berdasarkan ID. |

### Kategori Tiket

| Method | URL | Deskripsi |
| ------ | --- | --------- |
| GET | `http://127.0.0.1:8000/api/ticket-categories` | Menampilkan seluruh kategori tiket beserta data festival. |
| GET | `http://127.0.0.1:8000/api/ticket-categories/{id}` | Menampilkan detail kategori tiket. |
| POST | `http://127.0.0.1:8000/api/ticket-categories` | Menambahkan kategori tiket. Body JSON: `festival_id`, `name`, `price`, dan `quota`. Memerlukan Bearer Token. |
| PUT | `http://127.0.0.1:8000/api/ticket-categories/{id}` | Mengubah `name`, `price`, atau `quota`. Memerlukan Bearer Token. |
| DELETE | `http://127.0.0.1:8000/api/ticket-categories/{id}` | Menghapus kategori tiket yang belum memiliki tiket terjual. Memerlukan Bearer Token. |

### Booking, Pembayaran, dan E-Ticket

| Method | URL | Deskripsi |
| ------ | --- | --------- |
| GET | `http://127.0.0.1:8000/api/bookings` | Menampilkan booking milik pengguna yang login. Memerlukan Bearer Token. |
| POST | `http://127.0.0.1:8000/api/bookings` | Membuat booking. Body JSON: `items`, berupa array objek dengan `ticket_category_id` dan `quantity`. Memerlukan Bearer Token. |
| GET | `http://127.0.0.1:8000/api/bookings/{id}` | Menampilkan detail booking milik pengguna yang login. Memerlukan Bearer Token. |
| DELETE | `http://127.0.0.1:8000/api/bookings/{id}` | Membatalkan booking yang masih pending. Memerlukan Bearer Token. |
| POST | `http://127.0.0.1:8000/api/bookings/{bookingId}/payment` | Membuat pembayaran simulasi. Body JSON: `payment_method` dengan nilai `bank_transfer` atau `e_wallet`. Memerlukan Bearer Token. |
| GET | `http://127.0.0.1:8000/api/bookings/{bookingId}/payment` | Melihat pembayaran booking. Memerlukan Bearer Token. |
| GET | `http://127.0.0.1:8000/api/bookings/{bookingId}/tickets` | Melihat E-Ticket setelah pembayaran berhasil. Memerlukan Bearer Token. |

### Contoh Body Request

Membuat booking:

```json
{
  "items": [
    {
      "ticket_category_id": 1,
      "quantity": 2
    }
  ]
}
```

Membuat pembayaran simulasi:

```json
{
  "payment_method": "bank_transfer"
}
```

### Contoh Respons E-Ticket

Contoh berikut berasal dari pengujian endpoint E-Ticket yang berhasil. Kode tiket adalah data hasil pengujian pada database saat itu.

**GET** `http://127.0.0.1:8000/api/bookings/1/tickets`

Status: **200 OK**

```json
{
  "success": true,
  "message": "Daftar E-Ticket berhasil diambil",
  "data": [
    {
      "id": 1,
      "booking_detail_id": 1,
      "ticket_code": "ET-ZT6S8XJ8DM14",
      "status": "active",
      "created_at": "2026-12-08T16:56:00.000000Z",
      "updated_at": "2026-12-08T16:56:00.000000Z"
    },
    {
      "id": 2,
      "booking_detail_id": 1,
      "ticket_code": "ET-Z0DRWZ2VVSTH",
      "status": "active",
      "created_at": "2026-12-08T16:56:00.000000Z",
      "updated_at": "2026-12-08T16:56:00.000000Z"
    }
  ]
}
```

> Untuk memenuhi dokumentasi hasil endpoint secara lengkap, salin respons asli dari Thunder Client/Postman untuk endpoint lainnya beserta kode status HTTP. Jangan memasukkan Bearer Token ke README.

### Contoh Respons Error

Berikut kondisi error yang ditangani oleh aplikasi. Salin respons aktual dari Thunder Client/Postman saat pengujian untuk melengkapi contoh JSON masing-masing.

| Kondisi | Method dan URL | Status yang diharapkan |
| ------ | -------------- | ---------------------- |
| Booking tidak ditemukan atau bukan milik pengguna | GET `/api/bookings/{id-yang-tidak-ada}` | **404** |
| Kuota tiket tidak mencukupi | POST `/api/bookings` | **422** |
| Pembayaran gagal | POST `/api/bookings/{bookingId}/payment` | **422** |
| Booking tidak dapat dibayar karena statusnya bukan pending atau sudah memiliki pembayaran | POST `/api/bookings/{bookingId}/payment` | **422** |
| E-Ticket diminta sebelum pembayaran berhasil | GET `/api/bookings/{bookingId}/tickets` | **422** |

---

## ERD

Diagram ERD project Festival Tiket disimpan di folder `docs/diagram/`.

Setelah membuat diagram ERD menggunakan PlantUML dan mengekspor hasilnya menjadi PNG, simpan gambar dengan nama `ERD_Festival_Tiket.png`, lalu tampilkan melalui tautan berikut:

![ERD Festival Tiket](https://github.com/aqsarizik/ProjekTubesPBO/blob/main/ERD%20-%20CLASS%20DAN%20LAPORAN/images/erd%20%26%20class%20diagram/ERD_FestivalTiket.png)

[Source PlantUML ERD](https://github.com/aqsarizik/ProjekTubesPBO/blob/main/ERD%20-%20CLASS%20DAN%20LAPORAN/images/puml/erd.png)

---

## Class Diagram

Class Diagram menggambarkan struktur class dan hubungan OOP pada project Festival Tiket, termasuk controller, model, repository, service, interface, enum, dan custom exception.

Setelah membuat diagram menggunakan PlantUML dan mengekspor hasilnya menjadi PNG, simpan gambar dengan nama `Class_Diagram_Festival_Tiket.png`.

![Class Diagram Festival Tiket](https://github.com/aqsarizik/ProjekTubesPBO/blob/main/ERD%20-%20CLASS%20DAN%20LAPORAN/images/erd%20%26%20class%20diagram/ClassDiagram_FestivalTiket.png)

[Source PlantUML Class Diagram](https://github.com/aqsarizik/ProjekTubesPBO/blob/main/ERD%20-%20CLASS%20DAN%20LAPORAN/images/puml/class_diagram.png)

---

## Tim Pengembang

| Nama | NPM | Kontribusi |
| ---- | --- | ---------- |
| Aqsa Ibnu Rizik | 4525210103 | Membuat database dan migration, Models dan relasi, Festival API, Ticket Category API, Repository Pattern, serta pengujian endpoint Festival dan Ticket Category. |
| Mukhamad Akbar Raffael Ridho | 4525210085 | Membuat Booking API, Payment API, E-Ticket API, Payment Service, Payment Processor, pengujian Booking dan Payment, serta membuat ERD dan Class Diagram |

---

**Repository GitHub:** https://github.com/aqsarizik/ProjekTubesPBO
