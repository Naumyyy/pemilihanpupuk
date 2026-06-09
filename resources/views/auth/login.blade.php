<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Pupuk Kedelai</title>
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

        * {
            box-sizing: border-box;
        }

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

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
        }

        .login-visual {
            position: relative;
            padding: 2rem;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(27, 67, 50, 0.92) 0%, rgba(45, 106, 79, 0.88) 55%, rgba(182, 147, 111, 0.76) 100%),
                radial-gradient(circle at 15% 20%, rgba(255,255,255,0.18), transparent 24%);
            color: #f5fff7;
        }

        .login-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 18px 18px, rgba(255,255,255,0.08) 0, rgba(255,255,255,0.08) 1.6px, transparent 1.7px),
                radial-gradient(circle at 1px 1px, rgba(183, 228, 199, 0.12) 0, rgba(183, 228, 199, 0.12) 1px, transparent 1.2px);
            background-size: 28px 28px;
            opacity: 0.65;
        }

        .login-visual-inner {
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
            font-size: clamp(2rem, 3vw, 3.2rem);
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

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }

        .feature-card {
            padding: 0.95rem 1rem;
            border-radius: 16px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(6px);
        }

        .feature-card h6 {
            margin-bottom: 0.25rem;
            font-weight: 700;
            color: #ffffff;
        }

        .feature-card p {
            margin: 0;
            font-size: 0.9rem;
            color: rgba(245,255,247,0.86);
        }

        .grain-ornament {
            position: absolute;
            bottom: 1.2rem;
            right: 1.2rem;
            display: flex;
            gap: 0.65rem;
        }

        .grain-ornament span {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.22);
        }

        .login-form-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(2px);
        }

        .login-card {
            width: 100%;
            max-width: 500px;
            border-radius: 24px;
            border: 1px solid var(--border);
            background: var(--card);
            box-shadow: 0 20px 50px rgba(27, 59, 44, 0.14);
            overflow: hidden;
        }

        .login-card-header {
            padding: 1.5rem 1.6rem;
            background: linear-gradient(135deg, #eff8ef 0%, #ffffff 100%);
            border-bottom: 1px solid #e6eee4;
        }

        .login-mark {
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

        .login-card-header h3 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            margin: 0.9rem 0 0.35rem;
            color: #193428;
        }

        .login-card-header p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .login-card-body {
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

        .btn-login {
            border: none;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--green-700), var(--green-500));
            box-shadow: 0 12px 24px rgba(45, 106, 79, 0.22);
        }

        .btn-login:hover {
            filter: brightness(1.03);
        }

        .demo-box {
            margin-top: 1.2rem;
            padding: 0.95rem 1rem;
            border-radius: 16px;
            background: #f5f7f2;
            border: 1px solid #e5ece5;
            color: #556255;
        }

        .demo-box strong {
            color: #284133;
        }

        .alert {
            border-radius: 14px;
        }

        @media (max-width: 991.98px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-visual {
                min-height: 320px;
                align-items: center;
                padding: 1.5rem;
            }

            .login-form-wrap {
                padding: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <section class="login-visual">
            <div class="login-visual-inner">
                <div class="brand-badge">
                    <span class="icon"><i class="fas fa-seedling"></i></span>
                    <span>SPK Pupuk Kedelai</span>
                </div>
                <h1 class="hero-title">Sistem Pendukung Keputusan yang dirancang untuk kebutuhan pemupukan kedelai</h1>
                <p class="hero-desc">
                    Bandingkan alternatif pupuk berdasarkan kandungan unsur hara, harga, dosis, dan kriteria lain secara terstruktur menggunakan metode SAW.
                </p>
                <div class="feature-grid">
                    <div class="feature-card">
                        <h6><i class="fas fa-leaf me-2"></i>Fokus Pertanian</h6>
                        <p>Tampilan visual bernuansa alam dan mudah dibaca di lapangan.</p>
                    </div>
                    <div class="feature-card">
                        <h6><i class="fas fa-chart-line me-2"></i>Analisis SAW</h6>
                        <p>Proses penilaian dan ranking dibuat ringkas, jelas, dan terukur.</p>
                    </div>
                    <div class="feature-card">
                        <h6><i class="fas fa-user-graduate me-2"></i>Untuk Banyak Pengguna</h6>
                        <p>Cocok untuk petani, mahasiswa, dan admin sistem keputusan.</p>
                    </div>
                    <div class="feature-card">
                        <h6><i class="fas fa-seedling me-2"></i>Data Siap Pakai</h6>
                        <p>Kelola pupuk, nilai, dan ranking dalam satu alur kerja.</p>
                    </div>
                </div>
                <div class="grain-ornament" aria-hidden="true">
                    <span><i class="fas fa-wheat-awn"></i></span>
                    <span><i class="fas fa-leaf"></i></span>
                    <span><i class="fas fa-sprout"></i></span>
                </div>
            </div>
        </section>

        <section class="login-form-wrap">
            <div class="login-card">
                <div class="login-card-header text-center">
                    <div class="login-mark">
                        <i class="fas fa-seedling fa-lg"></i>
                    </div>
                    <h3>Masuk ke Sistem</h3>
                    <p>Gunakan akun Anda untuk mengakses dashboard, input nilai, dan melihat rekomendasi pupuk terbaik.</p>
                </div>
                <div class="login-card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-circle-check me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-triangle-exclamation me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@contoh.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan password">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login btn-success w-100">
                            <i class="fas fa-right-to-bracket me-2"></i>Login
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('register') }}" class="link-plain">Belum punya akun? Daftar sebagai user</a>
                    </div>

                    <div class="mt-2 text-center">
                        <a href="{{ url('/') }}" class="link-plain">Kembali ke beranda</a>
                    </div>

                    <div class="demo-box">
                        <div class="fw-bold mb-1"><i class="fas fa-circle-info me-1"></i>Akun Demo</div>
                        <div>Admin: admin@admin.com / password</div>
                        <div>User: user@user.com / password</div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
