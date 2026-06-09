# SAW Feature - Quick Start Guide

## 📋 Ringkasan Fitur

Fitur **SAW (Simple Additive Weighting)** untuk SPK Pupuk Kedelai memungkinkan user (petani) menghitung keputusan terbaik dalam penggunaan pupuk dengan hanya input:
1. Jenis pupuk
2. Jumlah pupuk (kg)

Sistem akan memberikan rekomendasi berdasarkan dosis standar.

---

## 🚀 Quick Start

### 1. Update Database
```bash
php artisan migrate
```

### 2. Tambah Dosis ke Pupuk Existing
Jika sudah ada data pupuk, update field `dosis` melalui:
- Database query
- Seeder baru
- Admin interface (jika sudah dibuat)

```bash
php artisan tinker
# Pupuk::all()->each(fn($p) => $p->update(['dosis' => 100]));
```

### 3. Akses Fitur
- **URL:** `http://localhost:8000/saw/form`
- **Requirement:** User harus logged in dengan role `user`

---

## 📁 File Structure

```
📦 SPK_PUPUK_KEDELAI
├── 📂 app/Http/Controllers/
│   ├── SAWController.php ⭐ MAIN
│   └── API/SAWAPIController.php (Optional API version)
│
├── 📂 app/Http/Requests/
│   └── CalculateSAWRequest.php (Validation)
│
├── 📂 resources/views/saw/
│   ├── form.blade.php (Input form)
│   └── result.blade.php (Result display)
│
├── 📂 database/migrations/
│   └── 2024_03_30_000001_add_dosis_to_pupuks_table.php
│
├── routes/
│   ├── web.php (Web routes - updated)
│   └── api.php (API routes - optional)
│
└── 📄 DOKUMENTASI_SAW.md (Full documentation)
```

---

## 🔧 Implementasi

### SAWController Methods

#### 1. `form()` - Tampilkan Input Form
```php
Route::get('/saw/form', [SAWController::class, 'form'])
    ->name('saw.form');
```
Menampilkan form dengan dropdown pupuk.

#### 2. `calculate()` - Proses Perhitungan
```php
Route::post('/saw/calculate', [SAWController::class, 'calculate'])
    ->name('saw.calculate');
```
Input: `pupuk_id`, `jumlah_input`

#### 3. `determineStatus()` - Helper untuk status
```php
private function determineStatus($jumlah_input, $dosis_standar)
```

---

## 📊 Algoritma

### Input Validation
```
✓ pupuk_id ada di database
✓ jumlah_input > 0
```

### Perhitungan
```
nilai_dosis = dosis_standar / jumlah_input
```

### Status Determination
```
80% dari standar = lower bound
100% dari standar = upper bound

IF jumlah_input < lower_bound → "Kurang"
ELSE IF jumlah_input <= upper_bound → "Cukup"
ELSE → "Berlebih"
```

### Contoh
```
Dosis Standar: 100 kg/ha
Jumlah Input: 85 kg

nilai_dosis = 100 / 85 = 1.1765
lower_bound = 100 * 0.80 = 80
85 >= 80 AND 85 <= 100 → Status: "Cukup" ✓
```

---

## 🔌 API Endpoints (Optional)

### Get Pupuk List
```
GET /api/saw/pupuks
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_pupuk": "Urea",
      "dosis": 100,
      "merek": "Brand A"
    }
  ]
}
```

### Calculate SAW
```
POST /api/saw/calculate
Authorization: Bearer {token}
Content-Type: application/json

{
  "pupuk_id": 1,
  "jumlah_input": 50
}

Response:
{
  "success": true,
  "data": {
    "id": "1",
    "nama_pupuk": "Urea",
    "jumlah_input": 50.0,
    "dosis_standar": 100.0,
    "nilai_dosis": 2.0,
    "status": "Berlebih",
    "recommendation": "..."
  }
}
```

---

## ✅ Validation Rules

| Field | Rules | Error |
|-------|-------|-------|
| pupuk_id | required, exists:pupuks,id | "Pupuk harus dipilih" |
| jumlah_input | required, numeric, gt:0 | "Harus > 0" |
| dosis | required | "Dosis belum diatur" |

---

## 🎨 UI Components

### Form (saw/form.blade.php)
- ✓ Dropdown pupuk dengan dosis display
- ✓ Numeric input untuk jumlah (kg)
- ✓ Error display
- ✓ Info box dengan penjelasan status
- ✓ Submit button

### Result (saw/result.blade.php)
- ✓ 4 card display (jumlah, dosis, nilai, status)
- ✓ Warna status badge (warning, success, danger)
- ✓ Recommendation alert
- ✓ Detail table
- ✓ "Hitung Lagi" button

---

## 🧪 Testing Checklist

- [ ] Migration berjalan tanpa error
- [ ] Field `dosis` ada di tabel `pupuks`
- [ ] Model Pupuk bisa save dengan `dosis`
- [ ] Form diakses via `/saw/form`
- [ ] Dropdown menampilkan pupuk
- [ ] Validasi error bekerja
- [ ] Perhitungan nilai_dosis correct
- [ ] Status determination correct
- [ ] View result menampilkan data correct
- [ ] Link navigasi berfungsi
- [ ] API endpoint working (jika digunakan)

---

## 🐛 Troubleshooting

| Problem | Solusi |
|---------|--------|
| Column 'dosis' doesn't exist | `php artisan migrate` |
| "Pupuk tidak ditemukan" | Pastikan pupuk_id valid di dropdown |
| "Dosis standar belum diatur" | Update pupuk dengan nilai dosis |
| Validation error | Check input format (numeric, positive) |
| 403 Unauthorized | Login dulu, atau check role:user middleware |

---

## 📌 Important Notes

⚠️ **Sebelum Digunakan:**
1. Jalankan migration untuk tambah kolom `dosis`
2. Update semua pupuk existing dengan nilai dosis
3. Test semua scenario (Kurang, Cukup, Berlebih)
4. Update PupukController jika mau add form dosis di create/edit

---

## 🔗 Integration Points

### navbar/menu
```blade
<a href="{{ route('saw.form') }}" class="nav-link">
    <i class="fas fa-calculator"></i> Hitung SAW
</a>
```

### Dashboard
```blade
<div class="card">
    <a href="{{ route('saw.form') }}" class="btn btn-primary">
        Mulai Perhitungan SAW
    </a>
</div>
```

---

## 📚 Learn More

- **Full Documentation:** `DOKUMENTASI_SAW.md`
- **Code:** `app/Http/Controllers/SAWController.php`
- **Requests:** `app/Http/Requests/CalculateSAWRequest.php`
- **Views:** `resources/views/saw/*.blade.php`

---

## 🤝 Support & Feedback

Untuk pertanyaan atau issue:
1. Check documentation
2. Review code comments
3. Contact development team

---

**Last Updated:** March 30, 2024  
**Version:** 1.0
