# 🌱 PANDUAN LENGKAP - SPK PEMILIHAN PUPUK KEDELAI

## Sistem Pendukung Keputusan dengan Metode SAW (Simple Additive Weighting)

---

## 📋 DAFTAR ISI
1. [Instalasi Laravel](#a-instalasi-laravel)
2. [Database & Migration](#b-database--migration)
3. [Relasi Tabel](#c-relasi-tabel)
4. [Login Multi-Role](#d-sistem-login-multi-role)
5. [Middleware Role](#e-middleware-role)
6. [CRUD](#f-crud)
7. [Implementasi SAW](#g-implementasi-saw)
8. [Hasil Ranking](#h-hasil-ranking)
9. [Struktur Folder](#i-struktur-folder)
10. [Penjelasan Kode](#j-penjelasan-kode)

---

## A. INSTALASI LARAVEL

### 1. Buka Terminal di VS Code (Ctrl + `)

### 2. Install Laravel (sudah dilakukan)
```bash
composer create-project laravel/laravel .
```

### 3. Generate App Key
```bash
php artisan key:generate
```

### 4. Konfigurasi Database (.env)
```env
APP_NAME="SPK Pupuk Kedelai"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_pupuk_kedelai
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database di MySQL (via phpMyAdmin atau Terminal)
```sql
CREATE DATABASE spk_pupuk_kedelai;
```

Atau via Command Line:
```bash
mysql -u root -e "CREATE DATABASE spk_pupuk_kedelai"
```

---

## B. DATABASE & MIGRATION

### Struktur Database

**Tabel yang dibutuhkan:**
1. **users** - Data user dengan role
2. **fases** - Data fase (Vegetatif, Vegetatif Lanjutan, Generatif)
3. **kriterias** - Data kriteria per fase
4. **pupuks** - Data pupuk (alternatif)
5. **nilai_pupuks** - Nilai kandungan pupuk per kriteria

### Jalankan Migration
```bash
# Install Laravel UI untuk authentication
composer require laravel/ui
php artisan ui bootstrap --auth

# Atau buat manual authentication (sudah disediakan)
php artisan migrate

# Jalankan seeder
php artisan db:seed
```

---

## C. RELASI TABEL

### Diagram Relasi
```
users (1) ----< (N) pupuks
fases (1) ----< (N) kriterias
pupuks (1) ----< (N) nilai_pupuks
kriterias (1) ----< (N) nilai_pupuks
```

### Detail Relasi:
1. **User** has many **Pupuk** (1:N)
   - Satu user bisa input banyak pupuk
   
2. **Fase** has many **Kriteria** (1:N)
   - Satu fase punya banyak kriteria dengan bobot berbeda
   
3. **Pupuk** has many **NilaiPupuk** (1:N)
   - Satu pupuk punya banyak nilai untuk berbagai kriteria
   
4. **Kriteria** has many **NilaiPupuk** (1:N)
   - Satu kriteria bisa dinilai di banyak pupuk

---

## D. SISTEM LOGIN MULTI-ROLE

### Role yang tersedia:
- **admin** → Mengelola fase, kriteria, bobot
- **user** → Input data pupuk dan nilai

### Akun Default (via Seeder):

**Admin:**
- Email: admin@admin.com
- Password: password

**User:**
- Email: user@user.com
- Password: password

### Fitur Autentikasi:
- Login
- Logout
- Register (optional)
- Role-based redirect

---

## E. MIDDLEWARE ROLE

### Middleware: `CheckRole`

**Fungsi:**
- Membatasi akses berdasarkan role
- Redirect jika tidak punya akses

**Penggunaan di Route:**
```php
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Route khusus admin
});

Route::middleware(['auth', 'role:user'])->group(function () {
    // Route khusus user
});
```

---

## F. CRUD

### 1. CRUD Fase (Admin)
- **Create:** Tambah fase baru
- **Read:** List semua fase
- **Update:** Edit nama fase
- **Delete:** Hapus fase

### 2. CRUD Kriteria (Admin)
- **Create:** Tambah kriteria per fase
- **Read:** List kriteria per fase
- **Update:** Edit nama, tipe (benefit/cost), bobot
- **Delete:** Hapus kriteria

### 3. CRUD Pupuk (User)
- **Create:** Input data pupuk baru
- **Read:** List pupuk yang diinput user
- **Update:** Edit data pupuk
- **Delete:** Hapus pupuk

### 4. CRUD Nilai Pupuk (User)
- **Create:** Input nilai kandungan pupuk per kriteria
- **Read:** Lihat nilai yang sudah diinput
- **Update:** Edit nilai
- **Delete:** Hapus nilai

---

## G. IMPLEMENTASI PERHITUNGAN SAW

### Langkah-langkah Metode SAW:

#### 1. **Normalisasi Matriks**

**Untuk Kriteria BENEFIT:**
```
r_ij = x_ij / max(x_ij)
```

**Untuk Kriteria COST:**
```
r_ij = min(x_ij) / x_ij
```

Dimana:
- `r_ij` = nilai normalisasi alternatif ke-i pada kriteria ke-j
- `x_ij` = nilai alternatif ke-i pada kriteria ke-j
- `max(x_ij)` = nilai maksimum dari kriteria ke-j
- `min(x_ij)` = nilai minimum dari kriteria ke-j

#### 2. **Perkalian dengan Bobot**
```
v_ij = w_j × r_ij
```

Dimana:
- `v_ij` = nilai preferensi
- `w_j` = bobot kriteria ke-j

#### 3. **Penjumlahan Nilai Preferensi**
```
V_i = Σ(v_ij)
```

#### 4. **Ranking**
Urutkan dari nilai `V_i` tertinggi ke terendah

### Contoh Implementasi (Pseudocode):
```php
// 1. Ambil semua pupuk
// 2. Ambil kriteria berdasarkan fase
// 3. Untuk setiap kriteria:
//    - Cari nilai min/max
//    - Normalisasi
//    - Kalikan bobot
// 4. Jumlahkan hasil
// 5. Urutkan dan buat ranking
```

---

## H. MENAMPILKAN HASIL RANKING

### Halaman Hasil Ranking

**Menampilkan:**
1. Tabel hasil perhitungan SAW
2. Nilai normalisasi per kriteria
3. Nilai preferensi (setelah dikali bobot)
4. Total skor akhir
5. Ranking (1, 2, 3, dst)

**Fitur:**
- Filter berdasarkan fase
- Export ke PDF/Excel (optional)
- Detail perhitungan per pupuk

---

## I. STRUKTUR FOLDER PROJECT

```
SPK_PUPUK_KEDELAI/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── AdminController.php
│   │   │   ├── FaseController.php
│   │   │   ├── KriteriaController.php
│   │   │   ├── PupukController.php
│   │   │   ├── NilaiPupukController.php
│   │   │   └── RankingController.php
│   │   │
│   │   └── Middleware/
│   │       └── CheckRole.php
│   │
│   └── Models/
│       ├── User.php
│       ├── Fase.php
│       ├── Kriteria.php
│       ├── Pupuk.php
│       └── NilaiPupuk.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_xx_xx_create_fases_table.php
│   │   ├── 2024_xx_xx_create_kriterias_table.php
│   │   ├── 2024_xx_xx_create_pupuks_table.php
│   │   └── 2024_xx_xx_create_nilai_pupuks_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── FaseSeeder.php
│       └── KriteriaSeeder.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── fase/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   └── kriteria/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       └── edit.blade.php
│       └── user/
│           ├── dashboard.blade.php
│           ├── pupuk/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           ├── nilai/
│           │   ├── index.blade.php
│           │   └── create.blade.php
│           └── ranking/
│               └── index.blade.php
│
├── routes/
│   └── web.php
│
├── .env
├── composer.json
└── artisan
```

---

## J. PENJELASAN KODE SETIAP BAGIAN

### 1. **Migration**
File migration mendefinisikan struktur tabel database. Dibuat dengan `php artisan make:migration`.

### 2. **Model**
Model adalah representasi tabel di database. Menggunakan Eloquent ORM untuk operasi database.

### 3. **Controller**
Controller menangani logika bisnis aplikasi. Menerima request, memproses data, dan mengembalikan response/view.

### 4. **Middleware**
Middleware adalah filter yang berjalan sebelum request mencapai controller. Digunakan untuk autentikasi dan otorisasi.

### 5. **View (Blade Template)**
View adalah tampilan yang dilihat user. Menggunakan Blade templating engine Laravel.

### 6. **Route**
Route mendefinisikan URL dan menghubungkannya dengan controller method.

### 7. **Seeder**
Seeder digunakan untuk mengisi database dengan data awal/dummy.

---

## 🚀 CARA MENJALANKAN APLIKASI

### 1. Pastikan XAMPP Apache & MySQL Running

### 2. Install Dependencies
```bash
composer install
```

### 3. Generate Key
```bash
php artisan key:generate
```

### 4. Buat Database
```bash
mysql -u root -e "CREATE DATABASE spk_pupuk_kedelai"
```

### 5. Jalankan Migration
```bash
php artisan migrate
```

### 6. Jalankan Seeder
```bash
php artisan db:seed
```

### 7. Jalankan Server
```bash
php artisan serve
```

### 8. Buka Browser
```
http://localhost:8000
```

### 9. Login dengan:
**Admin:**
- Email: admin@admin.com
- Password: password

**User:**
- Email: user@user.com
- Password: password

---

## 📝 FITUR-FITUR APLIKASI

### Admin:
✅ Kelola fase (Vegetatif, Vegetatif Lanjutan, Generatif)
✅ Kelola kriteria per fase
✅ Set bobot kriteria
✅ Set tipe kriteria (Benefit/Cost)
✅ Lihat semua data pupuk dari user
✅ Lihat hasil ranking

### User:
✅ Input data pupuk
✅ Input nilai kandungan pupuk per kriteria
✅ Edit/hapus data pupuk sendiri
✅ Lihat hasil ranking pupuk

---

## 🔧 TROUBLESHOOTING

### Error: SQLSTATE[HY000] [1049] Unknown database
**Solusi:** Buat database dulu via phpMyAdmin atau command line

### Error: Class not found
**Solusi:** Jalankan `composer dump-autoload`

### Error: 419 Page Expired
**Solusi:** Pastikan ada `@csrf` di setiap form

### Error: Route not found
**Solusi:** Jalankan `php artisan route:clear`

---

## 📚 REFERENSI

- Laravel Documentation: https://laravel.com/docs
- Metode SAW: https://simdos.unud.ac.id/uploads/file_penelitian_1_dir/0a6bf086444035c59a0002ec4254cd65.pdf
- Bootstrap: https://getbootstrap.com

---

**Dibuat dengan ❤️ untuk pembelajaran SPK menggunakan Laravel**

