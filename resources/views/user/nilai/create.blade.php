@extends('layouts.app')

@section('title', 'Input Nilai Pupuk')

@section('content')
<div class="mb-4">
    <h2><i class="fas fa-plus"></i> Input Nilai Pupuk</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('nilai.index') }}">Nilai Pupuk</a></li>
            <li class="breadcrumb-item active">Input</li>
        </ol>
    </nav>
</div>

<div class="card card-custom">
    <div class="card-body">
        <form action="{{ route('nilai.store') }}" method="POST" id="formNilai">
            @csrf
            
            <div class="mb-3">
                <label for="pupuk_id" class="form-label">Pilih Pupuk <span class="text-danger">*</span></label>
                <select class="form-select @error('pupuk_id') is-invalid @enderror" 
                        id="pupuk_id" name="pupuk_id" onchange="loadKriteria()" required>
                    <option value="">Pilih Pupuk</option>
                    @foreach($pupuks as $pupuk)
                        <option value="{{ $pupuk->id }}" {{ old('pupuk_id', $selectedPupuk) == $pupuk->id ? 'selected' : '' }}>
                            {{ $pupuk->nama_pupuk }}
                        </option>
                    @endforeach
                </select>
                @error('pupuk_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if($inputKriterias->isNotEmpty() && $selectedPupuk)
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Petunjuk:</strong> Form ini cukup diisi <strong>satu kali</strong>. 
                    Sistem akan otomatis menyimpan nilai yang sama ke semua fase untuk kriteria dengan nama yang sama.
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-layer-group"></i> Input Sekali untuk Semua Fase
                            @if($defaultFase)
                                <span class="badge bg-light text-dark ms-2">Acuan: {{ $defaultFase->nama_fase }}</span>
                            @endif
                        </h6>
                    </div>
                    <div class="card-body">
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
                                        <div class="card h-100">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">
                                                        <i class="fas fa-leaf"></i> {{ $kriteria->nama_kriteria }}
                                                    </h6>
                                                    <div>
                                                        <span class="badge bg-{{ $kriteria->tipe == 'benefit' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($kriteria->tipe) }}
                                                        </span>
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

                                                @if(!is_null($nilaiTersimpan))
                                                    <small class="text-success mt-2">
                                                        <i class="fas fa-check-circle"></i> Tersimpan: {{ number_format($nilaiTersimpan, 2) }}
                                                    </small>
                                                @endif

                                                @error('nilai.' . $kriteria->id)
                                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-save"></i> Simpan Nilai (Auto Semua Fase)
                    </button>
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            @else
                <div class="alert alert-warning text-center py-5 my-4">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3 d-block"></i>
                    <h5>Pilih Pupuk Terlebih Dahulu</h5>
                    <p class="mb-0">Silakan pilih pupuk di atas untuk menampilkan semua kriteria lintas fase.</p>
                </div>
            @endif
        </form>
    </div>
</div>

@section('scripts')
<script>
function loadKriteria() {
    const pupukId = document.getElementById('pupuk_id').value;
    if (pupukId) {
        window.location.href = "{{ route('nilai.create') }}?pupuk_id=" + pupukId;
    }
}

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
        const hargaPerKg = hargaTotal / beratKemasan;
        hargaPerKgInput.value = hargaPerKg.toFixed(2);
    } else {
        hargaPerKgInput.value = '';
    }
}

// Hitung harga_per_kg otomatis saat form di-load
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id^="harga_per_kg_"]').forEach(input => {
        const id = input.id.replace('harga_per_kg_', '');
        calculateHargaPerKg(id);
    });
});
</script>
@endsection
@endsection
