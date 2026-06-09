@extends('layouts.app')

@section('title', 'Edit Nilai Pupuk')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-edit"></i> Edit Nilai Pupuk</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('nilai.index') }}">Nilai Pupuk</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="{{ route('nilai.update', ['nilai' => $nilai->id]) }}" method="POST" id="formNilaiEdit">
            @csrf
            @method('PUT')

            <input type="hidden" name="pupuk_id" value="{{ $pupuk->id }}">

            <div class="row mb-4 g-3">
                <div class="col-12 col-md-6">
                    <div class="alert alert-info mb-0 h-100 d-flex align-items-center">
                        <div>
                            <small class="d-block text-muted mb-1">Pupuk</small>
                            <strong><i class="fas fa-seedling"></i> {{ $pupuk->nama_pupuk }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="alert alert-success mb-0 h-100 d-flex align-items-center">
                        <div>
                            <small class="d-block text-muted mb-1">Input Acuan</small>
                            <strong><i class="fas fa-layer-group"></i> {{ $defaultFase ? $defaultFase->nama_fase : '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Petunjuk:</strong> Ubah nilai cukup satu kali. Sistem akan otomatis memperbarui nilai yang sama ke semua fase.
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($inputKriterias->isEmpty())
                <div class="alert alert-warning text-center py-4">
                    <i class="fas fa-exclamation-triangle"></i> Belum ada kriteria acuan untuk diedit.
                </div>
            @else
                <div class="row g-3">
                    @foreach($inputKriterias as $kriteria)
                        @php
                            $nilaiTersimpan = $existingNilai[$kriteria->id] ?? null;
                            $isHargaKriteria = str_contains(strtolower($kriteria->nama_kriteria), 'harga');
                        @endphp

                        @if($isHargaKriteria)
                            <div class="col-12">
                                <div class="card border-warning h-100">
                                    <div class="card-header bg-warning text-dark">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <i class="fas fa-tag"></i> {{ $kriteria->nama_kriteria }}
                                                <span class="badge bg-danger ms-2">Cost</span>
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-4">
                                                <label for="harga_total_{{ $kriteria->id }}" class="form-label fw-bold">
                                                    Harga Total
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number"
                                                           step="1"
                                                           min="0"
                                                           class="form-control @error('harga_total.' . $kriteria->id) is-invalid @enderror"
                                                           id="harga_total_{{ $kriteria->id }}"
                                                           name="harga_total[{{ $kriteria->id }}]"
                                                           value="{{ old('harga_total.' . $kriteria->id, $existingNilai['harga_total_' . $kriteria->id] ?? '') }}"
                                                           placeholder="Contoh: 50000"
                                                           onchange="calculateHargaPerKg({{ $kriteria->id }})">
                                                </div>
                                                @error('harga_total.' . $kriteria->id)
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <label for="berat_kemasan_{{ $kriteria->id }}" class="form-label fw-bold">
                                                    Berat Kemasan
                                                </label>
                                                <div class="input-group">
                                                    <input type="number"
                                                           step="any"
                                                           min="0"
                                                           class="form-control @error('berat_kemasan.' . $kriteria->id) is-invalid @enderror"
                                                           id="berat_kemasan_{{ $kriteria->id }}"
                                                           name="berat_kemasan[{{ $kriteria->id }}]"
                                                           value="{{ old('berat_kemasan.' . $kriteria->id, $existingNilai['berat_kemasan_' . $kriteria->id] ?? '') }}"
                                                           placeholder="Contoh: 10"
                                                           onchange="calculateHargaPerKg({{ $kriteria->id }})">
                                                    <span class="input-group-text">kg</span>
                                                </div>
                                                @error('berat_kemasan.' . $kriteria->id)
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <label for="harga_per_kg_{{ $kriteria->id }}" class="form-label fw-bold">
                                                    Harga per Kg (Otomatis)
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number"
                                                           step="any"
                                                           min="0"
                                                           class="form-control bg-light"
                                                           id="harga_per_kg_{{ $kriteria->id }}"
                                                           name="nilai[{{ $kriteria->id }}]"
                                                           readonly
                                                           value="{{ old('nilai.' . $kriteria->id, $nilaiTersimpan) }}"
                                                           placeholder="Otomatis">
                                                </div>
                                                <small class="text-muted d-block mt-2">
                                                    <i class="fas fa-info-circle"></i> Dihitung otomatis dari Harga Total ÷ Berat Kemasan
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-12 col-md-6">
                                <div class="card h-100 @if(!is_null($nilaiTersimpan)) border-success @endif">
                                    <div class="card-header">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <i class="fas fa-leaf"></i> {{ $kriteria->nama_kriteria }}
                                            </h6>
                                            <div>
                                                <span class="badge bg-{{ $kriteria->tipe === 'benefit' ? 'success' : 'danger' }} me-2">
                                                    {{ ucfirst($kriteria->tipe) }}
                                                </span>
                                                @if(!is_null($nilaiTersimpan))
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle"></i> Terisi
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <label for="nilai_{{ $kriteria->id }}" class="form-label fw-bold">
                                            Nilai Kriteria
                                        </label>
                                        <input type="number"
                                               step="any"
                                               min="0"
                                               class="form-control @error('nilai.' . $kriteria->id) is-invalid @enderror mb-2"
                                               id="nilai_{{ $kriteria->id }}"
                                               name="nilai[{{ $kriteria->id }}]"
                                               value="{{ old('nilai.' . $kriteria->id, $nilaiTersimpan) }}"
                                               placeholder="Masukkan nilai">

                                        @error('nilai.' . $kriteria->id)
                                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-save"></i> Update Nilai (Auto Semua Fase)
                </button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function calculateHargaPerKg(kriteriaId) {
    const hargaTotalInput = document.getElementById('harga_total_' + kriteriaId);
    const beratKemasanInput = document.getElementById('berat_kemasan_' + kriteriaId);
    const hargaPerKgInput = document.getElementById('harga_per_kg_' + kriteriaId);

    if (!hargaTotalInput || !beratKemasanInput || !hargaPerKgInput) {
        return;
    }

    const hargaTotal = parseFloat(hargaTotalInput.value) || 0;
    const beratKemasan = parseFloat(beratKemasanInput.value) || 0;

    if (hargaTotal > 0 && beratKemasan > 0) {
        hargaPerKgInput.value = (hargaTotal / beratKemasan).toFixed(2);
    } else {
        hargaPerKgInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id^="harga_per_kg_"]').forEach(function(input) {
        const id = input.id.replace('harga_per_kg_', '');
        calculateHargaPerKg(id);
    });
});
</script>
@endsection
