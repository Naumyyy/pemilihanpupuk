@extends('layouts.app')

@section('title', 'Dashboard SPK Pupuk Kedelai')

@section('styles')
<style>
    .hero-agri {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 1.75rem;
        border: 1px solid #d8e9d9;
        background:
            linear-gradient(135deg, #1f5f44 0%, #3d8c63 55%, #89b67a 100%);
        box-shadow: 0 18px 40px rgba(23, 62, 45, 0.24);
        color: #f6fff7;
    }

    .hero-agri::after {
        content: '';
        position: absolute;
        right: -70px;
        top: -70px;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0) 68%);
    }

    .hero-agri-title {
        font-weight: 800;
        font-size: clamp(1.4rem, 2vw, 2rem);
        line-height: 1.35;
        margin-bottom: 0.65rem;
    }

    .hero-agri-subtitle {
        margin-bottom: 0;
        max-width: 780px;
        color: rgba(246, 255, 247, 0.92);
        font-size: 0.98rem;
        line-height: 1.75;
    }

    .hero-ornament {
        position: absolute;
        right: 1.15rem;
        bottom: 1rem;
        display: flex;
        gap: 0.65rem;
    }

    .hero-ornament-badge {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }

    .stat-card {
        height: 100%;
        border-radius: 20px;
        border: 1px solid #dcead9;
        background: #ffffff;
        box-shadow: 0 14px 28px rgba(40, 71, 53, 0.08);
        overflow: hidden;
    }

    .stat-card .card-body {
        padding: 1.15rem 1.15rem 1rem;
    }

    .stat-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.78rem;
        padding: 0.32rem 0.65rem;
        border-radius: 999px;
        border: 1px solid transparent;
        margin-bottom: 0.85rem;
        font-weight: 700;
    }

    .tag-green {
        color: #20543e;
        background: #e8f7ec;
        border-color: #cbead4;
    }

    .tag-soil {
        color: #674d3a;
        background: #f7ede3;
        border-color: #ebd9c8;
    }

    .tag-lime {
        color: #2e5d2e;
        background: #f0f8df;
        border-color: #dbeab6;
    }

    .stat-value {
        font-size: clamp(1.6rem, 2.8vw, 2.1rem);
        font-weight: 800;
        margin: 0;
        line-height: 1.2;
        color: #193a2a;
    }

    .stat-caption {
        color: #5f6f5f;
        margin-top: 0.35rem;
        margin-bottom: 0;
        font-size: 0.92rem;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #fff;
    }

    .icon-leaf { background: linear-gradient(145deg, #2d6a4f, #52b788); }
    .icon-criteria { background: linear-gradient(145deg, #8f6b4d, #b99372); }
    .icon-ranking { background: linear-gradient(145deg, #4f772d, #90a955); }

    .guide-card {
        border-radius: 22px;
        border: 1px solid #dfe9df;
        box-shadow: 0 12px 34px rgba(42, 66, 51, 0.09);
    }

    .guide-header {
        border-bottom: 1px solid #e8efe8;
        padding: 1.1rem 1.3rem;
        background: linear-gradient(180deg, #f7fbf4 0%, #fdfdfb 100%);
        border-radius: 22px 22px 0 0;
    }

    .guide-item {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        padding: 1rem 1.3rem;
        border-bottom: 1px dashed #e5ece3;
    }

    .guide-item:last-child {
        border-bottom: none;
    }

    .guide-step {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
        color: #1f5f44;
        background: #e5f3ea;
        border: 1px solid #c7e3d0;
    }

    .guide-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #1e3729;
    }

    .guide-desc {
        margin: 0.15rem 0 0;
        color: #627163;
        font-size: 0.9rem;
    }

    .tips-wrap {
        border-top: 1px solid #e7ede7;
        padding: 1rem 1.3rem 1.2rem;
        background: #fbfdf9;
        border-radius: 0 0 22px 22px;
    }

    .tips-wrap ul {
        margin: 0.45rem 0 0;
        padding-left: 1.1rem;
    }

    .tips-wrap li {
        margin-bottom: 0.42rem;
        color: #546355;
    }

    @media (max-width: 991.98px) {
        .hero-agri {
            padding: 1.35rem;
        }

        .hero-ornament {
            position: static;
            margin-top: 1rem;
            justify-content: flex-start;
        }
    }
</style>
@endsection

@section('content')
@php
    $totalKriteria = \App\Models\Kriteria::distinct('nama_kriteria')->count('nama_kriteria');
    $statusRekomendasi = $totalPupuk > 0 ? 'Siap diproses SAW' : 'Belum ada alternatif';
@endphp

<div class="hero-agri mb-4">
    <h2 class="hero-agri-title">Sistem Pendukung Keputusan Pemilihan Pupuk Terbaik untuk Tanaman Kedelai</h2>
    <p class="hero-agri-subtitle">
        Aplikasi ini membantu pengguna membandingkan alternatif pupuk berdasarkan kandungan unsur hara dan kriteria pendukung lainnya menggunakan metode SAW.
    </p>
    <div class="hero-ornament" aria-hidden="true">
        <span class="hero-ornament-badge"><i class="fas fa-seedling"></i></span>
        <span class="hero-ornament-badge"><i class="fas fa-leaf"></i></span>
        <span class="hero-ornament-badge"><i class="fas fa-chart-column"></i></span>
    </div>
</div>

<div class="mb-3">
    <h3 class="mb-1">Dashboard SPK Pupuk Kedelai</h3>
    <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}. Kelola data pupuk, lakukan penilaian, dan dapatkan rekomendasi berbasis SAW secara terstruktur.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="stat-tag tag-green"><i class="fas fa-seedling"></i> Statistik</span>
                        <h6 class="text-uppercase text-muted mb-1">Total Data Pupuk</h6>
                        <p class="stat-value">{{ $totalPupuk }}</p>
                        <p class="stat-caption">Alternatif pupuk milik pengguna yang siap dibandingkan.</p>
                    </div>
                    <span class="stat-icon icon-leaf"><i class="fas fa-bag-shopping"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('pupuk.index') }}" class="btn btn-sm btn-outline-success">
                    Kelola Data Pupuk <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="stat-tag tag-soil"><i class="fas fa-layer-group"></i> Basis Kriteria</span>
                        <h6 class="text-uppercase text-muted mb-1">Total Kriteria</h6>
                        <p class="stat-value">{{ $totalKriteria }}</p>
                        <p class="stat-caption">Kriteria utama mencakup unsur hara, harga, dosis, dan parameter lain.</p>
                    </div>
                    <span class="stat-icon icon-criteria"><i class="fas fa-list-check"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">
                    Input Nilai Pupuk <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="stat-tag tag-lime"><i class="fas fa-chart-line"></i> Keputusan</span>
                        <h6 class="text-uppercase text-muted mb-1">Hasil Rekomendasi</h6>
                        <p class="stat-value" style="font-size:1.3rem;">{{ $statusRekomendasi }}</p>
                        <p class="stat-caption">Proses ranking dapat dijalankan untuk menentukan pupuk terbaik.</p>
                    </div>
                    <span class="stat-icon icon-ranking"><i class="fas fa-trophy"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('ranking.index') }}" class="btn btn-sm btn-success">
                    Lihat Hasil Ranking <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card guide-card mb-2">
    <div class="guide-header">
        <h5 class="mb-1"><i class="fas fa-compass me-2 text-success"></i>Panduan Sistem Pemilihan Pupuk Kedelai</h5>
        <p class="text-muted mb-0">Ikuti alur berikut agar proses perbandingan pupuk berjalan konsisten dan menghasilkan rekomendasi yang tepat.</p>
    </div>

    <div class="guide-item">
        <span class="guide-step">1</span>
        <div>
            <p class="guide-title">Input Data Pupuk</p>
            <p class="guide-desc">Tambahkan alternatif pupuk yang akan dibandingkan pada menu Data Pupuk.</p>
        </div>
    </div>

    <div class="guide-item">
        <span class="guide-step">2</span>
        <div>
            <p class="guide-title">Input Kandungan dan Kriteria</p>
            <p class="guide-desc">Isi nilai kandungan unsur hara, harga, dosis, dan kriteria pendukung lain secara lengkap.</p>
        </div>
    </div>

    <div class="guide-item">
        <span class="guide-step">3</span>
        <div>
            <p class="guide-title">Proses Perhitungan SAW</p>
            <p class="guide-desc">Sistem menormalisasi data dan menghitung nilai preferensi berdasarkan bobot kriteria.</p>
        </div>
    </div>

    <div class="guide-item">
        <span class="guide-step">4</span>
        <div>
            <p class="guide-title">Lihat Hasil Ranking</p>
            <p class="guide-desc">Tinjau urutan pupuk terbaik pada halaman Hasil Ranking sesuai fase tanaman.</p>
        </div>
    </div>

    <div class="guide-item">
        <span class="guide-step">5</span>
        <div>
            <p class="guide-title">Tentukan Rekomendasi Pupuk</p>
            <p class="guide-desc">Gunakan peringkat teratas sebagai dasar rekomendasi pupuk untuk kebutuhan budidaya kedelai.</p>
        </div>
    </div>

    <div class="tips-wrap">
        <h6 class="mb-0"><i class="fas fa-lightbulb text-warning me-2"></i>Catatan Praktis</h6>
        <ul>
            <li>Pastikan nilai kandungan N, P, K, mikro nutrien, harga, dan dosis berasal dari data label produk yang valid.</li>
            <li>Untuk kriteria biaya seperti harga atau dosis, nilai lebih kecil akan memberikan kontribusi lebih baik pada SAW.</li>
            <li>Lakukan pembaruan data pupuk secara berkala agar rekomendasi tetap relevan dengan kondisi lapangan.</li>
        </ul>
    </div>
</div>
@endsection
