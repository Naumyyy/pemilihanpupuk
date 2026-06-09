<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Pupuk Kedelai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-900: #1b4332;
            --green-800: #24553f;
            --green-700: #2d6a4f;
            --green-500: #52b788;
            --cream: #f4f1e8;
            --soil: #8f6b4d;
            --text: #1f2a1f;
            --muted: #607060;
            --card: rgba(255, 255, 255, 0.9);
            --border: rgba(209, 224, 210, 0.95);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(82, 183, 136, 0.18), transparent 30%),
                radial-gradient(circle at top right, rgba(143, 107, 77, 0.16), transparent 26%),
                linear-gradient(180deg, #f8fbf6 0%, #eef5eb 100%);
        }

        .hero-shell {
            min-height: 100vh;
            padding: 24px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 24px;
        }

        .hero-panel,
        .info-panel {
            border-radius: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 18px 45px rgba(27, 59, 44, 0.12);
            overflow: hidden;
        }

        .hero-panel {
            position: relative;
            padding: 32px;
            background:
                linear-gradient(135deg, rgba(27, 67, 50, 0.95) 0%, rgba(45, 106, 79, 0.92) 58%, rgba(182, 147, 111, 0.84) 100%);
            color: #f7fff7;
        }

        .hero-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 18px 18px, rgba(255,255,255,0.08) 0, rgba(255,255,255,0.08) 1.6px, transparent 1.7px),
                radial-gradient(circle at 1px 1px, rgba(183, 228, 199, 0.12) 0, rgba(183, 228, 199, 0.12) 1px, transparent 1.2px);
            background-size: 28px 28px;
            opacity: 0.65;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            width: fit-content;
            padding: 0.48rem 0.88rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.24);
            margin-bottom: 1.3rem;
            font-weight: 700;
        }

        .brand-chip .icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255,255,255,0.16);
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2.3rem, 4vw, 4.2rem);
            line-height: 1.04;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
            max-width: 11ch;
        }

        .hero-desc {
            font-size: 1.02rem;
            line-height: 1.85;
            color: rgba(247,255,247,0.94);
            max-width: 690px;
            margin-bottom: 1.5rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .btn-hero {
            border-radius: 14px;
            padding: 0.9rem 1.2rem;
            font-weight: 800;
            border: none;
        }

        .btn-hero-primary {
            background: #ffffff;
            color: #1f3e2d;
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }

        .btn-hero-outline {
            color: #fff;
            border: 1px solid rgba(255,255,255,0.28);
            background: rgba(255,255,255,0.08);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
            margin-top: auto;
        }

        .feature-card {
            padding: 1rem 1rem 1.05rem;
            border-radius: 18px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(5px);
        }

        .feature-card i {
            font-size: 1.1rem;
            margin-bottom: 0.55rem;
            color: #eaf7ee;
        }

        .feature-card h6 {
            margin-bottom: 0.25rem;
            font-weight: 800;
            color: #fff;
        }

        .feature-card p {
            margin: 0;
            color: rgba(247,255,247,0.88);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .info-panel {
            background: var(--card);
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-header {
            margin-bottom: 1.4rem;
        }

        .info-header h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            margin-bottom: 0.45rem;
            color: #1c382a;
        }

        .info-header p {
            color: var(--muted);
            margin-bottom: 0;
            line-height: 1.75;
        }

        .step-list {
            display: grid;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .step-item {
            display: flex;
            gap: 0.8rem;
            align-items: flex-start;
            padding: 0.95rem 1rem;
            border-radius: 18px;
            background: #f7fbf4;
            border: 1px solid #e2ece0;
        }

        .step-index {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #e7f4eb;
            color: #24553f;
            font-weight: 800;
        }

        .step-item h6 {
            margin-bottom: 0.2rem;
            font-weight: 800;
            color: #1e3729;
        }

        .step-item p {
            margin: 0;
            color: #627163;
            line-height: 1.6;
            font-size: 0.94rem;
        }

        .metric-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            margin-top: 0.45rem;
        }

        .metric-box {
            border-radius: 16px;
            padding: 0.95rem;
            background: linear-gradient(180deg, #f7fbf4 0%, #ffffff 100%);
            border: 1px solid #e2ece0;
        }

        .metric-box .label {
            display: block;
            font-size: 0.78rem;
            color: #6c7b6d;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.2rem;
            font-weight: 700;
        }

        .metric-box .value {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1e3a2b;
        }

        .metric-box .value i {
            color: #2d6a4f;
            margin-right: 0.35rem;
        }

        .note {
            margin-top: 1.2rem;
            padding: 1rem 1.05rem;
            border-radius: 16px;
            background: #f8f5ee;
            border: 1px solid #eadfcf;
            color: #6b543f;
        }

        @media (max-width: 991.98px) {
            .hero-shell {
                grid-template-columns: 1fr;
                padding: 14px;
            }

            .hero-panel,
            .info-panel {
                padding: 22px;
            }

            .feature-grid,
            .metric-strip {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="hero-shell">
        <section class="hero-panel">
            <div class="hero-content">
                <div>
                    <div class="brand-chip">
                        <span class="icon"><i class="fas fa-seedling"></i></span>
                        <span>SPK Pupuk Kedelai</span>
                    </div>
                    <h1 class="hero-title">Sistem Pendukung Keputusan untuk Pemilihan Pupuk Kedelai</h1>
                    <p class="hero-desc">
                        Aplikasi ini membantu petani, mahasiswa, dan admin membandingkan alternatif pupuk berdasarkan kandungan unsur hara, harga, dosis, dan kriteria pendukung lain menggunakan metode SAW.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('login') }}" class="btn btn-hero btn-hero-primary">
                            <i class="fas fa-right-to-bracket me-2"></i>Masuk ke Sistem
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-hero btn-hero-outline">
                            <i class="fas fa-user-plus me-2"></i>Daftar User
                        </a>
                    </div>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <i class="fas fa-leaf"></i>
                        <h6>Visual Pertanian Modern</h6>
                        <p>Warna hijau, tanah, dan krem menegaskan identitas sistem sebagai aplikasi agrikultur.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-chart-line"></i>
                        <h6>Metode SAW</h6>
                        <p>Normalisasi dan pembobotan disusun untuk menghasilkan ranking pupuk yang objektif.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="info-panel">
            <div class="info-header">
                <h2>Alur Penggunaan Singkat</h2>
                <p>Mulai dari input data pupuk sampai melihat rekomendasi terbaik, semuanya disusun agar mudah dipahami dan cepat digunakan.</p>
            </div>

            <div class="step-list">
                <div class="step-item">
                    <span class="step-index">1</span>
                    <div>
                        <h6>Input Data Pupuk</h6>
                        <p>Tambahkan alternatif pupuk yang akan dianalisis di sistem.</p>
                    </div>
                </div>
                <div class="step-item">
                    <span class="step-index">2</span>
                    <div>
                        <h6>Input Kandungan dan Kriteria</h6>
                        <p>Isi nilai unsur hara, harga, dosis, dan indikator lain yang dibutuhkan.</p>
                    </div>
                </div>
                <div class="step-item">
                    <span class="step-index">3</span>
                    <div>
                        <h6>Proses Perhitungan SAW</h6>
                        <p>Sistem menghitung nilai preferensi berdasarkan bobot kriteria yang sudah ditetapkan.</p>
                    </div>
                </div>
                <div class="step-item">
                    <span class="step-index">4</span>
                    <div>
                        <h6>Lihat Hasil Ranking</h6>
                        <p>Bandingkan alternatif dan identifikasi pupuk dengan skor tertinggi.</p>
                    </div>
                </div>
                <div class="step-item">
                    <span class="step-index">5</span>
                    <div>
                        <h6>Tentukan Rekomendasi</h6>
                        <p>Gunakan hasil ranking sebagai dasar rekomendasi pupuk untuk tanaman kedelai.</p>
                    </div>
                </div>
            </div>

            <div class="metric-strip">
                <div class="metric-box">
                    <span class="label">Fokus Sistem</span>
                    <div class="value"><i class="fas fa-seedling"></i>Pertanian</div>
                </div>
                <div class="metric-box">
                    <span class="label">Metode</span>
                    <div class="value"><i class="fas fa-calculator"></i>SAW</div>
                </div>
                <div class="metric-box">
                    <span class="label">Hasil</span>
                    <div class="value"><i class="fas fa-trophy"></i>Ranking</div>
                </div>
            </div>

            <div class="note">
                Gunakan login untuk mengakses data yang tersimpan, atau daftar user baru untuk mulai menambahkan dan mengevaluasi pupuk.
            </div>
        </section>
    </main>
</body>
</html>
