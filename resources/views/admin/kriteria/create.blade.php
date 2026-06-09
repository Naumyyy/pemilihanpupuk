@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-plus"></i> Tambah Kriteria Baru</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('kriteria.index') }}">Kelola Kriteria</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="fase_id" class="form-label">Fase <span class="text-danger">*</span></label>
                <select class="form-select @error('fase_id') is-invalid @enderror" 
                        id="fase_id" name="fase_id" required>
                    <option value="">Pilih Fase</option>
                    @foreach($fases as $fase)
                        <option value="{{ $fase->id }}" {{ old('fase_id') == $fase->id ? 'selected' : '' }}>
                            {{ $fase->nama_fase }}
                        </option>
                    @endforeach
                </select>
                @error('fase_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_kriteria" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_kriteria') is-invalid @enderror" 
                       id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria') }}" 
                       placeholder="Contoh: N (Nitrogen)" required>
                @error('nama_kriteria')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tipe" class="form-label">Tipe Kriteria <span class="text-danger">*</span></label>
                <select class="form-select @error('tipe') is-invalid @enderror" id="tipe" name="tipe" required>
                    <option value="">Pilih Tipe</option>
                    <option value="benefit" {{ old('tipe') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                    <option value="cost" {{ old('tipe') == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                </select>
                @error('tipe')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">
                    Kriteria yang sama boleh dipakai di fase lain, bobotnya saja yang dibedakan.
                </small>
            </div>

            <div class="mb-3">
                <label for="bobot" class="form-label">Bobot (0.0001 - 1.0000) <span class="text-danger">*</span></label>
                <input type="number" step="0.0001" min="0" max="1" 
                       class="form-control @error('bobot') is-invalid @enderror" 
                       id="bobot" name="bobot" value="{{ old('bobot') }}" 
                       placeholder="Contoh: 0.1429" required>
                @error('bobot')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">
                    Total bobot per fase sebaiknya = 1.00
                </small>
            </div>

            <div class="alert alert-info">
                <strong>Contoh kriteria NPK + unsur tambahan yang umum dipakai:</strong>
                <div class="mt-2 d-flex flex-wrap gap-2">
                    <span class="badge bg-secondary">N (Nitrogen)</span>
                    <span class="badge bg-secondary">P (Fosfor)</span>
                    <span class="badge bg-secondary">K (Kalium)</span>
                    <span class="badge bg-secondary">Calsium</span>
                    <span class="badge bg-secondary">Magnesium</span>
                    <span class="badge bg-secondary">Sulfur</span>
                    <span class="badge bg-secondary">Zeng</span>
                    <span class="badge bg-secondary">Molibdenum</span>
                    <span class="badge bg-secondary">Boron</span>
                    <span class="badge bg-secondary">Besi</span>
                    <span class="badge bg-secondary">Harga</span>
                    <span class="badge bg-secondary">Dosis</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
