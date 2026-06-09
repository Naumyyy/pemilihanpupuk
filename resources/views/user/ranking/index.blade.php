@extends('layouts.app')

@section('title', 'Hasil Ranking Pupuk')

@section('styles')
<style>
    .ranking-hero {
        border-radius: 22px;
        padding: 1.4rem 1.5rem;
        border: 1px solid #dce9db;
        background: linear-gradient(135deg, #f7fbf5 0%, #ffffff 100%);
        box-shadow: 0 10px 28px rgba(31, 63, 46, 0.08);
    }

    .ranking-hero h2 {
        margin-bottom: 0.35rem;
        font-weight: 800;
        color: #1c382a;
    }

    .ranking-table thead th {
        background: linear-gradient(135deg, #214f3a 0%, #2d6a4f 100%);
        color: #fff;
        border: none;
        vertical-align: middle;
    }

    .ranking-table tbody td,
    .detail-table td,
    .detail-table th {
        vertical-align: middle;
    }

    .filter-card {
        border-radius: 20px;
        border: 1px solid #dde9dd;
        box-shadow: 0 10px 24px rgba(33, 64, 47, 0.08);
    }

    .ranking-summary {
        border-radius: 18px;
    }

    .agri-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.32rem 0.68rem;
        border-radius: 999px;
        background: #eef8f0;
        color: #24553f;
        border: 1px solid #cce6d5;
        font-weight: 700;
        font-size: 0.82rem;
    }

    .phase-info-card {
        border-radius: 18px;
        border: 1px solid #dcefe5;
        background: #ebf7f1;
        color: #1f4034;
        box-shadow: 0 8px 20px rgba(41, 128, 74, 0.05);
    }

    .phase-info-card h6 {
        font-weight: 700;
    }

    .phase-info-card p {
        margin-bottom: 0;
        line-height: 1.65;
    }

    .modern-empty {
        border-radius: 20px;
        border: 1px dashed #d5e4d5;
        background: linear-gradient(180deg, #fbfef8 0%, #f7fbf3 100%);
    }
</style>
@endsection

@section('content')
<div class="ranking-hero mb-4">
    <h2><i class="fas fa-trophy me-2 text-success"></i>Hasil Ranking Pupuk</h2>
    <p class="text-muted mb-0">Perhitungan menggunakan metode SAW untuk membantu menentukan pupuk yang paling sesuai bagi tanaman kedelai.</p>
</div>

<!-- Filter Fase -->
<div class="card card-custom mb-3 filter-card">
    <div class="card-body">
        <form action="{{ route('ranking.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold"><i class="fas fa-filter me-1"></i>Pilih Fase</label>
                <select name="fase_id" class="form-select">
                    @foreach($fases as $fase)
                        <option value="{{ $fase->id }}" data-phase-name="{{ $fase->nama_fase }}" {{ $selectedFase == $fase->id ? 'selected' : '' }}>
                            {{ $fase->nama_fase }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <div id="phaseInfoCard" class="card phase-info-card p-3 mt-3">
                    <h6 id="phaseInfoTitle">Informasi Fase</h6>
                    <p id="phaseInfoDescription" class="text-muted">
                        Pilih fase tanaman untuk melihat panduan pemupukan edamame yang relevan.
                    </p>
                </div>
            </div>

            <div class="col-md-8">
                <label class="form-label fw-semibold"><i class="fas fa-balance-scale me-1"></i>Pilih Pupuk yang Dibandingkan</label>
                <div class="border rounded-4 p-3 bg-white" style="max-height: 240px; overflow-y: auto;">
                    <div class="d-flex gap-2 mb-2">
                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill" onclick="toggleAllPupuk(true)">
                            Pilih Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="toggleAllPupuk(false)">
                            Hapus Semua
                        </button>
                    </div>

                    @foreach($pupuks as $pupuk)
                        <div class="form-check mb-2">
                            <input class="form-check-input pupuk-checkbox" 
                                   type="checkbox" 
                                   name="pupuk_ids[]" 
                                   value="{{ $pupuk->id }}"
                                   id="pupuk_{{ $pupuk->id }}"
                                   {{ in_array($pupuk->id, $selectedPupukIds ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label" for="pupuk_{{ $pupuk->id }}">
                                {{ $pupuk->nama_pupuk }}{{ $pupuk->merek ? ' - ' . $pupuk->merek : '' }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted">Klik untuk memilih pupuk. Tidak perlu menahan tombol Ctrl.</small>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" name="show_ranking" value="1" class="btn btn-success rounded-pill px-4">
                    <i class="fas fa-search"></i> Tampilkan Ranking
                </button>
                <a href="{{ route('ranking.index', ['fase_id' => $selectedFase]) }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fas fa-undo"></i> Reset Pilihan Pupuk
                </a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info ranking-summary">
    <i class="fas fa-circle-info me-1"></i>
    Kriteria yang belum diisi akan diperlakukan sebagai nilai <strong>0</strong>, sehingga semua pupuk tetap dapat dibandingkan.
</div>

@if(($showRanking ?? false) && count($hasil['hasil']) > 0)
    @php
        $rekomendasi = $hasil['hasil'][0];
    @endphp

    <div class="alert alert-success d-flex justify-content-between align-items-center mb-3 ranking-summary">
        <div>
            <strong><i class="fas fa-star"></i> Rekomendasi terbaik:</strong>
            {{ $rekomendasi['pupuk']->nama_pupuk }}
            @if($rekomendasi['pupuk']->merek)
                - {{ $rekomendasi['pupuk']->merek }}
            @endif
        </div>
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#rekomendasiModal">
            Lihat Rekomendasi
        </button>
    </div>

    <!-- Tombol Download -->
    <div class="mb-3">
        <form action="{{ route('ranking.download') }}" method="GET" class="d-inline">
            <input type="hidden" name="fase_id" value="{{ $selectedFase }}">
            @foreach($selectedPupukIds as $pupukId)
                <input type="hidden" name="pupuk_ids[]" value="{{ $pupukId }}">
            @endforeach
            <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-download"></i> Download Hasil Perhitungan (CSV)
            </button>
        </form>
    </div>

    <!-- Tabel Ranking -->
    <div class="card card-custom mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-medal"></i> Hasil Perankingan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle ranking-table">
                    <thead>
                        <tr>
                            <th class="text-center">Ranking</th>
                            <th>Nama Pupuk</th>
                            <th>Merek</th>
                            <th class="text-center">Total Skor</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil['hasil'] as $item)
                            <tr class="{{ $item['rank'] == 1 ? 'table-success' : '' }}">
                                <td class="text-center">
                                    @if($item['rank'] == 1)
                                        <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2">
                                            <i class="fas fa-trophy"></i> #{{ $item['rank'] }}
                                        </span>
                                    @elseif($item['rank'] == 2)
                                        <span class="badge bg-secondary fs-6 rounded-pill px-3 py-2">#{{ $item['rank'] }}</span>
                                    @elseif($item['rank'] == 3)
                                        <span class="badge bg-danger fs-6 rounded-pill px-3 py-2">#{{ $item['rank'] }}</span>
                                    @else
                                        <span class="badge bg-dark rounded-pill px-3 py-2">#{{ $item['rank'] }}</span>
                                    @endif
                                </td>
                                <td><strong>{{ $item['pupuk']->nama_pupuk }}</strong></td>
                                <td>{{ $item['pupuk']->merek ?? '-' }}</td>
                                <td class="text-center">
                                    <strong class="text-success">{{ $item['total_skor'] }}</strong>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success rounded-pill" data-bs-toggle="modal" 
                                            data-bs-target="#detailModal{{ $item['pupuk']->id }}">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Perhitungan -->
    <div class="card card-custom mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-calculator"></i> Detail Perhitungan SAW</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle detail-table">
                    <thead class="table-dark">
                        <tr>
                            <th rowspan="2" class="align-middle">Nama Pupuk</th>
                            @foreach($hasil['kriterias'] as $kriteria)
                                <th colspan="3" class="text-center">
                                    {{ $kriteria->nama_kriteria }}
                                    <br><small>({{ ucfirst($kriteria->tipe) }}, W={{ $kriteria->bobot }})</small>
                                </th>
                            @endforeach
                            <th rowspan="2" class="align-middle text-center">Total</th>
                        </tr>
                        <tr>
                            @foreach($hasil['kriterias'] as $kriteria)
                                <th class="text-center" style="font-size: 11px;">Nilai</th>
                                <th class="text-center" style="font-size: 11px;">Normal</th>
                                <th class="text-center" style="font-size: 11px;">V</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil['hasil'] as $item)
                            <tr>
                                <td><strong>{{ $item['pupuk']->nama_pupuk }}</strong></td>
                                @foreach($hasil['kriterias'] as $kriteria)
                                    @if(isset($item['nilai_normalisasi'][$kriteria->id]))
                                        <td class="text-center">{{ $item['nilai_normalisasi'][$kriteria->id]['nilai_asli'] }}</td>
                                        <td class="text-center">{{ $item['nilai_normalisasi'][$kriteria->id]['normalized'] }}</td>
                                        <td class="text-center bg-light"><strong>{{ $item['nilai_normalisasi'][$kriteria->id]['preferensi'] }}</strong></td>
                                    @else
                                        <td class="text-center">-</td>
                                        <td class="text-center">-</td>
                                        <td class="text-center">-</td>
                                    @endif
                                @endforeach
                                <td class="text-center bg-success text-white"><strong>{{ $item['total_skor'] }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                <h6><i class="fas fa-info-circle"></i> Keterangan:</h6>
                <ul class="mb-0">
                    <li><strong>Nilai:</strong> Nilai asli dari kriteria</li>
                    <li><strong>Normal:</strong> Nilai setelah dinormalisasi
                        <ul>
                            <li>Benefit: r_ij = nilai / max(nilai)</li>
                            <li>Cost: r_ij = min(nilai) / nilai</li>
                        </ul>
                    </li>
                    <li><strong>V:</strong> Nilai preferensi = Normalisasi × Bobot</li>
                    <li><strong>Total:</strong> Penjumlahan semua nilai preferensi (V)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal Detail per Pupuk -->
    @foreach($hasil['hasil'] as $item)
        <div class="modal fade" id="detailModal{{ $item['pupuk']->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title">Detail Perhitungan: {{ $item['pupuk']->nama_pupuk }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <h6>Informasi Pupuk:</h6>
                        <ul>
                            <li><strong>Nama:</strong> {{ $item['pupuk']->nama_pupuk }}</li>
                            <li><strong>Merek:</strong> {{ $item['pupuk']->merek ?? '-' }}</li>
                            <li><strong>Ranking:</strong> #{{ $item['rank'] }}</li>
                            <li><strong>Total Skor:</strong> {{ $item['total_skor'] }}</li>
                            <li><strong>Unggul pada kriteria:</strong>
                                @if(count($item['unggul_kriterias']) > 0)
                                    {{ implode(', ', $item['unggul_kriterias']) }}
                                @else
                                    <span class="text-muted">Tidak ada kriteria unggulan di antara alternatif yang dipilih</span>
                                @endif
                            </li>
                        </ul>

                        <h6 class="mt-3">Detail Perhitungan per Kriteria:</h6>
                        <table class="table table-bordered table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kriteria</th>
                                    <th>Nilai</th>
                                    <th>Normalisasi</th>
                                    <th>Bobot</th>
                                    <th>V (N × B)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['kriterias'] as $kriteria)
                                    @if(isset($item['nilai_normalisasi'][$kriteria->id]))
                                        <tr>
                                            <td>{{ $kriteria->nama_kriteria }}</td>
                                            <td>{{ $item['nilai_normalisasi'][$kriteria->id]['nilai_asli'] }}</td>
                                            <td>{{ $item['nilai_normalisasi'][$kriteria->id]['normalized'] }}</td>
                                            <td>{{ $item['nilai_normalisasi'][$kriteria->id]['bobot'] }}</td>
                                            <td><strong>{{ $item['nilai_normalisasi'][$kriteria->id]['preferensi'] }}</strong></td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr class="table-success">
                                    <td colspan="4" class="text-end"><strong>Total Skor:</strong></td>
                                    <td><strong>{{ $item['total_skor'] }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal Rekomendasi Terbaik -->
    <div class="modal fade" id="rekomendasiModal" tabindex="-1" aria-labelledby="rekomendasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="rekomendasiModalLabel">
                        <i class="fas fa-badge-check"></i> Rekomendasi Pupuk Terbaik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success">
                        <h4 class="mb-2">{{ $rekomendasi['pupuk']->nama_pupuk }}</h4>
                        <div class="mb-1"><strong>Merek:</strong> {{ $rekomendasi['pupuk']->merek ?? '-' }}</div>
                        <div class="mb-1"><strong>Skor SAW:</strong> {{ $rekomendasi['total_skor'] }}</div>
                        <div><strong>Ranking:</strong> #{{ $rekomendasi['rank'] }}</div>
                    </div>

                    <p class="mb-3">
                        Berdasarkan perhitungan SAW pada fase yang dipilih, pupuk di atas memiliki nilai preferensi tertinggi
                        sehingga paling direkomendasikan oleh sistem.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kriteria</th>
                                    <th class="text-center">Nilai</th>
                                    <th class="text-center">Normalisasi</th>
                                    <th class="text-center">Bobot</th>
                                    <th class="text-center">V</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['kriterias'] as $kriteria)
                                    @if(isset($rekomendasi['nilai_normalisasi'][$kriteria->id]))
                                        <tr>
                                            <td>{{ $kriteria->nama_kriteria }}</td>
                                            <td class="text-center">{{ $rekomendasi['nilai_normalisasi'][$kriteria->id]['nilai_asli'] }}</td>
                                            <td class="text-center">{{ $rekomendasi['nilai_normalisasi'][$kriteria->id]['normalized'] }}</td>
                                            <td class="text-center">{{ $rekomendasi['nilai_normalisasi'][$kriteria->id]['bobot'] }}</td>
                                            <td class="text-center"><strong>{{ $rekomendasi['nilai_normalisasi'][$kriteria->id]['preferensi'] }}</strong></td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr class="table-success">
                                    <td colspan="4" class="text-end"><strong>Total Skor</strong></td>
                                    <td class="text-center"><strong>{{ $rekomendasi['total_skor'] }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@elseif(!($showRanking ?? false))
    <div class="card card-custom modern-empty">
        <div class="card-body text-center py-5">
            <i class="fas fa-hand-pointer fa-3x text-primary mb-3"></i>
            <h5>Siap Menghitung Ranking</h5>
            <p class="text-muted">Tekan tombol <strong>Tampilkan Ranking</strong> untuk menampilkan hasil perhitungan SAW berdasarkan fase dan pupuk yang Anda pilih.</p>
        </div>
    </div>
@else
    <div class="card card-custom modern-empty">
        <div class="card-body text-center py-5">
            <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
            <h5>Belum Ada Data untuk Dihitung</h5>
            <p class="text-muted">Pastikan:</p>
            <ul class="list-unstyled">
                <li>1. Anda sudah menambahkan pupuk</li>
                <li>2. Anda sudah memilih pupuk yang ingin dibandingkan</li>
                <li>3. Jika ada nilai kriteria yang belum diisi, sistem akan menghitungnya sebagai 0</li>
                <li>4. Admin sudah menambahkan kriteria untuk fase ini</li>
            </ul>
            <div class="mt-3">
                <a href="{{ route('pupuk.index') }}" class="btn btn-primary">
                    <i class="fas fa-box"></i> Kelola Pupuk
                </a>
                <a href="{{ route('nilai.index') }}" class="btn btn-success">
                    <i class="fas fa-clipboard-list"></i> Input Nilai
                </a>
            </div>
        </div>
    </div>
@endif

<script>
function toggleAllPupuk(checked) {
    document.querySelectorAll('.pupuk-checkbox').forEach(function (checkbox) {
        checkbox.checked = checked;
    });
}

function updatePhaseInfo() {
    const phaseSelect = document.querySelector('select[name="fase_id"]');
    const selectedOption = phaseSelect?.selectedOptions?.[0];
    const phaseLabel = selectedOption?.textContent?.trim() || '';
    const phaseInfo = {
        'Vegetatif': {
            title: 'Fase Vegetatif Awal (7 - 20 HST)',
            text: 'Fase Vegetatif Awal (7 - 20 HST): Pada masa awal pertumbuhan ini, akar tanaman masih kecil dan belum mampu menyerap hara secara maksimal. Sangat disarankan untuk mengaplikasikan pupuk Urea yang dicampur dengan pupuk NPK dari peringkat teratas di bawah. Kombinasi ini memberikan dorongan Nitrogen tinggi untuk mempercepat pembentukan daun dan batang muda.'
        },
        'Vegetatif Lanjutan': {
            title: 'Fase Vegetatif Lanjutan',
            text: 'Pada fase ini, akar tanaman edamame sudah kuat dan siap menyerap hara secara maksimal untuk mendukung pertumbuhan tinggi serta percabangan yang masif. Sangat disarankan untuk mengaplikasikan kombinasi pupuk ZA dan NPK Seimbang dengan dosis yang ditingkatkan dari peringkat teratas di bawah. Kombinasi ini memberikan dorongan Nitrogen dan Sulfur yang tinggi untuk mengoptimalkan jumlah cabang produktif sebelum tanaman memasuki masa berbunga.'
        },
        'Generatif': {
            title: 'Fase Generatif & Pengisian Polong (36 - 65 HST)',
            text: 'Fase Generatif & Pengisian Polong (36 - 65 HST): Ini adalah fase krusial pembentukan kulit polong hingga pengisian biji edamame di dalamnya. Tanaman membutuhkan unsur Kalium (K) yang tinggi untuk mengalirkan nutrisi agar polong terisi penuh, padat, manis, dan tidak hampa. Hentikan total penggunaan Urea, dan bersiaplah untuk melakukan panen polong segar pada umur 60–65 HST.'
        }
    };

    const info = phaseInfo[phaseLabel];
    const infoText = info?.text || 'Pilih fase tanaman untuk melihat panduan pemupukan edamame yang relevan.';
    const titleText = info ? `Informasi: ${info.title}` : 'Informasi Fase';

    const infoTitle = document.getElementById('phaseInfoTitle');
    const infoDescription = document.getElementById('phaseInfoDescription');

    if (infoTitle) {
        infoTitle.textContent = titleText;
    }
    if (infoDescription) {
        infoDescription.textContent = infoText;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const phaseSelect = document.querySelector('select[name="fase_id"]');
    if (phaseSelect) {
        phaseSelect.addEventListener('change', updatePhaseInfo);
    }

    updatePhaseInfo();

    const rekomendasiModal = document.getElementById('rekomendasiModal');
    if (rekomendasiModal) {
        const modal = new bootstrap.Modal(rekomendasiModal);
        modal.show();
    }
});
</script>
@endsection
