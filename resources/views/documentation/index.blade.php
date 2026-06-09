@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4"><i class="fas fa-book"></i> Dokumentasi Sistem</h1>
            <p class="lead text-muted">Dokumentasi lengkap SPK Pemilihan Pupuk Kedelai untuk laporan skripsi</p>
        </div>
    </div>

    <div class="row mt-5">
        <!-- Card Database Design -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-database fa-2x text-success"></i>
                        <h5 class="card-title ms-3 mb-0">Desain Database</h5>
                    </div>
                    <p class="card-text text-muted">Dokumentasi lengkap struktur database, tabel-tabel, relasi, normalisasi hingga 3NF, dan query contoh.</p>
                    <a href="{{ route('documentation.database') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-arrow-right"></i> Lihat Dokumentasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Card ERD -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-diagram-project fa-2x text-primary"></i>
                        <h5 class="card-title ms-3 mb-0">Entity Relationship Diagram</h5>
                    </div>
                    <p class="card-text text-muted">Diagram hubungan antar entitas dalam database sistem, menampilkan relasi 1:M dan M:M secara visual.</p>
                    <a href="{{ route('documentation.erd') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-right"></i> Lihat Diagram
                    </a>
                </div>
            </div>
        </div>

        <!-- Card SAW Method -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-calculator fa-2x text-warning"></i>
                        <h5 class="card-title ms-3 mb-0">Metode SAW</h5>
                    </div>
                    <p class="card-text text-muted">Dokumentasi metode Simple Additive Weighting (SAW) dengan teori, implementasi, contoh kasus, dan uji sensitivitas.</p>
                    <a href="{{ route('documentation.saw') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-arrow-right"></i> Lihat Metode
                    </a>
                </div>
            </div>
        </div>

        <!-- Card System Architecture -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-cogs fa-2x text-info"></i>
                        <h5 class="card-title ms-3 mb-0">Arsitektur Sistem</h5>
                    </div>
                    <p class="card-text text-muted">Informasi teknologi yang digunakan, stack, framework, dan arsitektur aplikasi SPK Pupuk Kedelai.</p>
                    <a href="#" class="btn btn-info btn-sm" disabled>
                        <i class="fas fa-lock"></i> Segera Hadir
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Box -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> <strong>Info:</strong> 
                Dokumentasi ini dirancang khusus untuk laporan skripsi. Setiap bagian berisi penjelasan detail, contoh, dan referensi yang dapat langsung digunakan dalam penulisan laporan akademis.
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: 1px solid rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    .card-body {
        padding: 1.5rem;
    }
    h1 {
        color: #1b4332;
        font-weight: 800;
    }
</style>
@endsection
