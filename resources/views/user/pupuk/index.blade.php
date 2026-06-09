@extends('layouts.app')

@section('title', 'Data Pupuk Saya')

@section('styles')
<style>
    .page-hero {
        border-radius: 22px;
        padding: 1.35rem 1.45rem;
        border: 1px solid #dce9db;
        background: linear-gradient(135deg, #f7fbf5 0%, #ffffff 100%);
        box-shadow: 0 10px 28px rgba(31, 63, 46, 0.08);
    }

    .page-hero h2 {
        margin-bottom: 0.35rem;
        font-weight: 800;
        color: #1c382a;
    }

    .page-hero p {
        margin-bottom: 0;
        color: #5f6f5f;
    }

    .table-agri {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e1e9df;
    }

    .table-agri thead th {
        background: linear-gradient(135deg, #214f3a 0%, #2d6a4f 100%);
        color: #fff;
        font-weight: 700;
        border: none;
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
    }

    .table-agri tbody td {
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
        vertical-align: middle;
    }

    .pupuk-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.65rem;
        border-radius: 999px;
        background: #eef8f0;
        color: #24553f;
        border: 1px solid #cce6d5;
        font-size: 0.85rem;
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
<div class="page-hero d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2><i class="fas fa-boxes-stacked me-2 text-success"></i>Data Pupuk Saya</h2>
        <p>Kelola alternatif pupuk yang akan digunakan dalam proses evaluasi SAW untuk tanaman kedelai.</p>
    </div>
    <a href="{{ route('pupuk.create') }}" class="btn btn-success px-4 rounded-pill">
        <i class="fas fa-plus me-2"></i>Tambah Pupuk
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-agri align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="24%">Nama Pupuk</th>
                        <th width="18%">Merek</th>
                        <th>Deskripsi</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pupuks as $index => $pupuk)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="pupuk-badge"><i class="fas fa-seedling"></i>{{ $pupuk->nama_pupuk }}</span></td>
                            <td>{{ $pupuk->merek ?? '-' }}</td>
                            <td>{{ Str::limit($pupuk->deskripsi, 80) ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('pupuk.edit', $pupuk) }}" class="btn btn-sm btn-outline-warning rounded-circle me-1" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('pupuk.destroy', $pupuk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pupuk ini?')">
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
                                    <h5 class="mb-2">Belum ada data pupuk</h5>
                                    <p class="text-muted mb-3">Tambahkan alternatif pupuk agar sistem dapat melakukan perbandingan dan rekomendasi.</p>
                                    <a href="{{ route('pupuk.create') }}" class="btn btn-success rounded-pill px-4">
                                        <i class="fas fa-plus me-2"></i>Tambah Pupuk Pertama
                                    </a>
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
