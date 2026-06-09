@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('documentation.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="fas fa-arrow-left"></i> Kembali ke Dokumentasi
            </a>
            <h1><i class="fas fa-database"></i> Desain Database</h1>
            <p class="text-muted">Dokumentasi lengkap struktur database, normalisasi, dan integritas data</p>
        </div>
    </div>

    <!-- Daftar Isi -->
    <div class="row mb-5">
        <div class="col-12">
            <nav class="navbar navbar-expand-lg navbar-light bg-light rounded">
                <div class="container-fluid p-0">
                    <span class="navbar-text fw-bold">Daftar Isi:</span>
                    <ul class="nav ms-3 flex-wrap">
                        <li class="nav-item"><a class="nav-link" href="#users">Users</a></li>
                        <li class="nav-item"><a class="nav-link" href="#fases">Fases</a></li>
                        <li class="nav-item"><a class="nav-link" href="#kriterias">Kriterias</a></li>
                        <li class="nav-item"><a class="nav-link" href="#pupuks">Pupuks</a></li>
                        <li class="nav-item"><a class="nav-link" href="#nilai">Nilai Pupuks</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <!-- TABEL USERS -->
    <div id="users" class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-users"></i> Tabel USERS</h3>
            <p class="text-muted"><strong>Fungsi:</strong> Menyimpan data pengguna sistem (admin dan user biasa)</p>
            
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>Kolom</th>
                            <th>Tipe Data</th>
                            <th>Constraint</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>BIGINT</td>
                            <td>PRIMARY KEY, AUTO INCREMENT</td>
                            <td>Identitas unik pengguna</td>
                        </tr>
                        <tr>
                            <td><code>name</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NOT NULL</td>
                            <td>Nama lengkap pengguna</td>
                        </tr>
                        <tr>
                            <td><code>email</code></td>
                            <td>VARCHAR(255)</td>
                            <td>UNIQUE, NOT NULL</td>
                            <td>Email pengguna (unik untuk setiap user)</td>
                        </tr>
                        <tr>
                            <td><code>role</code></td>
                            <td>ENUM('admin', 'user')</td>
                            <td>DEFAULT 'user'</td>
                            <td>Peran pengguna di sistem</td>
                        </tr>
                        <tr>
                            <td><code>password</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NOT NULL</td>
                            <td>Password ter-hash menggunakan bcrypt</td>
                        </tr>
                        <tr>
                            <td><code>email_verified_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>NULLABLE</td>
                            <td>Waktu verifikasi email</td>
                        </tr>
                        <tr>
                            <td><code>remember_token</code></td>
                            <td>VARCHAR(100)</td>
                            <td>NULLABLE</td>
                            <td>Token untuk fitur "Remember Me"</td>
                        </tr>
                        <tr>
                            <td><code>created_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu pembuatan record</td>
                        </tr>
                        <tr>
                            <td><code>updated_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu update terakhir</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABEL FASES -->
    <div id="fases" class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-leaf"></i> Tabel FASES</h3>
            <p class="text-muted"><strong>Fungsi:</strong> Menyimpan fase-fase pertumbuhan tanaman kedelai</p>
            
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>Kolom</th>
                            <th>Tipe Data</th>
                            <th>Constraint</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>BIGINT</td>
                            <td>PRIMARY KEY, AUTO INCREMENT</td>
                            <td>Identitas unik fase</td>
                        </tr>
                        <tr>
                            <td><code>nama_fase</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NOT NULL</td>
                            <td>Nama fase pertumbuhan</td>
                        </tr>
                        <tr>
                            <td><code>deskripsi</code></td>
                            <td>TEXT</td>
                            <td>NULLABLE</td>
                            <td>Penjelasan detail tentang fase</td>
                        </tr>
                        <tr>
                            <td><code>created_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu pembuatan record</td>
                        </tr>
                        <tr>
                            <td><code>updated_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu update terakhir</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p><strong>Contoh Data:</strong></p>
            <ul>
                <li><strong>Vegetatif (V1):</strong> Fase awal pertumbuhan tanaman (hari 0-35)</li>
                <li><strong>Vegetatif Lanjutan (V2):</strong> Fase lanjutan pertumbuhan vegetatif (hari 35-50)</li>
                <li><strong>Generatif:</strong> Fase pembentukan buah/biji (hari 50+)</li>
            </ul>
        </div>
    </div>

    <!-- TABEL KRITERIAS -->
    <div id="kriterias" class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-check-circle"></i> Tabel KRITERIAS</h3>
            <p class="text-muted"><strong>Fungsi:</strong> Menyimpan kriteria evaluasi pupuk untuk setiap fase pertumbuhan</p>
            
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>Kolom</th>
                            <th>Tipe Data</th>
                            <th>Constraint</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>BIGINT</td>
                            <td>PRIMARY KEY, AUTO INCREMENT</td>
                            <td>Identitas unik kriteria</td>
                        </tr>
                        <tr>
                            <td><code>fase_id</code></td>
                            <td>BIGINT</td>
                            <td>FOREIGN KEY → fases(id)<br>ON DELETE CASCADE</td>
                            <td>Referensi ke fase</td>
                        </tr>
                        <tr>
                            <td><code>nama_kriteria</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NOT NULL</td>
                            <td>Nama kriteria (N, P, K, Harga, Mangan, dll)</td>
                        </tr>
                        <tr>
                            <td><code>tipe</code></td>
                            <td>ENUM('benefit', 'cost')</td>
                            <td>DEFAULT 'benefit'</td>
                            <td>Tipe kriteria (benefit: tinggi lebih baik, cost: rendah lebih baik)</td>
                        </tr>
                        <tr>
                            <td><code>bobot</code></td>
                            <td>DECIMAL(5, 2)</td>
                            <td>NOT NULL</td>
                            <td>Bobot kriteria (0.00 - 1.00, jumlah semua = 1.00)</td>
                        </tr>
                        <tr>
                            <td><code>created_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu pembuatan record</td>
                        </tr>
                        <tr>
                            <td><code>updated_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu update terakhir</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p><strong>Contoh Data untuk Fase Vegetatif:</strong></p>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>nama_kriteria</th>
                            <th>tipe</th>
                            <th>bobot</th>
                            <th>Penjelasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Nitrogen (N)</td>
                            <td><span class="badge bg-success">benefit</span></td>
                            <td>0.30</td>
                            <td>Penting untuk pertumbuhan vegetatif</td>
                        </tr>
                        <tr>
                            <td>Fosfor (P)</td>
                            <td><span class="badge bg-success">benefit</span></td>
                            <td>0.20</td>
                            <td>Penting untuk pembentukan akar</td>
                        </tr>
                        <tr>
                            <td>Kalium (K)</td>
                            <td><span class="badge bg-success">benefit</span></td>
                            <td>0.20</td>
                            <td>Meningkatkan ketahanan tanaman</td>
                        </tr>
                        <tr>
                            <td>Harga</td>
                            <td><span class="badge bg-danger">cost</span></td>
                            <td>0.20</td>
                            <td>Biaya produksi (semakin rendah semakin baik)</td>
                        </tr>
                        <tr>
                            <td>Mangan</td>
                            <td><span class="badge bg-success">benefit</span></td>
                            <td>0.10</td>
                            <td>Elemen mikro penting untuk fotosintesis</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABEL PUPUKS -->
    <div id="pupuks" class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-pills"></i> Tabel PUPUKS</h3>
            <p class="text-muted"><strong>Fungsi:</strong> Menyimpan data pupuk yang diinput oleh user</p>
            
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>Kolom</th>
                            <th>Tipe Data</th>
                            <th>Constraint</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>BIGINT</td>
                            <td>PRIMARY KEY, AUTO INCREMENT</td>
                            <td>Identitas unik pupuk</td>
                        </tr>
                        <tr>
                            <td><code>user_id</code></td>
                            <td>BIGINT</td>
                            <td>FOREIGN KEY → users(id)<br>ON DELETE CASCADE</td>
                            <td>Referensi ke user pemilik pupuk</td>
                        </tr>
                        <tr>
                            <td><code>nama_pupuk</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NOT NULL</td>
                            <td>Nama pupuk</td>
                        </tr>
                        <tr>
                            <td><code>merek</code></td>
                            <td>VARCHAR(255)</td>
                            <td>NULLABLE</td>
                            <td>Merek/produsen pupuk</td>
                        </tr>
                        <tr>
                            <td><code>deskripsi</code></td>
                            <td>TEXT</td>
                            <td>NULLABLE</td>
                            <td>Deskripsi pupuk</td>
                        </tr>
                        <tr>
                            <td><code>created_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu pembuatan record</td>
                        </tr>
                        <tr>
                            <td><code>updated_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu update terakhir</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p><strong>Catatan:</strong> Setiap pupuk milik satu user, dan satu user dapat memiliki banyak pupuk.</p>
        </div>
    </div>

    <!-- TABEL NILAI_PUPUKS -->
    <div id="nilai" class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-chart-line"></i> Tabel NILAI_PUPUKS</h3>
            <p class="text-muted"><strong>Fungsi:</strong> Menyimpan nilai evaluasi pupuk terhadap kriteria tertentu (junction/bridge table)</p>
            
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover">
                    <thead class="table-info">
                        <tr>
                            <th>Kolom</th>
                            <th>Tipe Data</th>
                            <th>Constraint</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>BIGINT</td>
                            <td>PRIMARY KEY, AUTO INCREMENT</td>
                            <td>Identitas unik nilai</td>
                        </tr>
                        <tr>
                            <td><code>pupuk_id</code></td>
                            <td>BIGINT</td>
                            <td>FOREIGN KEY → pupuks(id)<br>ON DELETE CASCADE</td>
                            <td>Referensi ke pupuk</td>
                        </tr>
                        <tr>
                            <td><code>kriteria_id</code></td>
                            <td>BIGINT</td>
                            <td>FOREIGN KEY → kriterias(id)<br>ON DELETE CASCADE</td>
                            <td>Referensi ke kriteria</td>
                        </tr>
                        <tr>
                            <td><code>nilai</code></td>
                            <td>DECIMAL(10, 2)</td>
                            <td>NOT NULL</td>
                            <td>Nilai kandungan/karakteristik pupuk untuk kriteria</td>
                        </tr>
                        <tr>
                            <td><code>created_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu pembuatan record</td>
                        </tr>
                        <tr>
                            <td><code>updated_at</code></td>
                            <td>TIMESTAMP</td>
                            <td>DEFAULT CURRENT_TIMESTAMP</td>
                            <td>Waktu update terakhir</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p><strong>Constraint Unik:</strong> <code>UNIQUE(pupuk_id, kriteria_id)</code> - Setiap pupuk hanya dapat memiliki satu nilai untuk satu kriteria</p>
            <p><strong>Catatan:</strong> Hubungan Many-to-Many antara pupuks dan kriterias melalui tabel nilai_pupuks</p>
        </div>
    </div>

    <!-- Normalisasi -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-sitemap"></i> Normalisasi Database</h3>
            <p>Database ini telah dinormalisasi hingga <strong>3NF (Third Normal Form)</strong>:</p>
            <ul>
                <li><strong>1NF:</strong> Setiap kolom berisi nilai atomik (tidak ada repeating groups)</li>
                <li><strong>2NF:</strong> Semua non-key attributes bergantung pada primary key</li>
                <li><strong>3NF:</strong> Tidak ada transitive dependency antar non-key attributes</li>
            </ul>
            <p class="mt-3">Tabel <code>nilai_pupuks</code> sebagai junction table menghubungkan relasi M:M antara <code>pupuks</code> dan <code>kriterias</code>, sesuai dengan prinsip normalisasi database relasional.</p>
        </div>
    </div>

    <!-- Integritas Data -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-lock"></i> Integritas Data & Foreign Keys</h3>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-secondary">
                        <tr>
                            <th>Foreign Key</th>
                            <th>Tabel</th>
                            <th>Referensi</th>
                            <th>On Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>fase_id</code></td>
                            <td>kriterias</td>
                            <td>fases(id)</td>
                            <td><span class="badge bg-danger">CASCADE</span></td>
                        </tr>
                        <tr>
                            <td><code>user_id</code></td>
                            <td>pupuks</td>
                            <td>users(id)</td>
                            <td><span class="badge bg-danger">CASCADE</span></td>
                        </tr>
                        <tr>
                            <td><code>pupuk_id</code></td>
                            <td>nilai_pupuks</td>
                            <td>pupuks(id)</td>
                            <td><span class="badge bg-danger">CASCADE</span></td>
                        </tr>
                        <tr>
                            <td><code>kriteria_id</code></td>
                            <td>nilai_pupuks</td>
                            <td>kriterias(id)</td>
                            <td><span class="badge bg-danger">CASCADE</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3"><strong>Penjelasan:</strong> Jika data fase dihapus, semua kriteria terkait akan dihapus. Jika user dihapus, semua pupuk miliknya akan dihapus, dan otomatis semua nilai evaluasi juga terhapus.</p>
        </div>
    </div>
</div>

<style>
    h1 {
        color: #1b4332;
        font-weight: 800;
    }
    h3 {
        color: #2d6a4f;
        font-weight: 700;
        border-bottom: 2px solid #52b788;
        padding-bottom: 0.5rem;
    }
    code {
        background-color: #f8f9fa;
        padding: 0.2rem 0.4rem;
        border-radius: 3px;
        color: #e83e8c;
    }
    table code {
        color: #0c5460;
        background-color: #d1ecf1;
    }
</style>
@endsection
