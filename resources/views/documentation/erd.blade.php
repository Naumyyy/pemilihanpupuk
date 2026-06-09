@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('documentation.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="fas fa-arrow-left"></i> Kembali ke Dokumentasi
            </a>
            <h1><i class="fas fa-diagram-project"></i> Entity Relationship Diagram (ERD)</h1>
            <p class="text-muted">Diagram hubungan antar entitas dalam database SPK Pemilihan Pupuk Kedelai</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">Relasi Entitas Database</h5>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" id="downloadPngBtn" class="btn btn-success btn-sm" disabled>
                            <i class="fas fa-file-image"></i> Download PNG
                        </button>
                        <button type="button" id="downloadJpgBtn" class="btn btn-outline-success btn-sm" disabled>
                            <i class="fas fa-image"></i> Download JPG
                        </button>
                    </div>
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; overflow-x: auto;">
                        <div id="mermaidDiagram" style="display: flex; justify-content: center; align-items: center; min-height: 600px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Penjelasan Entitas -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4"><i class="fas fa-list"></i> Penjelasan Entitas</h3>
        </div>
    </div>

    <div class="row">
        <!-- USERS -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <strong>USERS</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Fungsi:</strong> Menyimpan data pengguna (admin dan user)</p>
                    <p class="mb-2"><strong>Primary Key:</strong> id</p>
                    <p class="mb-2"><strong>Atribut:</strong></p>
                    <ul>
                        <li>id (BIGINT)</li>
                        <li>name (VARCHAR)</li>
                        <li>email (VARCHAR, UNIQUE)</li>
                        <li>role (ENUM: admin, user)</li>
                        <li>password (VARCHAR)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- FASES -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <strong>FASES</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Fungsi:</strong> Menyimpan fase pertumbuhan tanaman</p>
                    <p class="mb-2"><strong>Primary Key:</strong> id</p>
                    <p class="mb-2"><strong>Atribut:</strong></p>
                    <ul>
                        <li>id (BIGINT)</li>
                        <li>nama_fase (VARCHAR)</li>
                        <li>deskripsi (TEXT)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- KRITERIAS -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <strong>KRITERIAS</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Fungsi:</strong> Menyimpan kriteria evaluasi untuk setiap fase</p>
                    <p class="mb-2"><strong>Primary Key:</strong> id</p>
                    <p class="mb-2"><strong>Foreign Key:</strong> fase_id → fases(id)</p>
                    <p class="mb-2"><strong>Atribut:</strong></p>
                    <ul>
                        <li>id (BIGINT)</li>
                        <li>fase_id (BIGINT, FK)</li>
                        <li>nama_kriteria (VARCHAR)</li>
                        <li>tipe (ENUM: benefit, cost)</li>
                        <li>bobot (DECIMAL)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PUPUKS -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <strong>PUPUKS</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Fungsi:</strong> Menyimpan data pupuk milik user</p>
                    <p class="mb-2"><strong>Primary Key:</strong> id</p>
                    <p class="mb-2"><strong>Foreign Key:</strong> user_id → users(id)</p>
                    <p class="mb-2"><strong>Atribut:</strong></p>
                    <ul>
                        <li>id (BIGINT)</li>
                        <li>user_id (BIGINT, FK)</li>
                        <li>nama_pupuk (VARCHAR)</li>
                        <li>merek (VARCHAR)</li>
                        <li>deskripsi (TEXT)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- NILAI_PUPUKS -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <strong>NILAI_PUPUKS</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Fungsi:</strong> Menyimpan nilai evaluasi pupuk untuk kriteria (junction table)</p>
                    <p class="mb-2"><strong>Primary Key:</strong> id</p>
                    <p class="mb-2"><strong>Foreign Keys:</strong> pupuk_id, kriteria_id</p>
                    <p class="mb-2"><strong>Unique Constraint:</strong> (pupuk_id, kriteria_id)</p>
                    <p class="mb-2"><strong>Atribut:</strong></p>
                    <ul>
                        <li>id (BIGINT)</li>
                        <li>pupuk_id (BIGINT, FK)</li>
                        <li>kriteria_id (BIGINT, FK)</li>
                        <li>nilai (DECIMAL)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Relasi Antar Entitas -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4"><i class="fas fa-link"></i> Relasi Antar Entitas</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Dari Entitas</th>
                            <th>Ke Entitas</th>
                            <th>Tipe</th>
                            <th>Penjelasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-primary">USERS</span></td>
                            <td><span class="badge bg-warning text-dark">PUPUKS</span></td>
                            <td><strong>1 : M</strong></td>
                            <td>1 user dapat memiliki banyak pupuk</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-danger">FASES</span></td>
                            <td><span class="badge bg-success">KRITERIAS</span></td>
                            <td><strong>1 : M</strong></td>
                            <td>1 fase dapat memiliki banyak kriteria</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">PUPUKS</span></td>
                            <td><span class="badge bg-info text-white">NILAI_PUPUKS</span></td>
                            <td><strong>1 : M</strong></td>
                            <td>1 pupuk dapat memiliki banyak nilai evaluasi</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">KRITERIAS</span></td>
                            <td><span class="badge bg-info text-white">NILAI_PUPUKS</span></td>
                            <td><strong>1 : M</strong></td>
                            <td>1 kriteria dapat mengevaluasi banyak pupuk</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">PUPUKS</span></td>
                            <td><span class="badge bg-success">KRITERIAS</span></td>
                            <td><strong>M : M</strong></td>
                            <td>Melalui tabel NILAI_PUPUKS (junction table)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Download Link -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-success">
                <i class="fas fa-download"></i> Dokumentasi lengkap ERD tersedia di file <strong>DESAIN_DATABASE.md</strong> di root project.
            </div>
        </div>
    </div>
</div>

<!-- Include Mermaid.js -->
<script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
<script>
    mermaid.initialize({ startOnLoad: true, theme: 'default' });
    
    const erd = `erDiagram
    USERS ||--o{ PUPUKS : creates
    FASES ||--o{ KRITERIAS : has
    PUPUKS ||--o{ NILAI_PUPUKS : has
    KRITERIAS ||--o{ NILAI_PUPUKS : evaluates

    USERS {
        int id PK
        string name
        string email UK
        enum role
        string password
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    FASES {
        int id PK
        string nama_fase
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }

    KRITERIAS {
        int id PK
        int fase_id FK
        string nama_kriteria
        enum tipe
        decimal bobot
        timestamp created_at
        timestamp updated_at
    }

    PUPUKS {
        int id PK
        int user_id FK
        string nama_pupuk
        string merek
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }

    NILAI_PUPUKS {
        int id PK
        int pupuk_id FK
        int kriteria_id FK
        decimal nilai
        timestamp created_at
        timestamp updated_at
    }`;

    const element = document.getElementById('mermaidDiagram');
    const downloadPngBtn = document.getElementById('downloadPngBtn');
    const downloadJpgBtn = document.getElementById('downloadJpgBtn');

    function triggerDownload(dataUrl, filename) {
        const link = document.createElement('a');
        link.href = dataUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function createExportableSvg(svgElement) {
        const svgClone = svgElement.cloneNode(true);

        svgClone.querySelectorAll('foreignObject').forEach((foreignObject) => {
            const x = parseFloat(foreignObject.getAttribute('x') || '0');
            const y = parseFloat(foreignObject.getAttribute('y') || '0');
            const width = parseFloat(foreignObject.getAttribute('width') || '0');
            const height = parseFloat(foreignObject.getAttribute('height') || '0');
            const textValue = (foreignObject.textContent || '').replace(/\s+/g, ' ').trim();

            const textNode = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            textNode.setAttribute('x', String(x + (width / 2)));
            textNode.setAttribute('y', String(y + (height / 2)));
            textNode.setAttribute('text-anchor', 'middle');
            textNode.setAttribute('dominant-baseline', 'middle');
            textNode.setAttribute('font-family', 'Arial, sans-serif');
            textNode.setAttribute('font-size', '12');
            textNode.setAttribute('fill', '#333333');
            textNode.textContent = textValue;

            foreignObject.parentNode.replaceChild(textNode, foreignObject);
        });

        return svgClone;
    }

    function exportMermaidAsImage(format) {
        const svgElement = element.querySelector('svg');

        if (!svgElement) {
            alert('Diagram belum siap. Silakan coba lagi.');
            return;
        }

        const serializer = new XMLSerializer();
        const exportableSvg = createExportableSvg(svgElement);
        const rawSvg = serializer.serializeToString(exportableSvg);
        const viewBox = svgElement.viewBox && svgElement.viewBox.baseVal;
        const width = Math.max(1200, Math.ceil((viewBox && viewBox.width) || svgElement.getBoundingClientRect().width || 1200));
        const height = Math.max(700, Math.ceil((viewBox && viewBox.height) || svgElement.getBoundingClientRect().height || 700));

        const scale = 2;
        const canvas = document.createElement('canvas');
        canvas.width = width * scale;
        canvas.height = height * scale;

        const ctx = canvas.getContext('2d');
        if (!ctx) {
            alert('Gagal mengunduh diagram. Silakan coba lagi.');
            return;
        }

        ctx.scale(scale, scale);

        if (format === 'jpg') {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, height);
        }

        const svgBlob = new Blob([rawSvg], { type: 'image/svg+xml;charset=utf-8' });
        const svgUrl = URL.createObjectURL(svgBlob);
        const image = new Image();

        image.onload = () => {
            try {
                ctx.drawImage(image, 0, 0, width, height);

                const mimeType = format === 'jpg' ? 'image/jpeg' : 'image/png';
                const extension = format === 'jpg' ? 'jpg' : 'png';
                const dataUrl = canvas.toDataURL(mimeType, 0.95);
                triggerDownload(dataUrl, `erd-spk-pupuk-kedelai.${extension}`);
            } catch (error) {
                alert('Gagal mengunduh diagram. Silakan coba lagi.');
            } finally {
                URL.revokeObjectURL(svgUrl);
            }
        };

        image.onerror = () => {
            URL.revokeObjectURL(svgUrl);
            alert('Gagal mengunduh diagram. Silakan coba lagi.');
        };

        image.src = svgUrl;
    }

    downloadPngBtn.addEventListener('click', () => exportMermaidAsImage('png'));
    downloadJpgBtn.addEventListener('click', () => exportMermaidAsImage('jpg'));

    mermaid.render('erd', erd).then(({ svg }) => {
        element.innerHTML = svg;
        downloadPngBtn.disabled = false;
        downloadJpgBtn.disabled = false;
    });
</script>

<style>
    h1 {
        color: #1b4332;
        font-weight: 800;
    }
    h3 {
        color: #2d6a4f;
        font-weight: 700;
    }
    .card {
        border-left: 4px solid #52b788;
    }
    .card-header {
        font-size: 1.1rem;
        padding: 1rem;
    }
    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }
</style>
@endsection
