<!-- 
    File: examples/SAW_INTEGRATION_EXAMPLES.blade.php
    Contoh-contoh cara mengintegrasikan SAW feature ke dalam app
-->

<!-- ========================================
     CONTOH 1: Link di Navigation Bar
     ======================================== -->

{{-- Tambahkan di layouts atau header component --}}
<nav class="navbar">
    <div class="nav-item">
        <a href="{{ route('saw.form') }}" class="nav-link">
            <i class="fas fa-calculator"></i> Hitung SAW
        </a>
    </div>
</nav>


<!-- ========================================
     CONTOH 2: Link di Sidebar Menu
     ======================================== -->

{{-- Tambahkan di sidebar layout --}}
<div class="sidebar">
    <ul class="nav-list">
        <!-- ... other items ... -->
        
        <li class="nav-item">
            <a href="{{ route('saw.form') }}" class="nav-link {{ request()->routeIs('saw.*') ? 'active' : '' }}">
                <i class="fas fa-calculator"></i>
                <span>Hitung SAW</span>
            </a>
        </li>
    </ul>
</div>


<!-- ========================================
     CONTOH 3: Button Card di Dashboard
     ======================================== -->

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <!-- Card untuk SAW Feature -->
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-body text-center">
                    <i class="fas fa-calculator fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Hitung Keputusan SAW</h5>
                    <p class="card-text text-muted">
                        Tentukan keputusan terbaik dalam penggunaan pupuk
                    </p>
                    <a href="{{ route('saw.form') }}" class="btn btn-primary btn-sm">
                        Mulai Perhitungan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


<!-- ========================================
     CONTOH 4: Quick Action Button
     ======================================== -->

{{-- Di halaman pupuk index --}}
<div class="page-header">
    <h1>Data Pupuk</h1>
    <div class="btn-group">
        <a href="{{ route('pupuk.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pupuk
        </a>
        <a href="{{ route('saw.form') }}" class="btn btn-success">
            <i class="fas fa-calculator"></i> Hitung SAW
        </a>
    </div>
</div>


<!-- ========================================
     CONTOH 5: Modal Trigger
     ======================================== -->

{{-- Tombol di halaman pupuk untuk quick access --}}
<button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#sawModal">
    <i class="fas fa-calculator"></i> Hitung Dosis
</button>

<div class="modal fade" id="sawModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hitung Dosis SAW</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('saw.calculate') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="pupuk_id" class="form-label">Pupuk</label>
                        <select class="form-select" id="pupuk_id" name="pupuk_id" required>
                            <option value="">-- Pilih --</option>
                            @foreach($pupuks as $pupuk)
                                <option value="{{ $pupuk->id }}">{{ $pupuk->nama_pupuk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_input" class="form-label">Jumlah (kg)</label>
                        <input type="number" class="form-control" id="jumlah_input" 
                               name="jumlah_input" step="0.01" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Hitung</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- ========================================
     CONTOH 6: Breadcrumb Navigation
     ======================================== -->

{{-- Tambahkan breadcrumb di saw views --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pupuk.index') }}">Pupuk</a></li>
        <li class="breadcrumb-item active">Hitung SAW</li>
    </ol>
</nav>


<!-- ========================================
     CONTOH 7: Dropdown Menu
     ======================================== -->

<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
        <i class="fas fa-calculator"></i> Analisis
    </button>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="{{ route('saw.form') }}">
            Hitung SAW
        </a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="{{ route('ranking.index') }}">
            Lihat Ranking
        </a></li>
    </ul>
</div>


<!-- ========================================
     CONTOH 8: Table Action Button
     ======================================== -->

{{-- Di halaman pupuk list table --}}
<table class="table">
    <thead>
        <tr>
            <th>Nama Pupuk</th>
            <th>Dosis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pupuks as $pupuk)
            <tr>
                <td>{{ $pupuk->nama_pupuk }}</td>
                <td>{{ $pupuk->dosis }} kg/ha</td>
                <td>
                    <a href="{{ route('pupuk.edit', $pupuk) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>
                    <a href="{{ route('saw.form') }}?pupuk_id={{ $pupuk->id }}" 
                       class="btn btn-sm btn-success">
                        <i class="fas fa-calculator"></i> Hitung
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


<!-- ========================================
     CONTOH 9: JavaScript untuk Pre-fill
     ======================================== -->

<script>
    // Jika ada query parameter pupuk_id, pre-fill form
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const pupukId = params.get('pupuk_id');
        
        if (pupukId) {
            document.getElementById('pupuk_id').value = pupukId;
        }
    });
</script>


<!-- ========================================
     CONTOH 10: Success Message After Calculate
     ======================================== -->

{{-- Di result view, tambahkan alert success --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


<!-- ========================================
     CONTOH 11: Inline Form (Modal Inside Content)
     ======================================== -->

{{-- Alternative: form inline di dalam page --}}
<div class="row mt-5">
    <div class="col-md-6">
        <h5>Hitung SAW Cepat</h5>
        <form action="{{ route('saw.calculate') }}" method="POST" class="d-flex gap-2">
            @csrf
            <select name="pupuk_id" class="form-select" required>
                <option value="">Pilih Pupuk</option>
                @foreach($pupuks as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_pupuk }}</option>
                @endforeach
            </select>
            <input type="number" name="jumlah_input" class="form-control" 
                   placeholder="Jumlah (kg)" step="0.01" required>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-calculator"></i>
            </button>
        </form>
    </div>
</div>


<!-- ========================================
     CONTOH 12: History/Recent Calculations
     ======================================== -->

{{-- Jika ingin menampilkan recent calculations di dashboard --}}
<div class="card mt-4">
    <div class="card-header">
        <h6 class="mb-0">Perhitungan Terakhir</h6>
    </div>
    <div class="list-group">
        @forelse($recentCalculations as $calc)
            <a href="#" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <strong>{{ $calc->pupuk->nama_pupuk }}</strong>
                    <small>{{ $calc->created_at->diffForHumans() }}</small>
                </div>
                <small class="text-muted">
                    Status: <span class="badge bg-primary">{{ $calc->status }}</span>
                </small>
            </a>
        @empty
            <div class="list-group-item">
                <small class="text-muted">Belum ada perhitungan</small>
            </div>
        @endforelse
    </div>
</div>


<!-- ========================================
     CSS HELPER CLASSES
     ======================================== -->

<style>
    /* Tambahkan ke app.css untuk styling SAW */
    
    .saw-badge-kurang {
        background-color: #ffc107;
        color: #000;
    }
    
    .saw-badge-cukup {
        background-color: #28a745;
        color: #fff;
    }
    
    .saw-badge-berlebih {
        background-color: #dc3545;
        color: #fff;
    }
    
    .saw-icon {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    .saw-card-highlight {
        border-left: 4px solid #1abc9c;
        padding-left: 1rem;
    }
</style>


<!-- ========================================
     CONTOH 13: API Usage (JavaScript/Fetch)
     ======================================== -->

<script>
    // Contoh penggunaan API endpoint SAW
    
    // 1. Get list pupuk
    async function getPupukList() {
        const response = await fetch('/api/saw/pupuks', {
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('api_token'),
                'Content-Type': 'application/json'
            }
        });
        return await response.json();
    }
    
    // 2. Calculate SAW via API
    async function calculateSAW(pupukId, jumlahInput) {
        const response = await fetch('/api/saw/calculate', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('api_token'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                pupuk_id: pupukId,
                jumlah_input: jumlahInput
            })
        });
        return await response.json();
    }
    
    // Usage:
    // getPupukList().then(data => console.log(data));
    // calculateSAW(1, 50).then(result => console.log(result));
</script>


<!-- ========================================
     CONTOH 14: Email Notification (Optional)
     ======================================== -->

{{-- Notifikasi email hasil perhitungan (opsional) --}}
{{-- resources/views/emails/saw-calculation.blade.php --}}

<h2>Hasil Perhitungan SAW</h2>
<p>Berikut adalah hasil perhitungan SAW untuk pupuk Anda:</p>

<table style="width: 100%; border-collapse: collapse;">
    <tr style="background: #f5f5f5;">
        <td style="padding: 8px; border: 1px solid #ddd;"><strong>Nama Pupuk</strong></td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $result['nama_pupuk'] }}</td>
    </tr>
    <tr>
        <td style="padding: 8px; border: 1px solid #ddd;"><strong>Jumlah Input</strong></td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $result['jumlah_input'] }} kg</td>
    </tr>
    <tr style="background: #f5f5f5;">
        <td style="padding: 8px; border: 1px solid #ddd;"><strong>Dosis Standar</strong></td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $result['dosis_standar'] }} kg/ha</td>
    </tr>
    <tr>
        <td style="padding: 8px; border: 1px solid #ddd;"><strong>Nilai Dosis</strong></td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $result['nilai_dosis'] }}</td>
    </tr>
    <tr style="background: #f5f5f5;">
        <td style="padding: 8px; border: 1px solid #ddd;"><strong>Status</strong></td>
        <td style="padding: 8px; border: 1px solid #ddd;">{{ $result['status'] }}</td>
    </tr>
</table>


<!-- ========================================
     CATATAN PENGGUNAAN
     ======================================== -->

{{--
    TIPS INTEGRASI:
    
    1. Pilih salah satu contoh di atas sesuai kebutuhan
    2. Sesuaikan dengan design system yang sudah ada
    3. Test setiap integrasi
    4. Tambahkan permission check jika perlu
    5. Customize warna/icon sesuai preference
    
    CONTOH YANG PALING UMUM:
    - Contoh 2: Sidebar menu (recommended)
    - Contoh 3: Dashboard cards
    - Contoh 8: Table action buttons
    
    UNTUK MOBILE APP:
    - Gunakan Contoh 13 (API)
--}}
