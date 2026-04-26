# 🩸 SunBlood - Panduan Instalasi PHP

## Langkah-langkah Setup

### 1. Persiapan
- Pastikan XAMPP sudah terinstall dan berjalan
- Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel

### 2. Copy File
- Copy folder `sunblood` ke: `C:/xampp/htdocs/sunblood`
- Pastikan struktur folder seperti ini:
```
sunblood/
├── index.php
├── database.sql
├── includes/
│   └── db.php          ← konfigurasi database
├── pages/
│   ├── availability.php
│   ├── consultation.php
│   ├── emergency.php
│   ├── feedback.php
│   └── regis.php
├── admin/
│   └── dashboard.php
├── api/
│   └── blood_availability.php
└── assets/
    ├── css/            ← copy semua CSS dari project lama
    ├── js/             ← sudah ada
    ├── imgs/           ← copy semua gambar dari project lama
    └── data/
        └── bloodAvailability.json
```

### 3. Setup Database
1. Buka browser → `http://localhost/phpmyadmin`
2. Klik **Import** di menu atas
3. Pilih file `database.sql`
4. Klik **Go**

### 4. Konfigurasi Database
Buka `includes/db.php` dan sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // username phpMyAdmin kamu
define('DB_PASS', '');           // password (biasanya kosong di XAMPP)
define('DB_NAME', 'sunblood');
```

### 5. Copy Assets dari Project Lama
Copy folder berikut dari project HTML lama ke folder yang sama di sunblood:
- `assets/css/` → semua file CSS
- `assets/imgs/` → semua gambar

### 6. Jalankan
Buka browser → `http://localhost/sunblood`

---

## Login Admin
- URL: `http://localhost/sunblood/pages/regis.php`
- Username: `admin`
- Password: `password`

> ⚠️ **Ganti password setelah login pertama!**
> Di phpMyAdmin, jalankan:
> ```sql
> UPDATE admin SET password = '$2y$10$HASH_BARU' WHERE username = 'admin';
> ```
> Gunakan https://bcrypt-generator.com untuk generate hash.

---

## Fitur yang Tersedia
| Fitur | Deskripsi |
|-------|-----------|
| Halaman Utama | Informasi donor darah, FAQ |
| Ketersediaan Darah | Data stok darah dari database (real-time) |
| Konsultasi | Chatbot interaktif donor darah |
| Emergency Request | Form darurat tersimpan ke database |
| Feedback | Feedback tersimpan ke database |
| Login Petugas | Autentikasi dengan session PHP |
| Dashboard Admin | Kelola permintaan, update stok, lihat feedback |

---

## Struktur Database
- `rumah_sakit` - Data rumah sakit
- `stok_darah` - Stok darah per golongan per RS
- `permintaan_darurat` - Form emergency request
- `feedback` - Feedback pengguna
- `admin` - Akun petugas/admin
