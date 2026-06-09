@extends('layouts.app')

@section('title', 'Hasil Perhitungan SAW - SPK Pupuk Kedelai')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-check-circle"></i> Hasil Perhitungan SAW</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border border-2 border-success">
                        <h6 class="text-success mb-3">
                            <i class="fas fa-leaf"></i> {{ $result['nama_pupuk'] }}
                        </h6>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Jumlah Input -->
                        <div class="col-md-6">
                            <div class="card h-100 bg-light">
                                <div class="card-body">
                                    <small class="text-muted d-block mb-2"><i class="fas fa-weight"></i> Jumlah Input</small>
                                    <h4 class="text-primary">
                                        {{ number_format($result['jumlah_input'], 2) }} kg
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <!-- Dosis Standar -->
                        <div class="col-md-6">
                            <div class="card h-100 bg-light">
                                <div class="card-body">
                                    <small class="text-muted d-block mb-2"><i class="fas fa-chart-line"></i> Dosis Standar</small>
                                    <h4 class="text-info">
                                        {{ number_format($result['dosis_standar'], 2) }} kg/ha
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <!-- Nilai Dosis (SAW) -->
                        <div class="col-md-6">
                            <div class="card h-100 bg-light">
                                <div class="card-body">
                                    <small class="text-muted d-block mb-2"><i class="fas fa-calculator"></i> Nilai Dosis (SAW)</small>
                                    <h4 class="text-warning">
                                        {{ number_format($result['nilai_dosis'], 4) }}
                                    </h4>
                                    <small class="text-muted">
                                        Rumus: {{ number_format($result['dosis_standar'], 2) }} / {{ number_format($result['jumlah_input'], 2) }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Status Rekomendasi -->
                        <div class="col-md-6">
                            <div class="card h-100 bg-light">
                                <div class="card-body">
                                    <small class="text-muted d-block mb-2"><i class="fas fa-thumbs-up"></i> Status</small>
                                    <h4>
                                        @if ($result['status'] === 'Kurang')
                                            <span class="badge bg-warning text-dark fs-5">{{ $result['status'] }}</span>
                                        @elseif ($result['status'] === 'Cukup')
                                            <span class="badge bg-success fs-5">{{ $result['status'] }}</span>
                                        @else
                                            <span class="badge bg-danger fs-5">{{ $result['status'] }}</span>
                                        @endif
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Penjelasan Status -->
                    <div class="alert @if ($result['status'] === 'Kurang')
                                        alert-warning
                                    @elseif ($result['status'] === 'Cukup')
                                        alert-success
                                    @else
                                        alert-danger
                                    @endif">
                        <strong>Rekomendasi:</strong>
                        @if ($result['status'] === 'Kurang')
                            <p class="mb-0 mt-2">
                                Jumlah pupuk yang digunakan <strong>kurang dari 80%</strong> dari dosis standar. 
                                Pertimbangkan untuk menambah jumlah pupuk agar mencapai dosis yang optimal.
                            </p>
                        @elseif ($result['status'] === 'Cukup')
                            <p class="mb-0 mt-2">
                                Jumlah pupuk yang digunakan <strong>sesuai</strong> dengan dosis standar (80%-100%). 
                                Dosis ini sudah optimal untuk penggunaan.
                            </p>
                        @else
                            <p class="mb-0 mt-2">
                                Jumlah pupuk yang digunakan <strong>melebihi 100%</strong> dari dosis standar. 
                                Terlalu banyak pupuk dapat mempengaruhi hasil panen. Pertimbangkan untuk mengurangi jumlahnya.
                            </p>
                        @endif
                    </div>

                    <!-- Tabel Perincian -->
                    <div class="table-responsive mt-4">
                        <table class="table table-hover">
                            <tbody>
                                <tr>
                                    <td class="fw-bold">Nama Pupuk</td>
                                    <td class="text-end">{{ $result['nama_pupuk'] }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jumlah Input User</td>
                                    <td class="text-end">{{ number_format($result['jumlah_input'], 2) }} kg</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Dosis Standar</td>
                                    <td class="text-end">{{ number_format($result['dosis_standar'], 2) }} kg/ha</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nilai Dosis (Kriteria Cost)</td>
                                    <td class="text-end">{{ number_format($result['nilai_dosis'], 4) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status</td>
                                    <td class="text-end">
                                        @if ($result['status'] === 'Kurang')
                                            <span class="badge bg-warning text-dark">{{ $result['status'] }}</span>
                                        @elseif ($result['status'] === 'Cukup')
                                            <span class="badge bg-success">{{ $result['status'] }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $result['status'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('saw.form') }}" class="btn btn-primary">
                            <i class="fas fa-redo"></i> Hitung Lagi
                        </a>
                        <a href="{{ route('pupuk.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pupuk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="card card-custom mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-book"></i> Cara Kerja SAW</h6>
                </div>
                <div class="card-body">
                    <small>
                        <strong>Metode SAW (Simple Additive Weighting)</strong> digunakan untuk menentukan keputusan terbaik 
                        dengan membandingkan jumlah pupuk yang digunakan dengan dosis standar. Dalam konteks ini:
                        <ul class="mt-2">
                            <li><strong>Nilai Dosis</strong> dihitung sebagai kriteria cost dengan rumus: Dosis Standar / Jumlah Input</li>
                            <li><strong>Semakin tinggi nilai dosis</strong>, semakin efisien penggunaan pupuknya</li>
                            <li><strong>Status Rekomendasi</strong> membantu petani menentukan apakah jumlah pupuk sudah optimal</li>
                        </ul>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
