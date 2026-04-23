<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Survey Kepuasan</title>
    <meta name="description" content="Platform kuesioner kepuasan akademik digital untuk civitas akademika.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
            --accent: #06b6d4;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg: #f8fafc;
            --white: #ffffff;
            --danger: #ef4444;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid #e2e8f0;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary);
        }

        .navbar-brand i {
            font-size: 1.4rem;
        }

        .navbar-brand span {
            color: var(--text-dark);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all .2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, .35);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
        }

        .btn-lg {
            padding: 14px 32px;
            font-size: 1rem;
            border-radius: 10px;
        }

        /* ===== HERO ===== */
        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 2rem;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0f2fe 50%, #f8fafc 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79, 70, 229, .08) 0%, transparent 70%);
            top: -150px;
            right: -100px;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, .08) 0%, transparent 70%);
            bottom: -100px;
            left: -80px;
            pointer-events: none;
        }

        .hero-content {
            max-width: 720px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid #c7d2fe;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 540px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ===== FEATURES ===== */
        .features {
            padding: 80px 2rem;
            background: var(--white);
        }

        .features-inner {
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 56px;
            font-size: 1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        .feature-card {
            background: var(--bg);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px 24px;
            transition: all .25s ease;
        }

        .feature-card:hover {
            border-color: #c7d2fe;
            box-shadow: 0 8px 24px rgba(79, 70, 229, .1);
            transform: translateY(-3px);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            font-size: 1.25rem;
            color: var(--primary);
        }

        .feature-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.7;
        }

        /* ===== CTA ===== */
        .cta {
            padding: 80px 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            text-align: center;
            color: var(--white);
        }

        .cta h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .cta p {
            opacity: .85;
            margin-bottom: 32px;
            font-size: 1rem;
        }

        .btn-white {
            background: var(--white);
            color: var(--primary);
        }

        .btn-white:hover {
            background: #f0f4ff;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--text-dark);
            color: #94a3b8;
            text-align: center;
            padding: 24px 2rem;
            font-size: 0.85rem;
        }

        footer strong {
            color: var(--white);
        }

        @media (max-width: 480px) {
            .hero {
                padding: 40px 1.25rem;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn-lg {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            <i class="fas fa-clipboard-check"></i>
            <span>Survey<strong style="color:var(--primary)">Kepuasan</strong></span>
        </a>
        <div>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login Admin
                </a>
            @endauth
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i> Platform Kuesioner Digital
            </div>
            <h1 class="hero-title">
                Kumpulkan <span class="highlight">Kepuasan</span><br>
                Mahasiswa Secara Digital
            </h1>
            <p class="hero-desc">
                Platform survey kepuasan akademik yang mudah digunakan. Buat kuesioner, distribusikan via link unik, dan
                analisis hasilnya secara real-time.
            </p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-tachometer-alt"></i> Buka Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login sebagai Admin
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="features">
        <div class="features-inner">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Semua yang Anda butuhkan untuk mengelola survey kepuasan akademik</p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-link"></i></div>
                    <h3>Link Survey Unik</h3>
                    <p>Setiap kuesioner memiliki URL slug unik yang bisa dibagikan langsung ke mahasiswa tanpa perlu
                        login.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-filter"></i></div>
                    <h3>Pertanyaan Bertarget</h3>
                    <p>Atur pertanyaan agar muncul hanya untuk program studi tertentu dengan fitur Question Targets.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-layer-group"></i></div>
                    <h3>Segmentasi Pertanyaan</h3>
                    <p>Kelompokkan pertanyaan ke dalam segmen/bagian dengan urutan yang fleksibel dan form wizard yang
                        terstruktur.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3>Laporan & Rekap</h3>
                    <p>Lihat rekapitulasi respons per program studi dan per pertanyaan langsung dari panel admin.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-csv"></i></div>
                    <h3>Export ke CSV</h3>
                    <p>Download seluruh data jawaban responden ke format CSV dengan satu klik untuk analisis lebih
                        lanjut.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-list-alt"></i></div>
                    <h3>Multi Tipe Pertanyaan</h3>
                    <p>Mendukung radio, checkbox, select, text, textarea, number, email, dan date dalam satu kuesioner
                        yang sama.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta">
        <h2>Siap Memulai?</h2>
        <p>Masuk ke panel admin untuk membuat dan mengelola kuesioner kepuasan.</p>
        @auth
            <a href="{{ route('admin.dashboard') }}" class="btn btn-white btn-lg">
                <i class="fas fa-tachometer-alt"></i> Buka Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-white btn-lg">
                <i class="fas fa-sign-in-alt"></i> Login Admin
            </a>
        @endauth
    </section>

    <!-- ===== FOOTER ===== -->
    <footer>
        <strong>Sistem Survey Kepuasan</strong> &copy; {{ date('Y') }} &mdash; Dibuat oleh Yogi Nugraha
    </footer>

</body>

</html>
