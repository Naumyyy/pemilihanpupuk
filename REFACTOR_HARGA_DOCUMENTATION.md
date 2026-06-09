# Refactor Sistem SPK - Ubah Kriteria Harga dan Hapus Dosis

## 📋 Ringkasan Perubahan

Telah dilakukan refactor lengkap sistem SPK (Simple Additive Weighting) sesuai dengan requirement:

### ✅ Perubahan Utama:
1. **Hapus Kriteria "Dosis"** - Dihapus sepenuhnya dari database dan sistem
2. **Ubah Kriteria "Harga"** - Dari 1 input → 2 input (Harga Total + Berat Kemasan)
3. **Perhitungan Otomatis** - Harga per Kg = Harga Total ÷ Berat Kemasan
4. **Update Label** - "Harga" → "Harga per Kg (Cost)"
5. **Validasi Ketat** - Berat kemasan tidak boleh 0, pembagian aman

---

## 🗄️ Struktur Database

### Database Migrations
```
✓ 2024_04_09_000001_add_harga_columns_to_nilai_pupuks_table.php
  - Tambah: kolom `harga_total` (decimal 12,2)
  - Tambah: kolom `berat_kemasan` (decimal 10,2)

✓ 2024_04_09_000002_remove_dosis_and_update_harga_kriteria.php
  - Hapus: Kriteria "Dosis" dan semua data terkait
  - Update: Label kriteria "Harga" → "Harga per Kg (Cost)"
```

### Tabel `nilai_pupuks` (Updated)
```sql
- id
- pupuk_id
- kriteria_id
- nilai                    -- Menyimpan harga_per_kg
- harga_total             -- Baru: Harga produk (Rp)
- berat_kemasan           -- Baru: Berat kemasan (kg)
- created_at
- updated_at
```

---

## 💻 File yang Diubah

### 1. Models
**`app/Models/NilaiPupuk.php`**
```php
protected $fillable = [
    'pupuk_id',
    'kriteria_id',
    'nilai',
    'harga_total',        // NEW
    'berat_kemasan',      // NEW
];
```

### 2. Controllers
**`app/Http/Controllers/NilaiPupukController.php`**

#### Method: `store()`
- ✓ Validasi `berat_kemasan > 0`
- ✓ Hitung `harga_per_kg = harga_total / berat_kemasan`
- ✓ Simpan ke kolom `nilai` sebagai nilai SAW
- ✓ Simpan `harga_total` dan `berat_kemasan` untuk referensi

#### Method: `update()`
- ✓ Sama dengan store, untuk edit data
- ✓ Validasi berat_kemasan tidak boleh 0

#### Method: `create()` & `edit()`
- ✓ Load data `harga_total` dan `berat_kemasan` dari database
- ✓ Pass ke blade form dengan struktur data yang aman

### 3. Views/Forms
**`resources/views/user/nilai/create.blade.php`** & **`edit.blade.php`**

Form khusus untuk kriteria "Harga":
```
┌─────────────────────────────────────────────┐
│ 🏷️  Harga per Kg (Cost)                     │
├─────────────────────────────────────────────┤
│                                             │
│  Harga Total (Rp)      Berat Kemasan (kg)  │
│  ┌────────────────┐    ┌────────────────┐  │
│  │  50000         │    │  10            │  │
│  └────────────────┘    └────────────────┘  │
│                                             │
│  Harga per Kg (Rp) [Readonly]               │
│  ┌────────────────┐                        │
│  │  5000.00       │  (Otomatis)            │
│  └────────────────┘                        │
│                                             │
└─────────────────────────────────────────────┘
```

### 4. JavaScript
**Form Calculations:**
```javascript
function calculateHargaPerKg(kriteriaId) {
    // Ambil nilai input
    hargaTotal = input harga_total
    beratKemasan = input berat_kemasan
    
    // Validasi
    if (beratKemasan > 0 && hargaTotal > 0) {
        hargaPerKg = hargaTotal / beratKemasan
        display harga_per_kg readonly field
    } else {
        clear display
    }
}

// Jalankan otomatis saat form di-load
```

---

## 🔄 Alur Perhitungan SAW

### 1. Input Data (Form Nilai Pupuk)
```
User input:
- Harga Total: 50.000 Rp
- Berat Kemasan: 10 kg

Form menghitung:
- Harga per Kg = 50.000 / 10 = 5.000 Rp/kg
```

### 2. Penyimpanan Data
```
NilaiPupuk tabel:
- nilai = 5000.00              (untuk SAW)
- harga_total = 50000          (referensi)
- berat_kemasan = 10           (referensi)
```

### 3. Perhitungan SAW (RankingController)
```
Kriteria: Harga per Kg (Cost)
Tipe: Cost (semakin kecil semakin baik)

Rumus normalisasi Cost:
  r_ij = min(x_j) / x_ij

Contoh:
- Pupuk A: 5000 Rp/kg
- Pupuk B: 8000 Rp/kg
- Pupuk C: 3000 Rp/kg (min)

Normalisasi:
- A: 3000 / 5000 = 0.6
- B: 3000 / 8000 = 0.375
- C: 3000 / 3000 = 1.0 (terbaik)
```

### 4. Hasil Ranking
```
Semakin besar nilai normalisasi → Semakin baik
Pupuk C (1.0) > Pupuk A (0.6) > Pupuk B (0.375)
```

---

## ✅ Validasi & Error Handling

### Server-side (Controller)
```php
// Validasi berat_kemasan tidak boleh 0
if ($beratKemasan == 0) {
    skip atau reject input
}

// Safe division
if ($beratKemasan > 0 && $hargaTotal > 0) {
    harga_per_kg = hargaTotal / beratKemasan
} else {
    harga_per_kg = NULL (tidak diinput)
}
```

### Client-side (JavaScript)
```javascript
// Validasi input real-time
if (beratKemasan > 0 && hargaTotal > 0) {
    calculate and display harga_per_kg
} else {
    clear display
}
```

---

## 📝 Cara Kerja

### Menambah/Edit Nilai Pupuk dengan Harga

1. **Buka Form Input Nilai Pupuk**
   - Menu: Nilai Pupuk → Tambah Baru

2. **Pilih Pupuk dan Fase** (sesuai kriteria yang ada)

3. **Isi Data Harga**
   ```
   - Input "Harga Total (Rp)": 50000
   - Input "Berat Kemasan (kg)": 10
   - Field "Harga per Kg" otomatis terisi: 5000.00
   ```

4. **Isi Data Kriteria Lain** (sesuai kebutuhan)
   - Misalnya: N, P, K, dll (sesuai fase)

5. **Simpan**
   - Sistem akan menyimpan harga_per_kg ke kolom `nilai`

---

## 🧪 Testing Checklist

- [ ] Cek database: kolom `harga_total` dan `berat_kemasan` sudah ada
- [ ] Cek kriteria "Dosis" sudah dihapus
- [ ] Cek kriteria "Harga" label berubah jadi "Harga per Kg (Cost)"
- [ ] Form input dengan 2 field harga
- [ ] JavaScript auto-calculate harga_per_kg
- [ ] Validasi berat_kemasan > 0
- [ ] Simpan data berhasil
- [ ] Ranking SAW menampilkan hasil benar
- [ ] Cost formula: r_ij = min(xj) / xij

---

## 📁 File Summary

### Migrations Created
```
database/migrations/
├── 2024_04_09_000001_add_harga_columns_to_nilai_pupuks_table.php
└── 2024_04_09_000002_remove_dosis_and_update_harga_kriteria.php
```

### Files Modified
```
app/
├── Models/
│   └── NilaiPupuk.php (fillable updated)
└── Http/Controllers/
    └── NilaiPupukController.php (create, store, edit, update updated)

resources/views/user/nilai/
├── create.blade.php (form khusus Harga)
└── edit.blade.php (form khusus Harga)
```

---

## 🚀 Catatan Penting

1. **Kolom `nilai` sekarang menyimpan harga_per_kg**: 
   - Kolom ini digunakan untuk perhitungan SAW
   - Tidak perlu modifikasi RankingController

2. **Backward Compatibility**:
   - Kriteria lama (selain Harga) tetap berfungsi
   - Hanya kriteria "Dosis" yang dihapus
   - Kriteria "Harga" berubah menjadi 2 input

3. **Safe Division**:
   - Berat kemasan harus > 0
   - Jika kosong atau 0, tidak disimpan
   - mencegah division by zero

4. **Cost vs Benefit**:
   - Harga per Kg adalah **Cost** (semakin kecil semakin baik)
   - Formula: r_ij = min(xj) / x_ij
   - RankingController sudah handle ini

---

## 📞 Support

Jika ada pertanyaan atau issue:
1. Check file-file yang sudah dimodifikasi
2. Verify database migrations sudah dijalankan
3. Clear cache: `php artisan cache:clear`
4. Lihat error logs: `storage/logs/laravel.log`
