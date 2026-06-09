# Desain Database Sistem Pendukung Keputusan (SPK) Pemilihan Pupuk Kedelai

## 1. Deskripsi Umum Basis Data

Sistem Pendukung Keputusan (SPK) Pemilihan Pupuk Kedelai menggunakan basis data relasional untuk menyimpan data pengguna, fase pertumbuhan kedelai, kriteria evaluasi, jenis pupuk, dan nilai evaluasi pupuk terhadap kriteria tertentu. Database ini dirancang untuk mendukung proses pengambilan keputusan menggunakan metode Simple Additive Weighting (SAW).

---

## 2. Tabel-Tabel Utama

### 2.1 Tabel `users`
**Fungsi**: Menyimpan data pengguna sistem (admin dan user biasa)

| Kolom | Tipe | Constraint | Deskripsi |
|-------|------|-----------|-----------|
| id | BIGINT | PRIMARY KEY, AUTO INCREMENT | Identitas unik pengguna |
| name | VARCHAR(255) | NOT NULL | Nama lengkap pengguna |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email pengguna (unik untuk setiap user) |
| role | ENUM('admin', 'user') | DEFAULT 'user' | Peran pengguna di sistem |
| password | VARCHAR(255) | NOT NULL | Password ter-hash |
| email_verified_at | TIMESTAMP | NULLABLE | Waktu verifikasi email |
| remember_token | VARCHAR(100) | NULLABLE | Token untuk fitur "Remember Me" |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu update terakhir |

**Deskripsi Peran**:
- **admin**: Dapat mengelola fase, kriteria, dan melihat ranking
- **user**: Dapat mengelola pupuk miliknya, menginput nilai, dan melihat hasil ranking

---

### 2.2 Tabel `fases`
**Fungsi**: Menyimpan fase-fase pertumbuhan tanaman kedelai

| Kolom | Tipe | Constraint | Deskripsi |
|-------|------|-----------|-----------|
| id | BIGINT | PRIMARY KEY, AUTO INCREMENT | Identitas unik fase |
| nama_fase | VARCHAR(255) | NOT NULL | Nama fase (Vegetatif, Vegetatif Lanjutan, Generatif) |
| deskripsi | TEXT | NULLABLE | Penjelasan detail tentang fase |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu update terakhir |

**Contoh Data**:
- Vegetatif (V1): Fase awal pertumbuhan tanaman
- Vegetatif Lanjutan (V2): Fase lanjutan pertumbuhan vegetatif
- Generatif: Fase pembentukan buah/biji

---

### 2.3 Tabel `kriterias`
**Fungsi**: Menyimpan kriteria evaluasi pupuk untuk setiap fase pertumbuhan

| Kolom | Tipe | Constraint | Deskripsi |
|-------|------|-----------|-----------|
| id | BIGINT | PRIMARY KEY, AUTO INCREMENT | Identitas unik kriteria |
| fase_id | BIGINT | FOREIGN KEY → fases(id), ON DELETE CASCADE | Referensi ke fase |
| nama_kriteria | VARCHAR(255) | NOT NULL | Nama kriteria (N, P, K, Harga, Mangan, dll) |
| tipe | ENUM('benefit', 'cost') | DEFAULT 'benefit' | Tipe kriteria |
| bobot | DECIMAL(5, 2) | NOT NULL | Bobot kriteria (0.00 - 1.00) |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu update terakhir |

**Penjelasan Tipe Kriteria**:
- **benefit**: Semakin tinggi nilai, semakin baik (N, P, K)
- **cost**: Semakin rendah nilai, semakin baik (Harga)

**Penjelasan Bobot**: Nilai proporsi kepentingan kriteria (jumlah semua bobot = 1.00)

**Contoh Data untuk Fase Vegetatif**:
| nama_kriteria | tipe | bobot |
|---|---|---|
| Nitrogen (N) | benefit | 0.30 |
| Fosfor (P) | benefit | 0.20 |
| Kalium (K) | benefit | 0.20 |
| Harga | cost | 0.20 |
| Mangan | benefit | 0.10 |

---

### 2.4 Tabel `pupuks`
**Fungsi**: Menyimpan data pupuk yang diinput oleh user

| Kolom | Tipe | Constraint | Deskripsi |
|-------|------|-----------|-----------|
| id | BIGINT | PRIMARY KEY, AUTO INCREMENT | Identitas unik pupuk |
| user_id | BIGINT | FOREIGN KEY → users(id), ON DELETE CASCADE | Referensi ke user pemilik |
| nama_pupuk | VARCHAR(255) | NOT NULL | Nama pupuk |
| merek | VARCHAR(255) | NULLABLE | Merek/produsen pupuk |
| deskripsi | TEXT | NULLABLE | Deskripsi pupuk |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu update terakhir |

**Catatan**: Setiap pupuk milik satu user, dan satu user dapat memiliki banyak pupuk

---

### 2.5 Tabel `nilai_pupuks`
**Fungsi**: Menyimpan nilai evaluasi pupuk terhadap kriteria tertentu (tabel junction/bridge)

| Kolom | Tipe | Constraint | Deskripsi |
|-------|------|-----------|-----------|
| id | BIGINT | PRIMARY KEY, AUTO INCREMENT | Identitas unik nilai |
| pupuk_id | BIGINT | FOREIGN KEY → pupuks(id), ON DELETE CASCADE | Referensi ke pupuk |
| kriteria_id | BIGINT | FOREIGN KEY → kriterias(id), ON DELETE CASCADE | Referensi ke kriteria |
| nilai | DECIMAL(10, 2) | NOT NULL | Nilai kandungan/karakteristik pupuk untuk kriteria |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu update terakhir |

**Constraint Unik**: `UNIQUE(pupuk_id, kriteria_id)` - Setiap pupuk hanya dapat memiliki satu nilai untuk satu kriteria

**Catatan**: Hubungan Many-to-Many antara pupuks dan kriterias melalui tabel nilai_pupuks

---

## 3. Relasi Antar Tabel

```
users (1) ──── (M) pupuks
      │
      └── Setiap user dapat memiliki banyak pupuk
      
fases (1) ──── (M) kriterias
      │
      └── Setiap fase memiliki banyak kriteria

pupuks (M) ──── (M) kriterias
      │          │
      └──────────┘ Melalui tabel nilai_pupuks
          (junction table)
```

---

## 4. Diagram Entity-Relationship (ERD)

```
┌─────────────┐
│    USERS    │
├─────────────┤
│ id (PK)     │
│ name        │
│ email (UK)  │
│ role        │
│ password    │
│ timestamps  │
└─────────────┘
      │ (1:M)
      │
      ▼
┌─────────────┐
│   PUPUKS    │
├─────────────┤
│ id (PK)     │
│ user_id(FK) │─────┐
│ nama_pupuk  │     │
│ merek       │     │
│ deskripsi   │     │
│ timestamps  │     │
└─────────────┘     │
      │ (M:M)       │
      │             │
┌─────────────────────────────┐
│    NILAI_PUPUKS             │
├─────────────────────────────┤
│ id (PK)                     │
│ pupuk_id (FK) ─────┘ (M)    │
│ kriteria_id (FK) ──┐ (M)    │
│ nilai              │        │
│ timestamps         │        │
│ UNIQUE(pupuk_id,   │        │
│        kriteria_id)│        │
└─────────────────────────────┘
      │
      ▲ (M:M)
      │
┌─────────────────┐       ┌─────────────┐
│  KRITERIAS      │       │    FASES    │
├─────────────────┤       ├─────────────┤
│ id (PK)         │       │ id (PK)     │
│ fase_id (FK)────┼──────▶│ nama_fase   │
│ nama_kriteria   │(M:1)  │ deskripsi   │
│ tipe            │       │ timestamps  │
│ bobot           │       └─────────────┘
│ timestamps      │
└─────────────────┘
```

---

## 5. Integritas Data

### 5.1 Foreign Key Constraints
- `kriterias.fase_id` → `fases.id` (ON DELETE CASCADE)
- `pupuks.user_id` → `users.id` (ON DELETE CASCADE)
- `nilai_pupuks.pupuk_id` → `pupuks.id` (ON DELETE CASCADE)
- `nilai_pupuks.kriteria_id` → `kriterias.id` (ON DELETE CASCADE)

**Penjelasan**: Jika data fase dihapus, semua kriteria terkait akan dihapus. Jika user dihapus, semua pupuk miliknya akan dihapus, dan otomatis semua nilai evaluasi juga terhapus.

### 5.2 Unique Constraints
- `users.email` - Email setiap pengguna harus unik
- `nilai_pupuks(pupuk_id, kriteria_id)` - Kombinasi pupuk dan kriteria harus unik

---

## 6. Statistik Kardinalitas (Cardinality)

| Relasi | Tipe | Penjelasan |
|--------|------|-----------|
| users ↔ pupuks | 1:M | 1 user dapat memiliki banyak pupuk |
| fases ↔ kriterias | 1:M | 1 fase dapat memiliki banyak kriteria |
| pupuks ↔ kriterias | M:M | 1 pupuk dapat dievaluasi dengan banyak kriteria |
| | | 1 kriteria dapat mengevaluasi banyak pupuk |

---

## 7. Query Contoh

### 7.1 Mendapatkan semua pupuk user beserta nilainya
```sql
SELECT p.id, p.nama_pupuk, p.merek, k.nama_kriteria, np.nilai
FROM pupuks p
JOIN nilai_pupuks np ON p.id = np.pupuk_id
JOIN kriterias k ON np.kriteria_id = k.id
WHERE p.user_id = ?
ORDER BY p.nama_pupuk, k.nama_kriteria;
```

### 7.2 Mendapatkan kriteria untuk fase tertentu
```sql
SELECT k.id, k.nama_kriteria, k.tipe, k.bobot
FROM kriterias k
JOIN fases f ON k.fase_id = f.id
WHERE f.id = ?
ORDER BY k.bobot DESC;
```

### 7.3 Menghitung ranking menggunakan SAW
```sql
SELECT 
    p.id,
    p.nama_pupuk,
    SUM(k.bobot * CASE WHEN k.tipe = 'benefit' 
        THEN np.nilai / (SELECT MAX(nilai) FROM nilai_pupuks WHERE kriteria_id = k.id)
        ELSE (SELECT MIN(nilai) FROM nilai_pupuks WHERE kriteria_id = k.id) / np.nilai
    END) AS skor_akhir
FROM pupuks p
JOIN nilai_pupuks np ON p.id = np.pupuk_id
JOIN kriterias k ON np.kriteria_id = k.id
WHERE p.user_id = ?
GROUP BY p.id, p.nama_pupuk
ORDER BY skor_akhir DESC;
```

---

## 8. Normalisasi Database

Database ini telah dinormalisasi hingga **3NF (Third Normal Form)**:

- **1NF**: Setiap kolom berisi nilai atomik (tidak ada repeating groups)
- **2NF**: Semua non-key attributes bergantung pada primary key
- **3NF**: Tidak ada transitive dependency antar non-key attributes

### Tabel `nilai_pupuks` sebagai Junction Table
Tabel `nilai_pupuks` digunakan untuk menghubungkan relasi M:M antara `pupuks` dan `kriterias`, sesuai dengan prinsip normalisasi database relasional.

---

## 9. Performa dan Optimasi

### 9.1 Indeks yang Direkomendasikan
```sql
-- Index untuk foreign keys (biasanya auto-created oleh Laravel)
CREATE INDEX idx_kriterias_fase_id ON kriterias(fase_id);
CREATE INDEX idx_pupuks_user_id ON pupuks(user_id);
CREATE INDEX idx_nilai_pupuks_pupuk_id ON nilai_pupuks(pupuk_id);
CREATE INDEX idx_nilai_pupuks_kriteria_id ON nilai_pupuks(kriteria_id);

-- Index komposit untuk unique constraint
CREATE UNIQUE INDEX idx_nilai_pupuks_composite ON nilai_pupuks(pupuk_id, kriteria_id);
```

### 9.2 Kecepatan Akses
- Relasi 1:M dapat diakses dengan O(log n) melalui indexed foreign keys
- Relasi M:M dapat diakses melalui junction table dengan performa baik untuk dataset kecil hingga sedang

---

## 10. Skalabilitas

Desain database ini dapat diskalakan untuk:
- **Ribuan pengguna**: Database relasional standar dapat menangani beban ini
- **Jutaan records**: Dapat ditingkatkan dengan partitioning atau indexing yang lebih canggih
- **Multiple phases dan criteria**: Struktur fleksibel memungkinkan penambahan fase dan kriteria baru tanpa perlu modifikasi skema

---

## 11. Migrasi dan Versioning

Database ini menggunakan Laravel Migrations untuk version control:
- Migration files tersimpan di `database/migrations/`
- Setiap perubahan skema tercatat sebagai file terpisah dengan timestamp
- Rollback mudah dilakukan dengan perintah Artisan

---

## 12. Kesimpulan

Desain database SPK Pemilihan Pupuk Kedelai mengikuti best practices:
✅ Normalisasi 3NF  
✅ Referential integrity dengan FK constraints  
✅ Unique constraints untuk data consistency  
✅ Indexed primary dan foreign keys untuk performa  
✅ Fleksibel untuk penambahan kriteria dan fase baru  
✅ Scalable untuk pertumbuhan data di masa depan  

---

**Dibuat untuk**: Laporan Skripsi SPK Pemilihan Pupuk Kedelai  
**Tanggal**: April 2026  
**Status**: Dokumentasi Database Final
