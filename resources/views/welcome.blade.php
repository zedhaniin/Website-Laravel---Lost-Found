<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lost & Found — Temukan Barangmu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary: #3D5AFE; /* A beautiful blur blue */
            --primary-hover: #324EE6;
            --accent: #3D5AFE;
            --lost-color: #FF5252;
            --found-color: #00E676;
            --black: #000000;
            --dark: #0A0A0A;
            --white: #FFFFFF;
            --gray-50: #050505;
            --gray-200: #222222;
            --gray-500: #888888;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--black);
            color: var(--white);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* === NAVBAR === */
        .navbar {
            background: transparent !important;
            padding: 20px 0;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .navbar.scrolled {
            background: var(--black) !important;
            padding: 12px 0;
        }

        .navbar-brand {
            font-size: 1.3rem;
            letter-spacing: -0.5px;
            color: var(--white) !important;
            font-weight: 800;
        }

        .navbar-brand .accent { color: var(--accent); }

        .nav-btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 20px;
            transition: all 0.25s ease;
        }

        /* === HERO === */
        .hero {
            background: var(--black);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-gradient {
            position: absolute;
            width: 70vw;
            height: 70vw;
            background: var(--primary);
            border-radius: 50%;
            left: -20vw;
            top: -20vh;
            filter: blur(120px);
            opacity: 0.35;
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(2.6rem, 5vw, 4rem);
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1.08;
            color: var(--white);
        }

        .hero h1 .highlight {
            color: var(--primary);
        }

        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.65);
            font-weight: 300;
            line-height: 1.7;
            max-width: 480px;
        }

        .btn-cta {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cta-lost {
            background: var(--lost-color);
            color: var(--white);
            border: none;
        }
        .btn-cta-lost:hover {
            background: #D35400;
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(225, 112, 85, 0.35);
        }

        .btn-cta-found {
            background: var(--found-color);
            color: var(--white);
            border: none;
        }
        .btn-cta-found:hover {
            background: #009B77;
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 184, 148, 0.35);
        }

        .btn-cta-outline {
            background: transparent;
            color: var(--white);
            border: 2px solid rgba(255,255,255,0.2);
        }
        .btn-cta-outline:hover {
            border-color: var(--white);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* === STATS BAR === */
        .stats-bar {
            background: var(--black);
            padding: 40px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* === FEATURES === */
        .features {
            padding: 100px 0;
            background: var(--black);
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--white);
            margin-bottom: 16px;
        }

        .section-subtitle {
            color: var(--gray-500);
            font-size: 1.05rem;
            max-width: 520px;
        }

        .feature-card {
            background: var(--dark);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            padding: 36px 28px;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.08);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            border-radius: 14px;
            color: var(--white);
            font-size: 1.4rem;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--white);
        }

        .feature-card p {
            color: var(--gray-500);
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        /* === RECENT ITEMS === */
        .recent-items {
            padding: 80px 0;
            background: var(--black);
        }

        .item-card {
            background: var(--dark);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.08);
        }

        .item-card-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            background: var(--gray-100);
        }

        .item-card-body {
            padding: 20px;
        }

        .item-type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .type-lost {
            background: rgba(255, 82, 82, 0.15);
            color: var(--lost-color);
        }

        .type-found {
            background: rgba(0, 230, 118, 0.15);
            color: var(--found-color);
        }

        /* === FOOTER === */
        .site-footer {
            background: var(--black);
            color: var(--gray-500);
            padding: 28px 0;
            font-size: 0.85rem;
        }

        .site-footer .accent { color: var(--primary); }

        /* === ANIMATIONS === */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .anim { animation: fadeInUp 0.7s ease-out both; }
        .anim-d1 { animation-delay: 0.1s; }
        .anim-d2 { animation-delay: 0.2s; }
        .anim-d3 { animation-delay: 0.3s; }
        .anim-d4 { animation-delay: 0.4s; }

        @media (max-width: 991px) {
            .hero-gradient {
                width: 120vw;
                height: 120vw;
                left: -10vw;
                top: -10vh;
            }
            .hero { text-align: center; }
            .hero p { margin: 0 auto; }
            .cta-buttons { justify-content: center; }
        }
    </style>
  </head>
  <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <span style="display: inline-block; width: 12px; height: 12px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 12px var(--primary), 0 0 24px rgba(61,90,254,0.3);"></span>
            Lost <span class="accent" style="margin-left: 2px;">& Found</span>
        </a>
        <div class="ms-auto d-flex gap-2">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light nav-btn fw-bold shadow-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light nav-btn">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light nav-btn fw-bold">Register</a>
                @endauth
            @endif
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-gradient"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="anim">
                        <h1 class="mb-4">Kehilangan<br>Sesuatu?<br><span class="highlight">Temukan Di Sini.</span></h1>
                    </div>
                    <div class="anim anim-d1">
                        <p class="mb-5">
                            Platform Lost & Found sekolah. Laporkan barang hilang atau barang yang kamu temukan — biar cepat balik ke pemiliknya!
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 anim anim-d2 cta-buttons">
                        <a href="{{ route('login') }}" class="btn btn-cta btn-cta-lost">
                            <i class="bi bi-exclamation-triangle-fill"></i> LAPOR HILANG
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-cta btn-cta-found">
                            <i class="bi bi-box-seam-fill"></i> LAPOR TEMUAN
                        </a>
                        <a href="#features" class="btn btn-cta btn-cta-outline">
                            CARA KERJA
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-flex justify-content-center anim anim-d3">
                    <i class="bi bi-radar" style="font-size: 10rem; color: var(--primary); filter: drop-shadow(0 0 40px rgba(61,90,254,0.5));"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Cara Kerja</div>
                <h2 class="section-title">Semudah 1, 2, 3.</h2>
                <p class="section-subtitle mx-auto">Temukan barangmu yang hilang atau bantu orang lain menemukan miliknya.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                        <h5>Foto & Lapor</h5>
                        <p>Kehilangan barang? Atau menemukan sesuatu? Foto dan buat laporan dengan deskripsi detail.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-search"></i>
                        </div>
                        <h5>Cari & Temukan</h5>
                        <p>Cek feed barang temuan. Filter berdasarkan kategori, lokasi, atau cari langsung lewat search bar.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mx-auto">
                            <i class="bi bi-hand-thumbs-up-fill"></i>
                        </div>
                        <h5>Klaim & Ambil</h5>
                        <p>Temukan barangmu? Klik "Ini Barang Saya!", verifikasi kepemilikan, dan ambil barangmu kembali!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Items Preview -->
    <section class="recent-items">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Terbaru</div>
                <h2 class="section-title">Laporan Terbaru</h2>
                <p class="section-subtitle mx-auto">Pantau laporan barang hilang & ditemukan terbaru.</p>
            </div>
            @if(isset($recentItems) && $recentItems->count() > 0)
            <div class="row g-4">
                @foreach($recentItems as $item)
                <div class="col-md-4 col-lg-4">
                    <div class="item-card">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="item-card-img">
                        @else
                            <div class="item-card-img d-flex align-items-center justify-content-center" style="background: #111;">
                                <i class="bi bi-{{ $item->category->icon ?? 'tag' }}" style="font-size: 2.5rem; color: #555;"></i>
                            </div>
                        @endif
                        <div class="item-card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="item-type-badge {{ $item->type === 'lost' ? 'type-lost' : 'type-found' }}">
                                    <i class="bi bi-{{ $item->type === 'lost' ? 'exclamation-triangle' : 'box-seam' }} me-1"></i>
                                    {{ $item->type === 'lost' ? 'HILANG' : 'DITEMUKAN' }}
                                </span>
                                <small class="text-muted">{{ $item->date_occurred->diffForHumans() }}</small>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 1rem;">{{ $item->title }}</h6>
                            <p class="text-muted mb-2" style="font-size: 0.85rem;">{{ Str::limit($item->description, 60) }}</p>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-muted" style="font-size: 0.8rem;"></i>
                                <small class="text-muted">{{ $item->location }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('login') }}" class="btn btn-cta" style="background: var(--primary); color: #fff; padding: 12px 32px;">
                    Login untuk Lihat Semua <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            @else
            <div class="text-center py-5" style="opacity: 0.5;">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3 text-muted">Belum ada laporan. Jadilah yang pertama melaporkan!</p>
                <a href="{{ route('login') }}" class="btn btn-cta mt-2" style="background: var(--primary); color: #fff; padding: 12px 32px;">
                    Login & Buat Laporan <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            @endif
        </div>
    </section>

    <footer class="site-footer text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Lost <span class="accent">&</span> Found — SMK Negeri 1 Purwokerto</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
  </body>
</html>
