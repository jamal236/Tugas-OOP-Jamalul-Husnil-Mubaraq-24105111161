# DOKUMENTASI OBJECT ORIENTED PROGRAMMING (OOP)
## VeloTrack - Vehicle Management System

### 1. Deskripsi Proyek

VeloTrack merupakan aplikasi berbasis web untuk mengelola data kendaraan, penanggung jawab, jadwal perawatan, riwayat servis, dan biaya operasional kendaraan.

Aplikasi dikembangkan menggunakan PHP dengan framework Laravel dan menerapkan konsep Object Oriented Programming (OOP).

### 2. Implementasi Konsep OOP

#### A. Class dan Object

Class merupakan cetakan untuk membuat objek.

Contoh class pada VeloTrack:
- Vehicle
- Maintenance
- PersonInCharge
- OperationalExpense

Class Vehicle digunakan sebagai cetakan objek kendaraan.

Objek kendaraan memiliki data seperti merek, model, tahun, nomor polisi, dan status kendaraan.

#### B. Attribute dan Method

Attribute merupakan data atau karakteristik yang dimiliki class, sedangkan method merupakan fungsi yang dimiliki class.

Contoh attribute pada Vehicle:
- vehicle_code
- brand
- model
- year
- license_plate
- status

Contoh method:

```php
public function isAvailable(): bool
{
    return $this->status === 'Tersedia';
}
```

Method tersebut digunakan untuk memeriksa ketersediaan kendaraan.

#### C. Encapsulation

Encapsulation merupakan konsep pembungkusan data dan pengaturan akses terhadap properti serta method.

Contoh pada model Vehicle:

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

Properti protected membatasi akses langsung dari luar class. Konfigurasi fillable menentukan atribut yang boleh diisi melalui mass assignment Laravel.

#### D. Inheritance

Inheritance merupakan konsep pewarisan sifat dan kemampuan dari class induk ke class turunan.

Contoh:

```php
class Vehicle extends Model
{
    // Isi class Vehicle
}
```

Class Vehicle mewarisi kemampuan dari class Model milik Laravel, termasuk pengelolaan data melalui Eloquent ORM.

Model Maintenance dan PersonInCharge juga menggunakan pewarisan yang sama.

#### E. Polymorphism

Polymorphism merupakan kemampuan objek berbeda untuk memberikan perilaku berbeda melalui method dengan nama atau kontrak yang sama.

Pada VeloTrack, polymorphism diterapkan menggunakan interface VehicleCost.

Interface:

```php
interface VehicleCost
{
    public function calculateCost(): float;
}
```

Implementasi pertama:

```php
class MaintenanceCost implements VehicleCost
{
    public function calculateCost(): float
    {
        return (float) Maintenance::where('status', 'Selesai')
            ->sum('cost');
    }
}
```

Implementasi kedua:

```php
class OperationalCost implements VehicleCost
{
    public function calculateCost(): float
    {
        return (float) OperationalExpense::sum('amount');
    }
}
```

Kedua class menggunakan method calculateCost(), tetapi memiliki proses perhitungan berbeda.

### 3. Pengujian Polymorphism

Pengujian dilakukan menggunakan Laravel Tinker dengan data dari database VeloTrack.

Hasil pengujian:

| Jenis Biaya | Hasil |
|---|---:|
| Biaya Perawatan | Rp350.000 |
| Biaya Operasional | Rp175.000 |
| Total Biaya | Rp525.000 |

Pengujian membuktikan bahwa kedua objek dapat diproses melalui method calculateCost() dengan hasil sesuai sumber datanya.

### 4. Kesimpulan

VeloTrack menerapkan konsep Object Oriented Programming melalui penggunaan class, object, attribute, method, encapsulation, inheritance, dan polymorphism.

Penerapan konsep tersebut membantu membuat kode program lebih terstruktur, mudah dikembangkan, dan mudah dipelihara.
