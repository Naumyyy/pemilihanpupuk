@extends('layouts.app')

@section('title', 'Kelola Fase')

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

    .table-forest thead th {
        background: linear-gradient(135deg, #214f3a 0%, #2d6a4f 100%);
        color: #fff;
        border: none;
    }

    .phase-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.36rem 0.7rem;
        border-radius: 999px;
        background: #eef8f0;
        color: #24553f;
        border: 1px solid #cce6d5;
        font-weight: 700;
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
        <h2><i class="fas fa-seedling me-2 text-success"></i>Kelola Fase</h2>
        <p>Atur fase pemupukan kedelai sebagai struktur utama dalam analisis keputusan SAW.</p>
    </div>
    <a href="{{ route('fase.create') }}" class="btn btn-success px-4 rounded-pill">
        <i class="fas fa-plus me-2"></i>Tambah Fase
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-forest">
                <thead>
                    <tr>
                        <th width="6%">No</th>
                        <th width="22%">Nama Fase</th>
                        <th>Deskripsi</th>
                        <th width="15%">Jumlah Kriteria</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fases as $index => $fase)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="phase-pill"><i class="fas fa-layer-group"></i>{{ $fase->nama_fase }}</span></td>
                            <td>{{ $fase->deskripsi ?? '-' }}</td>
                            <td><span class="badge bg-info text-dark rounded-pill px-3 py-2">{{ $fase->kriterias_count }} kriteria</span></td>
                            <td class="text-center">
                                <a href="{{ route('fase.edit', $fase) }}" class="btn btn-sm btn-outline-warning rounded-circle me-1" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('fase.destroy', $fase) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus fase ini?')">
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
                            <td colspan="5">
                                <div class="empty-agri text-center my-4">
                                    <i class="fas fa-inbox fa-3x text-success mb-3"></i>
                                    <h5 class="mb-2">Belum ada data fase</h5>
                                    <p class="text-muted mb-0">Tambahkan fase vegetatif, vegetatif lanjutan, dan generatif untuk membangun struktur perhitungan SAW.</p>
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
