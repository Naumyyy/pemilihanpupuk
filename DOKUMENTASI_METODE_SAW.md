# Dokumentasi Metode Simple Additive Weighting (SAW) pada SPK Pupuk Kedelai

## 1. Pendahuluan

Sistem Pendukung Keputusan (SPK) Pemilihan Pupuk Kedelai menggunakan metode **Simple Additive Weighting (SAW)** untuk menentukan pupuk terbaik berdasarkan kriteria yang telah ditentukan. Metode SAW adalah salah satu metode Multi-Criteria Decision Making (MCDM) yang paling sederhana dan mudah dipahami.

---

## 2. Teori Simple Additive Weighting (SAW)

### 2.1 Definisi
Simple Additive Weighting adalah metode pengambilan keputusan multi-kriteria yang menggunakan konsep "weighted sum". Setiap alternatif dievaluasi terhadap setiap kriteria, kemudian nilai-nilai tersebut digabungkan menjadi skor akhir menggunakan bobot yang telah ditentukan.

### 2.2 Prinsip Kerja
1. **Normalisasi**: Mengubah nilai kriteria menjadi nilai yang sebanding (0-1)
2. **Pembobotan**: Mengalikan nilai normalisasi dengan bobot kriteria
3. **Penjumlahan**: Menjumlahkan semua nilai terbobot untuk mendapatkan skor akhir

---

## 3. Tahapan Metode SAW

### Tahap 1: Identifikasi Alternatif dan Kriteria
**Alternatif (A)**: Jenis-jenis pupuk yang akan dievaluasi
**Kriteria (C)**: Parameter evaluasi (N, P, K, Harga, Mangan, dll)

### Tahap 2: Menentukan Bobot Kriteria (W)
Setiap kriteria diberi bobot kepentingan relatif:
- Bobot berkisar 0 hingga 1
- Jumlah semua bobot = 1.0 (atau 100%)
- Semakin tinggi bobot, semakin penting kriteria tersebut

**Contoh Bobot untuk Fase Vegetatif**:
```
W = [0.30, 0.20, 0.20, 0.20, 0.10]
    ↑     ↑    ↑    ↑    ↑
    N     P    K    Harga Mangan
```

### Tahap 3: Membuat Matriks Keputusan (X)
Matriks berisi nilai setiap alternatif untuk setiap kriteria:

```
         C1(N)  C2(P)  C3(K)  C4(Harga)  C5(Mangan)
Pupuk 1  16%    8%     12%    Rp80.000   0.1%
Pupuk 2  18%    10%    14%    Rp120.000  0.15%
Pupuk 3  14%    7%     10%    Rp60.000   0.08%
```

### Tahap 4: Normalisasi Matriks
Mengubah nilai matrik ke dalam skala yang sama (0-1) dengan formula:

**Untuk kriteria Benefit (semakin tinggi semakin baik)**:
```
rij = xij / max(xi)
```

**Untuk kriteria Cost (semakin rendah semakin baik)**:
```
rij = min(xi) / xij
```

**Contoh Normalisasi**:
- N (benefit): max = 18% → r = nilai/18%
- Harga (cost): min = Rp60.000 → r = 60.000/nilai

Hasil normalisasi:
```
         C1(N)  C2(P)  C3(K)  C4(Harga)  C5(Mangan)
Pupuk 1  0.89   0.80   0.86   0.75       0.67
Pupuk 2  1.00   1.00   1.00   0.50       1.00
Pupuk 3  0.78   0.70   0.71   1.00       0.53
```

### Tahap 5: Perhitungan Skor Akhir
Mengalikan setiap nilai normalisasi dengan bobot kriteria, kemudian menjumlahkan:

```
Vi = Σ(wj × rij)
   = w1×ri1 + w2×ri2 + w3×ri3 + ... + wn×rin
```

**Dimana**:
- Vi = Skor akhir alternatif ke-i
- wj = Bobot kriteria ke-j
- rij = Nilai normalisasi alternatif i untuk kriteria j

**Contoh Perhitungan untuk Pupuk 2**:
```
V(Pupuk 2) = 0.30×1.00 + 0.20×1.00 + 0.20×1.00 + 0.20×0.50 + 0.10×1.00
           = 0.30 + 0.20 + 0.20 + 0.10 + 0.10
           = 0.90
```

### Tahap 6: Ranking
Mengurutkan alternatif berdasarkan skor akhir dari tertinggi ke terendah:

```
Ranking  Pupuk        Skor   Posisi
1        Pupuk 2      0.90   ⭐ Terbaik
2        Pupuk 1      0.82
3        Pupuk 3      0.74
```

---

## 4. Implementasi di SPK Pupuk Kedelai

### 4.1 Alur Proses

```
┌─────────────────────────────────────────┐
│  User Login & Pilih Fase Pertumbuhan    │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Ambil Kriteria & Bobot dari DB         │
│  (berdasarkan fase yang dipilih)        │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Ambil Pupuk & Nilai dari DB            │
│  (milik user untuk fase tertentu)       │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Normalisasi Nilai Pupuk                │
│  (benefit/cost sesuai tipe kriteria)    │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Hitung Skor Akhir (SAW)                │
│  Vi = Σ(wj × rij)                      │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Ranking Pupuk                          │
│  (urut dari skor tertinggi)             │
└──────────────┬──────────────────────────┘
               │
               ▼
┌─────────────────────────────────────────┐
│  Tampilkan Hasil Ranking ke User        │
└─────────────────────────────────────────┘
```

### 4.2 Tabel Database yang Terlibat

| Tabel | Peran |
|-------|-------|
| `fases` | Menyimpan fase pertumbuhan |
| `kriterias` | Menyimpan kriteria dan bobot untuk setiap fase |
| `pupuks` | Menyimpan data pupuk milik user |
| `nilai_pupuks` | Menyimpan nilai pupuk untuk setiap kriteria |

### 4.3 Pseudo Code

```python
function calculateSAW(userId, faseId):
    # 1. Ambil kriteria untuk fase tertentu
    kriterias = DB.query("SELECT * FROM kriterias WHERE fase_id = ?", faseId)
    
    # 2. Ambil pupuk user
    pupuks = DB.query("SELECT * FROM pupuks WHERE user_id = ?", userId)
    
    # 3. Ambil nilai untuk setiap pupuk
    nilaiPupuks = DB.query("SELECT * FROM nilai_pupuks WHERE pupuk_id IN (?)", pupukIds)
    
    scores = {}
    
    FOR EACH pupuk IN pupuks:
        totalScore = 0
        
        FOR EACH kriteria IN kriterias:
            nilai = nilaiPupuks[pupuk.id][kriteria.id].nilai
            
            # Normalisasi
            IF kriteria.tipe == "benefit":
                maxNilai = MAX(nilai_pupuks WHERE kriteria_id = kriteria.id)
                rij = nilai / maxNilai
            ELSE:  # cost
                minNilai = MIN(nilai_pupuks WHERE kriteria_id = kriteria.id)
                rij = minNilai / nilai
            
            # Pembobotan dan penjumlahan
            totalScore += kriteria.bobot * rij
        
        scores[pupuk.id] = totalScore
    
    # 4. Urutkan dari skor tertinggi
    ranking = SORT(scores, descending)
    
    RETURN ranking
```

### 4.4 Implementasi di Controller

Lihat file `app/Http/Controllers/SAWController.php` untuk implementasi aktual.

---

## 5. Contoh Kasus Lengkap

### Skenario
- **Fase**: Vegetatif (V1)
- **User**: Petani A
- **Pupuk yang dievaluasi**: 3 jenis pupuk

### Data Input

**Kriteria & Bobot**:
```
Kriteria    Tipe     Bobot
N           benefit  0.30
P           benefit  0.20
K           benefit  0.20
Harga       cost     0.20
Mangan      benefit  0.10
```

**Nilai Pupuk**:
```
           N      P     K      Harga        Mangan
Pupuk A    16%    8%    12%    Rp80.000     0.1%
Pupuk B    18%    10%   14%    Rp120.000    0.15%
Pupuk C    14%    7%    10%    Rp60.000     0.08%
```

### Tahap Normalisasi

**Max Value**:
- N: max = 18% (Pupuk B)
- P: max = 10% (Pupuk B)
- K: max = 14% (Pupuk B)
- Harga: min = Rp60.000 (Pupuk C)
- Mangan: max = 0.15% (Pupuk B)

**Normalisasi Result**:
```
           N      P      K      Harga    Mangan
Pupuk A    0.89   0.80   0.86   0.75     0.67
Pupuk B    1.00   1.00   1.00   0.50     1.00
Pupuk C    0.78   0.70   0.71   1.00     0.53
```

### Perhitungan Skor Akhir

```
V(Pupuk A) = 0.30×0.89 + 0.20×0.80 + 0.20×0.86 + 0.20×0.75 + 0.10×0.67
           = 0.267 + 0.160 + 0.172 + 0.150 + 0.067
           = 0.816

V(Pupuk B) = 0.30×1.00 + 0.20×1.00 + 0.20×1.00 + 0.20×0.50 + 0.10×1.00
           = 0.300 + 0.200 + 0.200 + 0.100 + 0.100
           = 0.900 ✓ TERBAIK

V(Pupuk C) = 0.30×0.78 + 0.20×0.70 + 0.20×0.71 + 0.20×1.00 + 0.10×0.53
           = 0.234 + 0.140 + 0.142 + 0.200 + 0.053
           = 0.769
```

### Hasil Ranking

```
Peringkat  Pupuk       Skor      Rekomendasi
1          Pupuk B     0.900     ⭐ Sangat Direkomendasikan
2          Pupuk A     0.816     ✓ Direkomendasikan
3          Pupuk C     0.769     ◯ Cukup
```

---

## 6. Kelebihan dan Keterbatasan SAW

### Kelebihan
✅ Sederhana dan mudah dipahami  
✅ Komputasi cepat  
✅ Fleksibel terhadap perubahan kriteria  
✅ Cocok untuk problem dengan jumlah kriteria sedang (3-10)  
✅ Hasil mudah dijelaskan kepada user  

### Keterbatasan
⚠️ Sensitif terhadap perubahan bobot  
⚠️ Tidak mempertimbangkan interaksi antar kriteria  
⚠️ Tidak cocok untuk problem dengan banyak kriteria (>20)  
⚠️ Membutuhkan skala yang sama untuk semua kriteria  

---

## 7. Validasi Hasil SAW

### 7.1 Uji Sensitivitas
Perubahan bobot sedikit dapat mengubah ranking:
```
Skenario 1: N=0.30, P=0.20, K=0.20, Harga=0.20, Mangan=0.10 → Ranking: B, A, C
Skenario 2: N=0.40, P=0.15, K=0.15, Harga=0.20, Mangan=0.10 → Ranking: B, A, C (sama)
Skenario 3: N=0.10, P=0.20, K=0.20, Harga=0.40, Mangan=0.10 → Ranking: C, A, B (berbeda!)
```

### 7.2 Pengujian Lapangan
Rekomendasi SAW perlu divalidasi dengan:
- Hasil panen aktual
- Feedback dari petani
- Perbandingan dengan metode manual

---

## 8. Pengembangan Lebih Lanjut

Metode alternatif yang dapat dipertimbangkan:
- **TOPSIS**: Mempertimbangkan distance terhadap ideal dan anti-ideal solution
- **AHP**: Hierarchical decision making dengan pairwise comparison
- **ELECTRE**: Lebih kompleks tapi hasilnya lebih robust
- **Machine Learning**: Neural network untuk prediction yang lebih akurat

---

## 9. Kesimpulan

Metode SAW dipilih untuk SPK Pupuk Kedelai karena:
1. **Simplicity**: Mudah diimplementasikan dan dimengerti petani
2. **Interpretability**: Hasil dapat dijelaskan dengan sederhana
3. **Flexibility**: Mudah menambah/mengubah kriteria
4. **Performance**: Proses komputasi cepat
5. **Relevance**: Cocok untuk problem pengambilan keputusan pemilihan pupuk

---

**Referensi**:
- Fishburn, P.C. (1967). Additive Utility with Incomplete Product Set
- Hwang, C.L. & Yoon, K. (1981). Multiple Attribute Decision Making
- Kusumadewi, S. et al. (2006). Fuzzy Multi-Attribute Decision Making (FUZZY MADM)

**Dibuat untuk**: Laporan Skripsi SPK Pemilihan Pupuk Kedelai  
**Tanggal**: April 2026  
**Status**: Dokumentasi Metode Final
