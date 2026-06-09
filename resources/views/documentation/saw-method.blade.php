@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('documentation.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="fas fa-arrow-left"></i> Kembali ke Dokumentasi
            </a>
            <h1><i class="fas fa-calculator"></i> Metode Simple Additive Weighting (SAW)</h1>
            <p class="text-muted">Dokumentasi lengkap teori, implementasi, dan contoh perhitungan metode SAW</p>
        </div>
    </div>

    <!-- Pengenalan -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Pendahuluan</h3>
            <p>Sistem Pendukung Keputusan (SPK) Pemilihan Pupuk Kedelai menggunakan metode <strong>Simple Additive Weighting (SAW)</strong> untuk menentukan pupuk terbaik berdasarkan kriteria yang telah ditentukan. Metode SAW adalah salah satu metode Multi-Criteria Decision Making (MCDM) yang paling sederhana dan mudah dipahami.</p>
        </div>
    </div>

    <!-- Teori SAW -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>1. Teori Simple Additive Weighting (SAW)</h3>
            
            <h5 class="mt-4">Definisi</h5>
            <p>Simple Additive Weighting adalah metode pengambilan keputusan multi-kriteria yang menggunakan konsep "weighted sum". Setiap alternatif dievaluasi terhadap setiap kriteria, kemudian nilai-nilai tersebut digabungkan menjadi skor akhir menggunakan bobot yang telah ditentukan.</p>

            <h5 class="mt-4">Prinsip Kerja</h5>
            <ol>
                <li><strong>Normalisasi:</strong> Mengubah nilai kriteria menjadi nilai yang sebanding (0-1)</li>
                <li><strong>Pembobotan:</strong> Mengalikan nilai normalisasi dengan bobot kriteria</li>
                <li><strong>Penjumlahan:</strong> Menjumlahkan semua nilai terbobot untuk mendapatkan skor akhir</li>
            </ol>
        </div>
    </div>

    <!-- Tahapan SAW -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>2. Tahapan Metode SAW</h3>

            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <strong>Tahap 1: Identifikasi Alternatif dan Kriteria</strong>
                </div>
                <div class="card-body">
                    <p><strong>Alternatif (A):</strong> Jenis-jenis pupuk yang akan dievaluasi</p>
                    <p><strong>Kriteria (C):</strong> Parameter evaluasi (N, P, K, Harga, Mangan, dll)</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-success text-white">
                    <strong>Tahap 2: Menentukan Bobot Kriteria (W)</strong>
                </div>
                <div class="card-body">
                    <p>Setiap kriteria diberi bobot kepentingan relatif:</p>
                    <ul>
                        <li>Bobot berkisar 0 hingga 1</li>
                        <li>Jumlah semua bobot = 1.0 (atau 100%)</li>
                        <li>Semakin tinggi bobot, semakin penting kriteria tersebut</li>
                    </ul>
                    <p class="mt-3"><strong>Contoh Bobot untuk Fase Vegetatif:</strong></p>
                    <table class="table table-sm">
                        <tr>
                            <td>W = [0.30, 0.20, 0.20, 0.20, 0.10]</td>
                            <td class="text-muted">(N: 0.30, P: 0.20, K: 0.20, Harga: 0.20, Mangan: 0.10)</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-warning text-dark">
                    <strong>Tahap 3: Membuat Matriks Keputusan (X)</strong>
                </div>
                <div class="card-body">
                    <p>Matriks berisi nilai setiap alternatif untuk setiap kriteria:</p>
                    <div class="table-responsive mt-3">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>C1 (N)</th>
                                    <th>C2 (P)</th>
                                    <th>C3 (K)</th>
                                    <th>C4 (Harga)</th>
                                    <th>C5 (Mangan)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Pupuk A</strong></td>
                                    <td>16%</td>
                                    <td>8%</td>
                                    <td>12%</td>
                                    <td>Rp80.000</td>
                                    <td>0.1%</td>
                                </tr>
                                <tr>
                                    <td><strong>Pupuk B</strong></td>
                                    <td>18%</td>
                                    <td>10%</td>
                                    <td>14%</td>
                                    <td>Rp120.000</td>
                                    <td>0.15%</td>
                                </tr>
                                <tr>
                                    <td><strong>Pupuk C</strong></td>
                                    <td>14%</td>
                                    <td>7%</td>
                                    <td>10%</td>
                                    <td>Rp60.000</td>
                                    <td>0.08%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <strong>Tahap 4: Normalisasi Matriks</strong>
                </div>
                <div class="card-body">
                    <p>Mengubah nilai matrik ke dalam skala yang sama (0-1) dengan formula:</p>
                    
                    <p class="mt-3"><strong>Untuk kriteria Benefit (semakin tinggi semakin baik):</strong></p>
                    <div class="bg-light p-3 rounded mb-3">
                        <code>r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>i</sub>)</code>
                    </div>

                    <p><strong>Untuk kriteria Cost (semakin rendah semakin baik):</strong></p>
                    <div class="bg-light p-3 rounded mb-3">
                        <code>r<sub>ij</sub> = min(x<sub>i</sub>) / x<sub>ij</sub></code>
                    </div>

                    <p class="mt-3"><strong>Hasil Normalisasi:</strong></p>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>C1 (N)</th>
                                    <th>C2 (P)</th>
                                    <th>C3 (K)</th>
                                    <th>C4 (Harga)</th>
                                    <th>C5 (Mangan)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Pupuk A</strong></td>
                                    <td>0.89</td>
                                    <td>0.80</td>
                                    <td>0.86</td>
                                    <td>0.75</td>
                                    <td>0.67</td>
                                </tr>
                                <tr>
                                    <td><strong>Pupuk B</strong></td>
                                    <td>1.00</td>
                                    <td>1.00</td>
                                    <td>1.00</td>
                                    <td>0.50</td>
                                    <td>1.00</td>
                                </tr>
                                <tr>
                                    <td><strong>Pupuk C</strong></td>
                                    <td>0.78</td>
                                    <td>0.70</td>
                                    <td>0.71</td>
                                    <td>1.00</td>
                                    <td>0.53</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-danger text-white">
                    <strong>Tahap 5: Perhitungan Skor Akhir</strong>
                </div>
                <div class="card-body">
                    <p>Mengalikan setiap nilai normalisasi dengan bobot kriteria, kemudian menjumlahkan:</p>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <code>V<sub>i</sub> = Σ(w<sub>j</sub> × r<sub>ij</sub>) = w<sub>1</sub>×r<sub>i1</sub> + w<sub>2</sub>×r<sub>i2</sub> + ... + w<sub>n</sub>×r<sub>in</sub></code>
                    </div>

                    <p class="mt-3"><strong>Dimana:</strong></p>
                    <ul>
                        <li>V<sub>i</sub> = Skor akhir alternatif ke-i</li>
                        <li>w<sub>j</sub> = Bobot kriteria ke-j</li>
                        <li>r<sub>ij</sub> = Nilai normalisasi alternatif i untuk kriteria j</li>
                    </ul>

                    <p class="mt-3"><strong>Contoh Perhitungan untuk Pupuk B:</strong></p>
                    <div class="bg-light p-3 rounded">
                        <p>V(Pupuk B) = 0.30×1.00 + 0.20×1.00 + 0.20×1.00 + 0.20×0.50 + 0.10×1.00</p>
                        <p>= 0.30 + 0.20 + 0.20 + 0.10 + 0.10</p>
                        <p><strong>= 0.90</strong></p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <strong>Tahap 6: Ranking</strong>
                </div>
                <div class="card-body">
                    <p>Mengurutkan alternatif berdasarkan skor akhir dari tertinggi ke terendah:</p>
                    <div class="table-responsive mt-3">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Ranking</th>
                                    <th>Pupuk</th>
                                    <th>Skor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td><strong>1</strong></td>
                                    <td>Pupuk B</td>
                                    <td><strong>0.90</strong></td>
                                    <td><i class="fas fa-star text-warning"></i> Terbaik</td>
                                </tr>
                                <tr>
                                    <td><strong>2</strong></td>
                                    <td>Pupuk A</td>
                                    <td><strong>0.82</strong></td>
                                    <td>Rekomendasi</td>
                                </tr>
                                <tr>
                                    <td><strong>3</strong></td>
                                    <td>Pupuk C</td>
                                    <td><strong>0.77</strong></td>
                                    <td>Cukup Baik</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Implementasi di Sistem -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>3. Implementasi di SPK Pupuk Kedelai</h3>
            
            <h5 class="mt-4">Alur Proses</h5>
            <div class="bg-light p-3 rounded" style="border-left: 4px solid #52b788;">
                <ol>
                    <li>User login dan memilih fase pertumbuhan</li>
                    <li>Sistem mengambil kriteria & bobot dari database (berdasarkan fase)</li>
                    <li>Sistem mengambil pupuk & nilai dari database (milik user untuk fase tertentu)</li>
                    <li>Sistem melakukan normalisasi nilai pupuk (benefit/cost sesuai tipe kriteria)</li>
                    <li>Sistem menghitung skor akhir menggunakan rumus SAW: V<sub>i</sub> = Σ(w<sub>j</sub> × r<sub>ij</sub>)</li>
                    <li>Sistem mengurutkan pupuk dari skor tertinggi (ranking)</li>
                    <li>Sistem menampilkan hasil ranking ke user</li>
                </ol>
            </div>

            <h5 class="mt-4">Tabel Database yang Terlibat</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tabel</th>
                            <th>Peran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>fases</code></td>
                            <td>Menyimpan fase pertumbuhan</td>
                        </tr>
                        <tr>
                            <td><code>kriterias</code></td>
                            <td>Menyimpan kriteria dan bobot untuk setiap fase</td>
                        </tr>
                        <tr>
                            <td><code>pupuks</code></td>
                            <td>Menyimpan data pupuk milik user</td>
                        </tr>
                        <tr>
                            <td><code>nilai_pupuks</code></td>
                            <td>Menyimpan nilai pupuk untuk setiap kriteria</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kelebihan dan Keterbatasan -->
    <div class="row mb-5">
        <div class="col-md-6 mb-3">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <strong><i class="fas fa-check"></i> Kelebihan SAW</strong>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success"></i> Sederhana dan mudah dipahami</li>
                        <li><i class="fas fa-check-circle text-success"></i> Komputasi cepat</li>
                        <li><i class="fas fa-check-circle text-success"></i> Fleksibel terhadap perubahan kriteria</li>
                        <li><i class="fas fa-check-circle text-success"></i> Cocok untuk problem dengan jumlah kriteria sedang (3-10)</li>
                        <li><i class="fas fa-check-circle text-success"></i> Hasil mudah dijelaskan kepada user</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <strong><i class="fas fa-exclamation"></i> Keterbatasan SAW</strong>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-times-circle text-danger"></i> Sensitif terhadap perubahan bobot</li>
                        <li><i class="fas fa-times-circle text-danger"></i> Tidak mempertimbangkan interaksi antar kriteria</li>
                        <li><i class="fas fa-times-circle text-danger"></i> Tidak cocok untuk problem dengan banyak kriteria (>20)</li>
                        <li><i class="fas fa-times-circle text-danger"></i> Membutuhkan skala yang sama untuk semua kriteria</li>
                        <li><i class="fas fa-times-circle text-danger"></i> Rentan terhadap rank reversal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Referensi -->
    <div class="row">
        <div class="col-12">
            <h3>4. Referensi & Bacaan Lebih Lanjut</h3>
            <ul>
                <li>Fishburn, P.C. (1967). Additive Utility with Incomplete Product Set</li>
                <li>Hwang, C.L. & Yoon, K. (1981). Multiple Attribute Decision Making</li>
                <li>Kusumadewi, S. et al. (2006). Fuzzy Multi-Attribute Decision Making (FUZZY MADM)</li>
                <li>Saaty, T.L. (2008). Decision making with the Analytic Hierarchy Process</li>
            </ul>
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
    h5 {
        color: #2d6a4f;
        font-weight: 600;
        margin-top: 1rem;
    }
    code {
        background-color: #f8f9fa;
        padding: 0.2rem 0.4rem;
        border-radius: 3px;
        color: #e83e8c;
        font-size: 0.95rem;
    }
    sub {
        font-size: 0.75rem;
        vertical-align: baseline;
        position: relative;
        bottom: -0.25em;
    }
    .card {
        border-left: 4px solid #52b788;
    }
</style>
@endsection
