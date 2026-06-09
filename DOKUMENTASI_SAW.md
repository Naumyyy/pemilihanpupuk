# Dokumentasi Fitur SAW (Simple Additive Weighting)

## Daftar Isi
1. [Ringkasan](#ringkasan)
2. [Arsitektur Sistem](#arsitektur-sistem)
3. [File yang Dibuat](#file-yang-dibuat)
4. [Cara Pemakaian](#cara-pemakaian)
5. [Algoritma Perhitungan](#algoritma-perhitungan)
6. [Struktur Database](#struktur-database)
7. [API Endpoints](#api-endpoints)
8. [Validasi dan Error Handling](#validasi-dan-error-handling)
9. [Contoh Penggunaan](#contoh-penggunaan)

---

## Ringkasan

Fitur **SAW (Simple Additive Weighting)** adalah sistem pendukung keputusan yang membantu petani menentukan keputusan terbaik dalam menggunakan pupuk. User hanya perlu memasukkan:
- **Jenis pupuk** (dipilih dari database)
- **Jumlah pupuk** yang akan digunakan (dalam kg)

Sistem akan menghitung dan memberikan rekomendasi berdasarkan dosis standar.

---

## Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────┐
│                         User                             │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│              routes/web.php (SAW Routes)                │
│        GET /saw/form    POST /saw/calculate            │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│           app/Http/Controllers/SAWController            │
│         - form()                                        │
│         - calculate(CalculateSAWRequest)                │
│         - determineStatus()                             │
└────────────────────┬────────────────────────────────────┘
                     │
        ┌────────────┴────────────┐
        │                         │
        ▼                         ▼
    ┌────────────┐           ┌──────────────────┐
    │ Pupuk      │           │ CalculateSAW     │
    │ Model      │           │ Request          │
    │ (Fetch)    │           │ (Validation)     │
    └────────────┘           └──────────────────┘
        │
        ▼
┌─────────────────────────────────────────────────────────┐
│        Database: pupuks Table                           │
│  - id                                                   │
│  - nama_pupuk                                           │
│  - dosis (kg/ha) ← NEW FIELD                           │
│  - merek                                                │
│  - deskripsi                                            │
└─────────────────────────────────────────────────────────┘
        │
        ▼
┌─────────────────────────────────────────────────────────┐
│           Calculation Process                           │
│  - nilai_dosis = dosis_standar / jumlah_input           │
│  - status = determineStatus()                           │
│  - return result array                                  │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│         resources/views/saw/result.blade.php            │
│              Display Calculation Result                 │
└─────────────────────────────────────────────────────────┘
```

---

## File yang Dibuat

### 1. **Migration File**
```
database/migrations/2024_03_30_000001_add_dosis_to_pupuks_table.php
```
Menambahkan kolom `dosis` ke tabel `pupuks` dengan tipe `DECIMAL(8,2)` untuk menyimpan dosis standar dalam kg/ha.

### 2. **Controller**
```
app/Http/Controllers/SAWController.php
```
Berisi logika utama untuk:
- Menampilkan form input
- Memproses perhitungan SAW
- Menentukan status rekomendasi

### 3. **Form Request (Validation)**
```
app/Http/Requests/CalculateSAWRequest.php
```
Validasi input dari user dengan aturan:
- `pupuk_id`: harus ada di database
- `jumlah_input`: harus positif dan > 0

### 4. **Views**

#### a. Form View
```
resources/views/saw/form.blade.php
```
Menampilkan form untuk:
- Memilih pupuk dari dropdown
- Memasukkan jumlah pupuk (kg)
- Menampilkan informasi rekomendasi

#### b. Result View
```
resources/views/saw/result.blade.php
```
Menampilkan hasil perhitungan:
- Nama pupuk
- Jumlah input
- Dosis standar
- Nilai dosis (SAW)
- Status rekomendasi
- Penjelasan dan saran

### 5. **Updated Files**

#### a. Model: Pupuk
```
app/Models/Pupuk.php
```
Diupdate: Menambahkan `'dosis'` ke array `$fillable`

#### b. Routes
```
routes/web.php
```
Diupdate: 
- Import `SAWController`
- Tambah 3 routes SAW dalam middleware `user`

---

## Cara Pemakaian

### Step 1: Jalankan Migration
```bash
php artisan migrate
```
Ini akan menambahkan kolom `dosis` ke tabel `pupuks`.

### Step 2: Update Data Pupuk (Tambah Dosis)
Pastikan setiap pupuk memiliki nilai `dosis` yang telah diisi di database. Anda bisa:
- Edit manual melalui database
- Update peser seeder
- Atau UI edit pupuk (jika sudah ada)

### Step 3: Akses SAW Form
User dapat mengakses form SAW melalui URL:
```
/saw/form
```

### Step 4: Input dan Submit
1. Pilih pupuk dari dropdown
2. Masukkan jumlah pupuk (kg)
3. Klik "Hitung SAW"

### Step 5: Lihat Hasil
Sistem akan menampilkan:
- Nilai dosis (SAW)
- Status rekomendasi
- Penjelasan dan saran

---

## Algoritma Perhitungan

### 1. **Validasi Input**
```
IF jumlah_input <= 0 THEN
    ERROR: "Jumlah input harus lebih besar dari 0"
END IF
```

### 2. **Hitung Nilai Dosis (Kriteria Cost)**
```
nilai_dosis = dosis_standar / jumlah_input

Contoh:
- Dosis standar = 100 kg/ha
- Jumlah input = 50 kg
- nilai_dosis = 100 / 50 = 2.0
```

### 3. **Tentukan Status**
```
lower_bound = dosis_standar * 0.80  (80% dari standar)
upper_bound = dosis_standar         (100% dari standar)

IF jumlah_input < lower_bound THEN
    status = "Kurang"
ELSE IF jumlah_input <= upper_bound THEN
    status = "Cukup"
ELSE
    status = "Berlebih"
END IF

Contoh (dosis_standar = 100 kg/ha):
- jumlah_input = 70 kg   → Status: "Kurang" (< 80kg)
- jumlah_input = 90 kg   → Status: "Cukup" (80-100kg)
- jumlah_input = 120 kg  → Status: "Berlebih" (> 100kg)
```

---

## Struktur Database

### Tabel: pupuks

| Kolom      | Tipe         | Deskripsi                    |
|------------|--------------|------------------------------|
| id         | BIGINT       | Primary Key                  |
| user_id    | BIGINT       | Foreign Key ke users         |
| nama_pupuk | VARCHAR(255) | Nama pupuk                   |
| merek      | VARCHAR(255) | Merek pupuk (opsional)      |
| deskripsi  | TEXT         | Deskripsi (opsional)        |
| **dosis**  | **DECIMAL**  | **Dosis standar (kg/ha)** ✨ |
| created_at | TIMESTAMP    | Waktu pembuatan             |
| updated_at | TIMESTAMP    | Waktu update terakhir       |

---

## API Endpoints

### 1. **GET /saw/form** 
Menampilkan form input SAW

**Response:** HTML View dengan form

**Middleware:** `auth`, `role:user`

### 2. **POST /saw/calculate**
Menghitung SAW berdasarkan input user

**Request Body:**
```json
{
    "pupuk_id": 1,
    "jumlah_input": 50
}
```

**Response:** HTML View dengan hasil perhitungan

**Middleware:** `auth`, `role:user`

**Validation Rules:**
```php
'pupuk_id' => 'required|exists:pupuks,id'
'jumlah_input' => 'required|numeric|gt:0'
```

### 3. **GET /saw/history** (Opsional)
Menampilkan history perhitungan (implementasi di masa depan)

**Middleware:** `auth`, `role:user`

---

## Validasi dan Error Handling

### Input Validation
```php
// File: app/Http/Requests/CalculateSAWRequest.php

'pupuk_id' => 'required|exists:pupuks,id'
'jumlah_input' => 'required|numeric|gt:0'
```

### Error Messages
| Kondisi | Pesan |
|---------|-------|
| pupuk_id kosong | "Pupuk harus dipilih" |
| pupuk_id tidak valid | "Pupuk tidak ditemukan" |
| jumlah_input kosong | "Jumlah input harus diisi" |
| jumlah_input bukan angka | "Jumlah input harus berupa angka" |
| jumlah_input <= 0 | "Jumlah input harus lebih besar dari 0" |
| dosis_standar belum diatur | "Dosis standar pupuk belum diatur" |

### Exception Handling
```php
// Jika tidak menemukan pupuk
abort(404, 'Pupuk tidak ditemukan');

// Jika dosis_standar null
if (!$dosis_standar) {
    return back()->withError('Dosis standar pupuk belum diatur');
}
```

---

## Contoh Penggunaan

### Skenario 1: Input Valid → Status "Cukup"
```
Pupuk: Urea
Dosis Standar: 100 kg/ha
Jumlah Input: 95 kg

Perhitungan:
nilai_dosis = 100 / 95 = 1.0526
lower_bound = 100 * 0.80 = 80 kg
95 >= 80 AND 95 <= 100 → Status: "Cukup" ✓

Output:
- Nama Pupuk: Urea
- Jumlah Input: 95.00 kg
- Dosis Standar: 100.00 kg/ha
- Nilai Dosis: 1.0526
- Status: Cukup
```

### Skenario 2: Input "Kurang"
```
Pupuk: ZA
Dosis Standar: 50 kg/ha
Jumlah Input: 35 kg

Perhitungan:
nilai_dosis = 50 / 35 = 1.4286
lower_bound = 50 * 0.80 = 40 kg
35 < 40 → Status: "Kurang" ⚠️

Output: Status Kurang dengan rekomendasi menambah pupuk
```

### Skenario 3: Input "Berlebih"
```
Pupuk: TSP
Dosis Standar: 60 kg/ha
Jumlah Input: 100 kg

Perhitungan:
nilai_dosis = 60 / 100 = 0.6
100 > 60 → Status: "Berlebih" ❌

Output: Status Berlebih dengan rekomendasi mengurangi pupuk
```

### Skenario 4: Validasi Error
```
Input:
- pupuk_id: (kosong)
- jumlah_input: -50

Error:
✗ Pupuk harus dipilih
✗ Jumlah input harus lebih besar dari 0
```

---

## Testing

### Manual Testing Checklist

- [ ] Migration berhasil menambah kolom `dosis`
- [ ] Model Pupuk bisa save dengan field `dosis`
- [ ] Form SAW bisa diakses di `/saw/form`
- [ ] Form menampilkan list pupuk dengan dosis
- [ ] Dropdown tidak menampilkan pupuk tanpa dosis
- [ ] Validasi jumlah input negatif berfungsi
- [ ] Perhitungan nilai_dosis correct
- [ ] Status determination correct (Kurang, Cukup, Berlebih)
- [ ] Result view menampilkan semua data dengan correct
- [ ] Link "Hitung Lagi" dan "Kembali" berfungsi
- [ ] Error handling untuk dosis null berfungsi

### Unit Testing (Optional)
```php
// tests/Feature/SAWControllerTest.php
public function test_calculate_saw_with_valid_input()
{
    $pupuk = Pupuk::factory()->create(['dosis' => 100]);
    $response = $this->post('/saw/calculate', [
        'pupuk_id' => $pupuk->id,
        'jumlah_input' => 50,
    ]);
    
    $response->assertStatus(200);
    $response->assertViewHas('result', fn($result) =>
        $result['nilai_dosis'] == 2.0 &&
        $result['status'] == 'Berlebih'
    );
}
```

---

## Integrasi dengan Fitur Lain

### Dashboard User
Tambahkan link ke SAW form di dashboard:
```blade
<a href="{{ route('saw.form') }}" class="btn btn-primary">
    Hitung SAW Pupuk
</a>
```

### Sidebar Navigation
```blade
<li>
    <a href="{{ route('saw.form') }}" class="nav-link">
        <i class="fas fa-calculator"></i> Hitung SAW
    </a>
</li>
```

---

## Troubleshooting

### Problem: Column 'dosis' doesn't exist
**Solusi:** Jalankan migration
```bash
php artisan migrate
```

### Problem: Pupuk tidak muncul di dropdown
**Solusi:** Pastikan field `dosis` sudah diisi pada setiap pupuk
```bash
php artisan tinker
# Pupuk::all()->where('dosis', null);
```

### Problem: Error "Dosis standar pupuk belum diatur"
**Solusi:** Update pupuk dengan dosis value
```bash
php artisan tinker
# Pupuk::find(1)->update(['dosis' => 100]);
```

---

## Pengembangan Lanjutan

### Feature Ideas
1. **History Perhitungan** - Simpan hasil perhitungan untuk ditinjau kembali
2. **Export PDF** - Ekspor hasil perhitungan ke PDF
3. **Multiple Pupuk** - Hitung SAW untuk beberapa pupuk sekaligus
4. **Grafik Visualisasi** - Tampilkan progress vs standar dengan grafik
5. **Recommendation Engine** - Saran otomatis berdasarkan hasil
6. **Database Seeding** - Seeder untuk data pupuk testing dengan dosis

### Database Improvements
1. Tambah tabel `saw_calculations` untuk history
2. Tambah kolom `unit` untuk fleksibilitas satuan
3. Tambah kolom `min_dosis` dan `max_dosis` untuk range

---

## Catatan Penting

⚠️ **PENTING SEBELUM DEPLOY KE PRODUCTION:**

1. ✅ Update PupukController jika ingin form edit pupuk include field dosis
2. ✅ Pastikan semua pupuk existing di production sudah memiliki dosis value
3. ✅ Test validation dan error handling thoroughly
4. ✅ Backup database sebelum menjalankan migration
5. ✅ Dokumentasi untuk user (petani) tentang cara menggunakan fitur ini

---

## Lisensi & Support

Fitur SAW dibuat untuk SPK Pupuk Kedelai.
Untuk pertanyaan atau support, hubungi tim development.

---

**Last Updated:** March 30, 2024
**Version:** 1.0
**Author:** Development Team
