@extends('layouts.app')

@section('title', 'Nilai Pupuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-clipboard-list"></i> Nilai Pupuk</h2>
        <p class="text-muted">Input dan edit nilai cukup satu kali per pupuk (otomatis berlaku untuk semua fase)</p>
    </div>
    <a href="{{ route('nilai.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Input Nilai
    </a>
</div>

<!-- Filter -->
<div class="card card-custom mb-3">
    <div class="card-body">
        <form action="{{ route('nilai.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Filter Pupuk</label>
                <select name="pupuk_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Pupuk</option>
                    @foreach($pupuks as $pupuk)
                        <option value="{{ $pupuk->id }}" {{ $selectedPupuk == $pupuk->id ? 'selected' : '' }}>
                            {{ $pupuk->nama_pupuk }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Filter Fase (Opsional)</label>
                <select name="fase_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Fase</option>
                    @foreach($fases as $fase)
                        <option value="{{ $fase->id }}" {{ $selectedFase == $fase->id ? 'selected' : '' }}>
                            {{ $fase->nama_fase }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> Filter fase hanya untuk tampilan data. Penyimpanan nilai tetap satu kali input dan otomatis diterapkan ke semua fase.
                </small>
            </div>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Pupuk</th>
                        <th width="20%">Fase Terisi</th>
                        <th width="25%">Kriteria Terisi</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $groupedNilai = $nilaiPupuks->groupBy('pupuk_id');
                    @endphp
                    
                    @forelse($groupedNilai as $key => $nilaiGroup)
                        @php
                            $firstNilai = $nilaiGroup->first();
                            $pupuk = $firstNilai->pupuk;
                            $count = $nilaiGroup->count();
                            $faseTerisi = $nilaiGroup
                                ->filter(fn($n) => $n->kriteria && $n->kriteria->fase)
                                ->groupBy(fn($n) => $n->kriteria->fase->id);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $pupuk->nama_pupuk }}</strong></td>
                            <td>
                                <span class="badge bg-primary">{{ $faseTerisi->count() }} fase</span>
                                <small class="d-block text-muted mt-1">
                                    @foreach($faseTerisi->take(3) as $faseNilai)
                                        {{ $faseNilai->first()->kriteria->fase->nama_fase }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                    @if($faseTerisi->count() > 3)
                                        ...
                                    @endif
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $count }} kriteria</span>
                                <small class="d-block text-muted mt-1">
                                    @foreach($nilaiGroup->take(3) as $n)
                                        {{ $n->kriteria->nama_kriteria }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                    @if($count > 3)
                                        ...
                                    @endif
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('nilai.edit', ['nilai' => $firstNilai->id, 'pupuk_id' => $pupuk->id]) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit Semua
                                </a>
                                <button onclick="deleteAllNilai({{ $pupuk->id }}, '{{ $pupuk->nama_pupuk }}')" 
                                        class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Hapus Semua
                                </button>
                                <form id="deleteForm_{{ $pupuk->id }}" 
                                      action="{{ route('nilai.destroy', $firstNilai) }}" 
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="delete_all" value="1">
                                    <input type="hidden" name="pupuk_id" value="{{ $pupuk->id }}">
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Belum ada data nilai pupuk</p>
                                <a href="{{ route('nilai.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus"></i> Input Nilai Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function deleteAllNilai(pupukId, namaPupuk) {
    if (confirm(`Yakin ingin menghapus SEMUA nilai untuk pupuk "${namaPupuk}" di semua fase?`)) {
        document.getElementById('deleteForm_' + pupukId).submit();
    }
}
</script>
@endsection
