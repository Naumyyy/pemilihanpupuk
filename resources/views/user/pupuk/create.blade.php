@extends('layouts.app')

@section('title', 'Tambah Pupuk')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-plus"></i> Tambah Pupuk Baru</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('pupuk.index') }}">Data Pupuk</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="{{ route('pupuk.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nama_pupuk" class="form-label">Nama Pupuk <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_pupuk') is-invalid @enderror" 
                       id="nama_pupuk" name="nama_pupuk" value="{{ old('nama_pupuk') }}" 
                       placeholder="Contoh: Pupuk NPK Phonska" required>
                @error('nama_pupuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="merek" class="form-label">Merek</label>
                <input type="text" class="form-control @error('merek') is-invalid @enderror" 
                       id="merek" name="merek" value="{{ old('merek') }}" 
                       placeholder="Contoh: Pertani">
                @error('merek')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="4" 
                          placeholder="Deskripsi pupuk...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('pupuk.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
