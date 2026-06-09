@extends('layouts.app')

@section('title', 'Tambah Fase')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-plus"></i> Tambah Fase Baru</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('fase.index') }}">Kelola Fase</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="{{ route('fase.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nama_fase" class="form-label">Nama Fase <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_fase') is-invalid @enderror" 
                       id="nama_fase" name="nama_fase" value="{{ old('nama_fase') }}" 
                       placeholder="Contoh: Vegetatif" required>
                @error('nama_fase')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="4" 
                          placeholder="Deskripsi fase...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('fase.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
