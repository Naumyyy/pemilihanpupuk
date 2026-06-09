@extends('layouts.app')

@section('title', 'Kelola Kriteria')

@section('styles')
<style>
    .admin-page-hero {
        border-radius: 22px;
        padding: 1.35rem 1.45rem;
        border: 1px solid #dce9db;
        background: linear-gradient(135deg, #f7fbf5 0%, #ffffff 100%);
        box-shadow: 0 10px 28px rgba(31, 63, 46, 0.08);
    }

    .admin-page-hero h2 {
        margin-bottom: 0.35rem;
        font-weight: 800;
        color: #1c382a;
    }

    .admin-page-hero p {
        margin-bottom: 0;
        color: #5f6f5f;
    }

    .filter-card {
        border-radius: 20px;
        border: 1px solid #dde9dd;
        box-shadow: 0 10px 24px rgba(33, 64, 47, 0.08);
    }

    .table-forest thead th {
        background: linear-gradient(135deg, #214f3a 0%, #2d6a4f 100%);
        color: #fff;
        border: none;
        vertical-align: middle;
    }

    .fase-pill,
    .type-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .fase-pill {
        background: #eef8f0;
        color: #24553f;
        border-color: #cce6d5;
    }

    .type-benefit {
        background: #edf9ed;
        color: #21613e;
        border-color: #c9e5d1;
    }

    .type-cost {
        background: #f9efe6;
        color: #7d5639;
        border-color: #ebd6c4;
    }

    .empty-agri {
        border: 1px dashed #d5e4d5;
        border-radius: 20px;
        background: linear-gradient(180deg, #fbfef8 0%, #f7fbf3 100%);
        padding: 3rem 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="admin-page-hero d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2><i class="fas fa-list-check me-2 text-success"></i>Kelola Kriteria</h2>
        <p>Atur parameter penilaian seperti unsur hara, harga, dan kriteria pendukung lain untuk metode SAW.</p>
    </div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-success px-4 rounded-pill">
        <i class="fas fa-plus me-2"></i>Tambah Kriteria
    </a>
</div>

<div class="card card-custom mb-3 filter-card">
    <div class="card-body">
        <form action="{{ route('kriteria.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Filter Fase</label>
                <select name="fase_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Fase</option>
                    @foreach($fases as $fase)
                        <option value="{{ $fase->id }}" {{ $selectedFase == $fase->id ? 'selected' : '' }}>
                            {{ $fase->nama_fase }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <small class="text-muted">Gunakan filter jika Anda ingin fokus ke satu fase tanaman tertentu.</small>
            </div>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-forest">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="18%">Fase</th>
                        <th>Nama Kriteria</th>
                        <th width="12%">Tipe</th>
                        <th width="10%">Bobot</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $index => $kriteria)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="fase-pill"><i class="fas fa-seedling"></i>{{ $kriteria->fase->nama_fase }}</span></td>
                            <td><strong>{{ $kriteria->nama_kriteria }}</strong></td>
                            <td>
                                @if($kriteria->tipe === 'benefit')
                                    <span class="type-pill type-benefit"><i class="fas fa-arrow-up"></i>Benefit</span>
                                @else
                                    <span class="type-pill type-cost"><i class="fas fa-arrow-down"></i>Cost</span>
                                @endif
                            </td>
                            <td>{{ $kriteria->bobot }}</td>
                            <td class="text-center">
                                <a href="{{ route('kriteria.edit', $kriteria) }}" class="btn btn-sm btn-outline-warning rounded-circle me-1" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $kriteria) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-agri text-center my-4">
                                    <i class="fas fa-inbox fa-3x text-success mb-3"></i>
                                    <h5 class="mb-2">Belum ada data kriteria</h5>
                                    <p class="text-muted mb-0">Tambahkan kriteria untuk setiap fase agar sistem dapat menghitung ranking dengan benar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
