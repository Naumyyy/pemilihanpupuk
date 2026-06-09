@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    .admin-hero {
        border-radius: 22px;
        border: 1px solid #dce9db;
        padding: 1.5rem;
        background: linear-gradient(120deg, #214f3a 0%, #367a57 58%, #9f8b65 100%);
        color: #f4fff4;
        box-shadow: 0 16px 36px rgba(27, 59, 44, 0.2);
    }

    .admin-hero h2 {
        margin-bottom: 0.4rem;
        font-weight: 800;
    }

    .admin-hero p {
        margin: 0;
        color: rgba(244, 255, 244, 0.9);
    }

    .admin-stat {
        border-radius: 18px;
        border: 1px solid #dbe7d8;
        box-shadow: 0 10px 26px rgba(35, 67, 50, 0.1);
        height: 100%;
    }

    .admin-stat .card-body {
        padding: 1.2rem;
    }

    .admin-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.28rem 0.64rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
    }

    .chip-green { background: #e9f8ee; color: #21563f; border: 1px solid #cae8d6; }
    .chip-soil { background: #f8eee5; color: #6b4f3c; border: 1px solid #ead9c9; }
    .chip-olive { background: #f1f8e3; color: #46612e; border: 1px solid #dae8b8; }

    .admin-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1f3f2e;
        margin-bottom: 0.2rem;
        line-height: 1.1;
    }

    .admin-note {
        color: #60705f;
        margin-bottom: 0;
        font-size: 0.92rem;
    }

    .admin-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .icon-fase { background: linear-gradient(145deg, #2d6a4f, #52b788); }
    .icon-kriteria { background: linear-gradient(145deg, #8f6b4d, #b8926f); }
    .icon-pupuk { background: linear-gradient(145deg, #4f772d, #90a955); }

    .admin-info {
        border-radius: 20px;
        border: 1px solid #dfe9df;
        box-shadow: 0 12px 30px rgba(40, 62, 49, 0.1);
    }

    .admin-info .card-header {
        border-bottom: 1px solid #e7eee7;
        background: linear-gradient(180deg, #f6faf4 0%, #fdfdfb 100%);
        border-radius: 20px 20px 0 0;
        padding: 1rem 1.2rem;
    }

    .admin-info .card-body {
        padding: 1.2rem;
    }
</style>
@endsection

@section('content')
<div class="admin-hero mb-4">
    <h2><i class="fas fa-seedling me-2"></i>Dashboard Admin SPK Pupuk Kedelai</h2>
    <p>Kelola fase, kriteria, dan data pendukung keputusan agar proses rekomendasi pupuk kedelai berjalan optimal dan konsisten.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card admin-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="admin-chip chip-green"><i class="fas fa-seedling"></i> Struktur</span>
                        <h6 class="text-uppercase text-muted mb-1">Total Fase</h6>
                        <div class="admin-value">{{ $totalFase }}</div>
                        <p class="admin-note">Tahapan pertumbuhan kedelai yang digunakan dalam analisis.</p>
                    </div>
                    <span class="admin-icon icon-fase"><i class="fas fa-layer-group"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('fase.index') }}" class="btn btn-sm btn-outline-success">Kelola Fase</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card admin-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="admin-chip chip-soil"><i class="fas fa-list-check"></i> Bobot</span>
                        <h6 class="text-uppercase text-muted mb-1">Total Kriteria</h6>
                        <div class="admin-value">{{ $totalKriteria }}</div>
                        <p class="admin-note">Komponen penilaian SAW seperti N, P, K, harga, dan variabel lain.</p>
                    </div>
                    <span class="admin-icon icon-kriteria"><i class="fas fa-clipboard-list"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('kriteria.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Kriteria</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card admin-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="admin-chip chip-olive"><i class="fas fa-chart-line"></i> Data</span>
                        <h6 class="text-uppercase text-muted mb-1">Total Pupuk</h6>
                        <div class="admin-value">{{ $totalPupuk }}</div>
                        <p class="admin-note">Akumulasi data pupuk dari seluruh pengguna pada sistem.</p>
                    </div>
                    <span class="admin-icon icon-pupuk"><i class="fas fa-box"></i></span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <span class="text-muted small">Data lintas pengguna</span>
            </div>
        </div>
    </div>
</div>

<div class="card admin-info">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-circle-info me-2 text-success"></i>Informasi Sistem</h5>
    </div>
    <div class="card-body">
        <h6>Tinjauan Metode SAW</h6>
        <p class="text-muted">Metode SAW (Simple Additive Weighting) menghitung nilai preferensi setiap alternatif dengan normalisasi data, lalu melakukan penjumlahan terbobot berdasarkan tingkat kepentingan kriteria.</p>

        <h6 class="mt-3">Fase Pemupukan Kedelai</h6>
        <ul class="text-muted">
            <li><strong>Vegetatif:</strong> fase pertumbuhan awal daun dan batang.</li>
            <li><strong>Vegetatif Lanjutan:</strong> fase penguatan tajuk dan persiapan pembungaan.</li>
            <li><strong>Generatif:</strong> fase pembungaan, pembentukan polong, dan pengisian biji.</li>
        </ul>

        <div class="alert alert-warning mt-3 mb-0">
            <i class="fas fa-triangle-exclamation me-2"></i>
            Pastikan bobot kriteria selalu terverifikasi agar hasil rekomendasi pupuk tetap akurat dan dapat dipertanggungjawabkan.
        </div>
    </div>
</div>
@endsection
