@extends('layouts.app')

@section('title', 'Hitung SAW - SPK Pupuk Kedelai')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-calculator"></i> Hitung Keputusan SAW</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Silakan masukkan data pupuk dan jumlah yang digunakan untuk menghitung nilai SAW
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('saw.calculate') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="pupuk_id" class="form-label fw-bold">
                                <i class="fas fa-leaf"></i> Pilih Pupuk
                            </label>
                            <select class="form-select @error('pupuk_id') is-invalid @enderror" 
                                    id="pupuk_id" 
                                    name="pupuk_id" 
                                    required>
                                <option value="">-- Pilih Pupuk --</option>
                                @foreach ($pupuks as $pupuk)
                                    <option value="{{ $pupuk->id }}" 
                                            @selected(old('pupuk_id') == $pupuk->id)>
                                        {{ $pupuk->nama_pupuk }} 
                                        @if ($pupuk->dosis)
                                            (Dosis: {{ $pupuk->dosis }} kg/ha)
                                        @else
                                            <span class="text-danger">(Dosis belum diatur)</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('pupuk_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jumlah_input" class="form-label fw-bold">
                                <i class="fas fa-weight"></i> Jumlah Pupuk (kg)
                            </label>
                            <input type="number" 
                                   class="form-control @error('jumlah_input') is-invalid @enderror" 
                                   id="jumlah_input" 
                                   name="jumlah_input" 
                                   placeholder="Contoh: 50"
                                   step="0.01"
                                   min="0"
                                   value="{{ old('jumlah_input') }}"
                                   required>
                            <small class="text-muted d-block mt-2">
                                Masukkan jumlah pupuk yang digunakan dalam kilogram (kg)
                            </small>
                            @error('jumlah_input')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('pupuk.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calculator"></i> Hitung SAW
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="alert alert-info">
                        <h6 class="alert-heading"><i class="fas fa-info-circle"></i> Informasi:</h6>
                        <small>
                            <strong>Nilai Dosis:</strong> Dihitung dengan rumus = Dosis Standar / Jumlah Input<br>
                            <strong>Status Rekomendasi:</strong><br>
                            • <span class="badge bg-warning text-dark">Kurang</span> - Jumlah &lt; 80% dosis standar<br>
                            • <span class="badge bg-info">Cukup</span> - Jumlah 80% - 100% dosis standar<br>
                            • <span class="badge bg-danger">Berlebih</span> - Jumlah &gt; 100% dosis standar
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
