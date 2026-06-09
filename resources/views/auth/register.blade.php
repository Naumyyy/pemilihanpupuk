<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SPK Pupuk Kedelai</title>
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
            --card: rgba(255, 255, 255, 0.92);
            --border: rgba(209, 224, 210, 0.9);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(82, 183, 136, 0.18), transparent 32%),
                radial-gradient(circle at top right, rgba(143, 107, 77, 0.16), transparent 28%),
                linear-gradient(180deg, #f8fbf6 0%, #eef5eb 100%);
        }

        .register-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
        }

        .register-form-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255,255,255,0.12);
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            border-radius: 24px;
            border: 1px solid var(--border);
            background: var(--card);
            box-shadow: 0 20px 50px rgba(27, 59, 44, 0.14);
            overflow: hidden;
        }

        .register-card-header {
            padding: 1.5rem 1.6rem;
            background: linear-gradient(135deg, #eff8ef 0%, #ffffff 100%);
            border-bottom: 1px solid #e6eee4;
        }

        .register-mark {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(145deg, var(--green-900), var(--green-500));
            box-shadow: 0 10px 18px rgba(45, 106, 79, 0.22);
        }

        .register-card-header h3 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            margin: 0.9rem 0 0.35rem;
            color: #193428;
        }

        .register-card-header p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .register-card-body {
            padding: 1.5rem 1.6rem 1.55rem;
        }

        .form-label {
            font-weight: 700;
            color: #294032;
        }

        .form-control {
            border-radius: 14px;
            border: 1px solid #d8e2d7;
            padding: 0.86rem 0.95rem;
            background: #fbfdf9;
        }

        .form-control:focus {
            border-color: #7ecf9b;
            box-shadow: 0 0 0 0.2rem rgba(82, 183, 136, 0.16);
        }

        .btn-register {
            border: none;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--green-700), var(--green-500));
            box-shadow: 0 12px 24px rgba(45, 106, 79, 0.22);
        }

        .btn-register:hover { filter: brightness(1.03); }

        .register-visual {
            position: relative;
            padding: 2rem;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(27, 67, 50, 0.92) 0%, rgba(45, 106, 79, 0.88) 55%, rgba(182, 147, 111, 0.76) 100%);
            color: #f5fff7;
        }

        .register-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 18px 18px, rgba(255,255,255,0.08) 0, rgba(255,255,255,0.08) 1.6px, transparent 1.7px),
                radial-gradient(circle at 1px 1px, rgba(183, 228, 199, 0.12) 0, rgba(183, 228, 199, 0.12) 1px, transparent 1.2px);
            background-size: 28px 28px;
            opacity: 0.65;
        }

        .register-visual-inner {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.12);
            margin-bottom: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .brand-badge .icon {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.16);
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2rem, 3vw, 3.1rem);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero-desc {
            max-width: 560px;
            font-size: 1rem;
            line-height: 1.8;
            color: rgba(245,255,247,0.92);
            margin-bottom: 1.5rem;
        }

        .feature-list {
            display: grid;
            gap: 0.7rem;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 0.95rem;
            border-radius: 16px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
        }

        .feature-item i {
            margin-top: 0.1rem;
            color: #eaf7ee;
        }

        .feature-item h6 {
            margin-bottom: 0.15rem;
            font-weight: 700;
            color: #ffffff;
        }

        .feature-item p {
            margin: 0;
            font-size: 0.9rem;
            color: rgba(245,255,247,0.86);
        }

        .link-plain {
            color: #2d6a4f;
            text-decoration: none;
            font-weight: 700;
        }

        .link-plain:hover { text-decoration: underline; }

        @media (max-width: 991.98px) {
            .register-shell { grid-template-columns: 1fr; }
            .register-visual { min-height: 300px; }
            .register-form-wrap { padding: 1.2rem; }
        }
    </style>
</head>
<body>
    <div class="register-shell">
        <section class="register-form-wrap">
            <div class="register-card">
                <div class="register-card-header text-center">
                    <div class="register-mark">
                        <i class="fas fa-seedling fa-lg"></i>
                    </div>
                    <h3>Buat Akun User</h3>
                    <p>Daftar untuk mulai mengelola data pupuk dan melihat hasil rekomendasi terbaik berbasis SAW.</p>
                </div>
                <div class="register-card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-triangle-exclamation me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Nama pengguna">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@contoh.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Minimal 8 karakter">
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Ulangi password">
                        </div>

                        <button type="submit" class="btn btn-register btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('login') }}" class="link-plain">Sudah punya akun? Login di sini</a>
                    </div>

                    <div class="mt-2 text-center">
                        <a href="{{ url('/') }}" class="link-plain">Kembali ke beranda</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="register-visual">
            <div class="register-visual-inner">
                <div class="brand-badge">
                    <span class="icon"><i class="fas fa-seedling"></i></span>
                    <span>SPK Pupuk Kedelai</span>
                </div>
                <h1 class="hero-title">Daftar akun untuk mengakses sistem pemilihan pupuk modern</h1>
                <p class="hero-desc">
                    Setelah akun dibuat, Anda dapat menambahkan data pupuk, mengisi nilai kriteria, dan memantau hasil ranking secara langsung melalui dashboard yang sudah disesuaikan untuk kebutuhan pertanian.
                </p>
                <div class="feature-list">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h6>Akun khusus user</h6>
                            <p>Pendaftaran akan otomatis dibuat sebagai user biasa untuk menjaga alur akses sistem.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-leaf"></i>
                        <div>
                            <h6>Siap untuk evaluasi SAW</h6>
                            <p>Data yang Anda isi langsung digunakan dalam proses penilaian pupuk kedelai.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <h6>Hasil yang mudah dipahami</h6>
                            <p>Ranking disajikan secara ringkas agar keputusan dapat diambil lebih cepat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
