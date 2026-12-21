# VeloTrack – Vehicle Management System

**Sistem Pengelolaan Kendaraan Berbasis Web**

VeloTrack merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan kendaraan operasional perusahaan. Aplikasi ini menyediakan fitur pengelolaan data kendaraan, penanggung jawab, jadwal perawatan, riwayat servis, biaya operasional, dan laporan kendaraan.

Proyek ini dibuat untuk memenuhi tugas praktikum **Object Oriented Programming (OOP)** dengan menerapkan lima konsep utama pemrograman berorientasi objek.

---

## 1. Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Aplikasi | VeloTrack |
| Tema | Sistem Pengelolaan Kendaraan |
| Bahasa Pemrograman | PHP |
| Framework | Laravel |
| Database | SQLite |
| Frontend | HTML, CSS, JavaScript |
| CSS Framework | Tailwind CSS |
| Konsep Pemrograman | Object Oriented Programming (OOP) |

## 2. Fitur Aplikasi

VeloTrack memiliki beberapa fitur utama:

1. **Dashboard** – Menampilkan ringkasan jumlah kendaraan, status kendaraan, jadwal perawatan, dan total biaya.
2. **Data Kendaraan** – Mengelola informasi kendaraan, termasuk merek, model, nomor polisi, tahun, dan status.
3. **Penanggung Jawab** – Mengelola data pegawai yang bertanggung jawab terhadap kendaraan.
4. **Jadwal Perawatan** – Mencatat dan mengelola jadwal serta proses perawatan kendaraan.
5. **Riwayat Servis** – Menampilkan riwayat perawatan kendaraan yang telah selesai.
6. **Biaya Operasional** – Mencatat pengeluaran kendaraan seperti BBM, tol, parkir, dan pencucian.
7. **Laporan** – Menampilkan ringkasan kendaraan, biaya perawatan, biaya operasional, dan total pengeluaran berdasarkan periode.
8. **Pengaturan Akun** – Mengelola informasi profil administrator dan mengganti password akun.

## 3. Penerapan Konsep OOP

Program VeloTrack menerapkan lima konsep utama Object Oriented Programming.

### A. Class dan Object

Class merupakan cetakan untuk membuat objek. Pada VeloTrack terdapat beberapa class, antara lain:

- `Vehicle`
- `Maintenance`
- `PersonInCharge`
- `OperationalExpense`

Contohnya, class `Vehicle` digunakan sebagai cetakan untuk merepresentasikan data kendaraan. Data Honda HR-V yang tersimpan dalam database dapat direpresentasikan sebagai objek dari class tersebut.

### B. Attribute dan Method

Attribute merupakan data yang dimiliki oleh suatu class, sedangkan method merupakan fungsi atau perilaku yang dapat dijalankan oleh class.

Contoh attribute pada class `Vehicle`:

- `vehicle_code`
- `brand`
- `model`
- `year`
- `license_plate`
- `status`

Contoh method:

```php
public function isAvailable(): bool
{
    return $this->status === 'Tersedia';
}
```

Method tersebut digunakan untuk memeriksa apakah kendaraan memiliki status tersedia.

### C. Encapsulation

Encapsulation merupakan konsep pembungkusan data dan pengaturan akses terhadap properti dalam class.

Contoh penerapan pada class `Vehicle`:

```php
protected $fillable = [
    'vehicle_code',
    'brand',
    'model',
    'year',
    'license_plate',
    'vehicle_type',
    'color',
    'fuel_type',
    'odometer',
    'status',
    'description',
    'person_in_charge_id',
];
```

Penggunaan `protected` membatasi akses langsung terhadap properti dari luar class. Sementara itu, `$fillable` menentukan atribut yang diizinkan untuk proses mass assignment Laravel.

### D. Inheritance

Inheritance merupakan konsep pewarisan atribut dan method dari class induk kepada class turunan.

Contoh penerapan:

```php
class Vehicle extends Model
{
    // Atribut dan method Vehicle
}
```

Class `Vehicle` mewarisi class `Model` dari Laravel sehingga dapat menggunakan kemampuan Eloquent ORM untuk mengelola data kendaraan.

Konsep pewarisan yang sama juga diterapkan pada model `Maintenance`, `PersonInCharge`, dan `OperationalExpense`.

### E. Polymorphism

Polymorphism merupakan kemampuan objek yang berbeda untuk memiliki perilaku berbeda melalui method dengan nama atau kontrak yang sama.

Pada VeloTrack, konsep ini diterapkan menggunakan interface `VehicleCost` dengan method `calculateCost()`.

Contoh interface:

```php
interface VehicleCost
{
    public function calculateCost(): float;
}
```

Interface tersebut diimplementasikan oleh dua class:

- `MaintenanceCost` untuk menghitung total biaya perawatan.
- `OperationalCost` untuk menghitung total biaya operasional.

Keduanya memiliki method `calculateCost()`, tetapi proses perhitungannya berbeda.

Contoh pengujian:

```php
$calculator = new App\OOP\CostCalculator();

$total = $calculator->calculateTotal([
    $maintenance,
    $operational
]);
```

Hasil pengujian menggunakan data VeloTrack:

| Jenis Biaya | Hasil |
|---|---:|
| Biaya Perawatan | Rp350.000 |
| Biaya Operasional | Rp175.000 |
| **Total Biaya** | **Rp525.000** |

Hasil tersebut membuktikan bahwa kedua objek dapat diproses melalui kontrak interface yang sama dengan implementasi perhitungan berbeda.

## 4. Teknologi yang Digunakan

- PHP 8.4
- Laravel 12
- SQLite
- HTML5
- CSS3
- JavaScript
- Tailwind CSS
- Vite

## 5. Cara Menjalankan Program

Pastikan PHP, Composer, Node.js, dan NPM telah terpasang pada komputer.

### Langkah 1 – Clone Repository

```bash
git clone URL_REPOSITORY
```

### Langkah 2 – Masuk ke Folder Proyek

```bash
cd VeloTrack
```

### Langkah 3 – Instal Dependensi PHP

```bash
composer install
```

### Langkah 4 – Buat File Environment

```bash
copy .env.example .env
```

### Langkah 5 – Generate Application Key

```bash
php artisan key:generate
```

### Langkah 6 – Siapkan Database

Pastikan konfigurasi SQLite sudah sesuai pada file `.env` dan file database tersedia.

Jika database demo belum tersedia, buat file SQLite dan jalankan migrasi:

```bash
php artisan migrate --seed
```

### Langkah 7 – Instal Dependensi Frontend

```bash
npm install
```

### Langkah 8 – Build Asset

```bash
npm run build
```

### Langkah 9 – Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

**Catatan:** Akun administrator demo dan data awal perlu disiapkan sesuai konfigurasi database yang disertakan dalam repository.

## 6. Struktur Direktori

```text
VeloTrack/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── OOP/
│       ├── VehicleCost.php
│       ├── MaintenanceCost.php
│       ├── OperationalCost.php
│       └── CostCalculator.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── docs/
│   └── screenshots/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── DOKUMENTASI_OOP.md
├── README.md
├── composer.json
└── package.json
```

## 7. Tujuan Pengembangan

Pengembangan VeloTrack bertujuan untuk menerapkan konsep Object Oriented Programming dalam sebuah aplikasi pengelolaan kendaraan berbasis web. Dengan adanya sistem ini, pengelolaan data kendaraan, penanggung jawab, perawatan, dan pengeluaran operasional dapat dilakukan secara lebih terstruktur.

## 8. Penutup

VeloTrack merupakan implementasi tugas praktikum OOP dengan tema Sistem Pengelolaan Kendaraan. Melalui proyek ini, konsep Class dan Object, Attribute dan Method, Encapsulation, Inheritance, serta Polymorphism diterapkan dalam pengembangan aplikasi.

Aplikasi diharapkan dapat membantu pengelolaan kendaraan operasional secara lebih efektif, terorganisasi, dan mudah digunakan.

---

**VeloTrack – Vehicle Management System**  
*Project Praktikum Object Oriented Programming (OOP)*


## Dokumentasi Tampilan Aplikasi

Berikut adalah beberapa tampilan dari aplikasi VeloTrack.

### 1. Landing Page
![Landing Page](docs/screenshots/Screenshot%202026-12-22%20040332.png)

### 2. Halaman Login
![Login](docs/screenshots/Screenshot%202026-12-22%20040343.png)

### 3. Dashboard
![Dashboard](docs/screenshots/Screenshot%202026-12-22%20040440.png)

### 4. Data Kendaraan
![Data Kendaraan](docs/screenshots/Screenshot%202026-12-22%20040449.png)

### 5. Data Penanggung Jawab
![Data PIC](docs/screenshots/Screenshot%202026-12-22%20040457.png)

### 6. Pemeliharaan Kendaraan
![Pemeliharaan](docs/screenshots/Screenshot%202026-12-22%20040510.png)

### 7. Riwayat Servis
![Riwayat Servis](docs/screenshots/Screenshot%202026-12-22%20040520.png)

### 8. Biaya Operasional
![Biaya Operasional](docs/screenshots/Screenshot%202026-12-22%20040528.png)

### 9. Laporan
![Laporan](docs/screenshots/Screenshot%202026-12-22%20040546.png)

### 10. Profil dan Pengaturan
![Profil](docs/screenshots/Screenshot%202026-12-22%20040554.png)
