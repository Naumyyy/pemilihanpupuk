# 🌱 SPK PEMILIHAN PUPUK KEDELAI

Sistem Pendukung Keputusan untuk memilih pupuk terbaik pada tanaman kedelai menggunakan metode **SAW (Simple Additive Weighting)**.

## 📌 Fitur Utama

### Admin
- ✅ Kelola Fase (Vegetatif, Vegetatif Lanjutan, Generatif)
- ✅ Kelola Kriteria per Fase
- ✅ Set Bobot dan Tipe Kriteria (Benefit/Cost)

### User
- ✅ Input Data Pupuk
- ✅ Input Nilai Kandungan Pupuk per Kriteria
- ✅ Lihat Hasil Ranking dengan Metode SAW
- ✅ Detail Perhitungan Normalisasi dan Preferensi

## 🚀 Cara Install & Jalankan

### 1️⃣ Pastikan Requirement Terpenuhi
- PHP >= 8.0
- MySQL
- Composer
- XAMPP (Apache & MySQL running)

### 2️⃣ Install Dependencies
```bash
composer install
```

### 3️⃣ Generate Application Key
```bash
php artisan key:generate
```

### 4️⃣ Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_pupuk_kedelai
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Buat Database
Buka phpMyAdmin atau MySQL CLI:
```sql
CREATE DATABASE spk_pupuk_kedelai;
```

Atau via command line:
```bash
mysql -u root -e "CREATE DATABASE spk_pupuk_kedelai"
```

### 6️⃣ Jalankan Migration
```bash
php artisan migrate
```

### 7️⃣ Jalankan Seeder (Data Awal)
```bash
php artisan db:seed
```

### 8️⃣ Jalankan Server
```bash
php artisan serve
```

### 9️⃣ Akses Aplikasi
Buka browser dan akses:
```
http://localhost:8000
```

## 🔑 Akun Default

### Admin
- Email: `admin@admin.com`
- Password: `password`

### User
- Email: `user@user.com`
- Password: `password`

## 📊 Metode SAW (Simple Additive Weighting)

### Langkah Perhitungan:

#### 1. Normalisasi
**Benefit:**
```
r_ij = x_ij / max(x_ij)
```

**Cost:**
```
r_ij = min(x_ij) / x_ij
```

#### 2. Nilai Preferensi
```
v_ij = w_j × r_ij
```

#### 3. Total Skor
```
V_i = Σ(v_ij)
```

#### 4. Ranking
Urutkan dari nilai V_i tertinggi ke terendah.

## 📁 Struktur Database

### Tabel Users
- id
- name
- email
- password
- role (admin/user)

### Tabel Fases
- id
- nama_fase
- deskripsi

### Tabel Kriterias
- id
- fase_id (FK)
- nama_kriteria
- tipe (benefit/cost)
- bobot

### Tabel Pupuks
- id
- user_id (FK)
- nama_pupuk
- merek
- deskripsi

### Tabel Nilai_Pupuks
- id
- pupuk_id (FK)
- kriteria_id (FK)
- nilai

## 🎯 Kriteria per Fase

### Fase Vegetatif
- N, P, K
- Harga (cost), Dosis (cost)
- Calsium, Magnesium, Sulfur, Zeng, Molibdenum

### Fase Vegetatif Lanjutan
- N, P, K
- Harga (cost), Dosis (cost)
- Zeng, Magnesium, Besi

### Fase Generatif
- N, P, K
- Harga (cost), Dosis (cost)
- Boron, Sulfur, Molibdenum

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel 10
- **Database:** MySQL
- **Frontend:** Blade Template, Bootstrap 5
- **Icons:** Font Awesome 6

## 📖 Dokumentasi Lengkap

Lihat file `PANDUAN_LENGKAP.md` untuk dokumentasi detail.

## ✅ Hasil Pengujian Otomatis (Terbaru)

Pengujian seluruh test project telah dijalankan pada **24 April 2026** menggunakan perintah:

```bash
php artisan test --testdox
```

Ringkasan hasil:
- Status: **PASS**
- Total test: **2**
- Total assertion: **2**
- Durasi: **0.47s**

Daftar test yang dieksekusi:
- `Tests\\Unit\\ExampleTest` - that true is true
- `Tests\\Feature\\ExampleTest` - the application returns a successful response

Output inti:
```text
OK (2 tests, 2 assertions)
```

## ⚠️ Troubleshooting

### Error: SQLSTATE[HY000] [1049] Unknown database
**Solusi:** Buat database dulu:
```bash
mysql -u root -e "CREATE DATABASE spk_pupuk_kedelai"
```

### Error: Class not found
**Solusi:**
```bash
composer dump-autoload
```

### Error: 419 Page Expired
**Solusi:** Pastikan ada `@csrf` di form

### Error: Route not found
**Solusi:**
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

## 📝 Cara Menggunakan

### Sebagai Admin:
1. Login dengan akun admin
2. Kelola Fase (sudah otomatis terisi via seeder)
3. Kelola Kriteria per fase
4. Set bobot kriteria (total per fase = 1.00)

### Sebagai User:
1. Login dengan akun user
2. Tambah data pupuk
3. Input nilai kandungan untuk setiap kriteria
4. Lihat hasil ranking di menu "Hasil Ranking"

## 🎨 Fitur Aplikasi

Dashboard akan menampilkan:
- Statistik data
- Menu navigasi per role
- Tabel data dengan aksi CRUD
- Hasil perhitungan SAW dengan detail

## 👨‍💻 Developer

Dikembangkan untuk pembelajaran Sistem Pendukung Keputusan (SPK) dengan metode SAW.

## 📄 License

Open source untuk pembelajaran.

---

**Happy Coding! 🚀**
