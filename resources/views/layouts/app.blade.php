<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lost & Found - @yield('title')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ================================
           DESIGN SYSTEM — Lost & Found
           ================================ */
        :root {
            --primary: #3D5AFE; /* A beautiful blur blue */
            --primary-hover: #324EE6;
            --primary-light: rgba(61, 90, 254, 0.15);
            --primary-subtle: rgba(61, 90, 254, 0.08);
            --accent: #3D5AFE;
            --accent-light: rgba(61, 90, 254, 0.15);
            --lost-color: #FF5252;
            --lost-bg: rgba(255, 82, 82, 0.15);
            --found-color: #00E676;
            --found-bg: rgba(0, 230, 118, 0.15);
            --black: #000000;
            --dark: #0A0A0A;
            --white: #FFFFFF;
            --gray-50: #050505;
            --gray-100: #111111;
            --gray-200: #222222;
            --gray-300: #333333;
            --gray-500: #888888;
            --gray-700: #AAAAAA;
            --radius: 14px;
            --radius-sm: 10px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.04);
            --shadow: 0 4px 16px rgba(0,0,0,0.06);
            --shadow-lg: 0 12px 32px rgba(0,0,0,0.08);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--black);
            min-height: 100vh;
            color: var(--white);
            -webkit-font-smoothing: antialiased;
        }

        /* === NAVBAR === */
        .navbar {
            background: var(--black) !important;
            border-bottom: none;
            padding: 14px 0;
            box-shadow: none;
        }

        .navbar-brand {
            color: var(--white) !important;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand .brand-accent {
            color: var(--accent);
        }

        .nav-link-custom {
            color: rgba(255,255,255,0.7) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 6px 14px !important;
            border-radius: 8px;
            transition: var(--transition);
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--white) !important;
            background: rgba(255,255,255,0.1);
        }

        /* === CARDS === */
        .card {
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            background: var(--dark);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        /* === BUTTONS === */
        .btn {
            border-radius: var(--radius-sm);
            font-weight: 600;
            padding: 0.65rem 1.4rem;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            color: var(--white);
            box-shadow: 0 2px 8px rgba(61, 90, 254, 0.25);
        }
        
        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(61, 90, 254, 0.35);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        .btn-lost {
            background: var(--lost-color);
            border: none;
            color: var(--white);
        }

        .btn-lost:hover {
            background: #D32F2F;
            color: var(--white);
        }

        .btn-found {
            background: var(--found-color);
            border: none;
            color: var(--white);
        }

        .btn-found:hover {
            background: #00C853;
            color: var(--white);
        }

        /* === TYPE BADGES === */
        .badge-lost {
            background: var(--lost-bg);
            color: var(--lost-color);
            font-weight: 700;
        }

        .badge-found {
            background: var(--found-bg);
            color: var(--found-color);
            font-weight: 700;
        }

        /* === FORMS === */
        .form-control, .form-select {
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--gray-200);
            padding: 0.75rem 1rem;
            background-color: var(--dark);
            color: var(--white);
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--gray-100);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-subtle);
        }

        /* === BADGES === */
        .badge {
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* === TABLE === */
        .table {
            --bs-table-hover-bg: var(--primary-subtle);
        }

        .table thead {
            background-color: var(--gray-50);
            color: var(--gray-500);
        }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--gray-100); }
        ::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 3px; }

        /* === ANIMATIONS === */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.5s ease-out both;
        }

        .animate-in-delay-1 { animation-delay: 0.1s; }
        .animate-in-delay-2 { animation-delay: 0.2s; }
        .animate-in-delay-3 { animation-delay: 0.3s; }

        /* === FOOTER === */
        .site-footer {
            background: var(--black);
            color: var(--gray-500);
            padding: 24px 0;
            margin-top: 80px;
            font-size: 0.85rem;
        }

        .site-footer a {
            color: var(--accent);
            text-decoration: none;
        }

        /* === PAGE STYLES === */
        @yield('styles')
    </style>
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span style="display: inline-block; width: 12px; height: 12px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 12px var(--primary), 0 0 24px rgba(61,90,254,0.3); margin-right: 6px;"></span>
            Lost <span class="brand-accent" style="margin-left: 2px;">& Found</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center gap-1">
            @auth
              @if(Auth::user()->role === 'user')
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" class="nav-link nav-link-custom {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.feed') }}" class="nav-link nav-link-custom {{ request()->routeIs('user.feed') ? 'active' : '' }}">
                        <i class="bi bi-search me-1"></i> Feed
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.items.index') }}" class="nav-link nav-link-custom {{ request()->routeIs('user.items.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-1"></i> Item Saya
                    </a>
                </li>
              @endif
              <li class="nav-item ms-2 me-2">
                <span class="text-white small" style="opacity: 0.7;">{{ Auth::user()->name }}</span>
                <span class="badge ms-1 px-2 py-1" style="background: var(--primary); font-size: 0.65rem; border-radius: 6px;">{{ strtoupper(Auth::user()->role) }}</span>
              </li>
              <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm px-3" style="background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; font-weight: 500; font-size: 0.8rem;">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
              </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <!-- Spacer -->
    <div style="height: 80px;"></div>

    <div class="container animate-in" style="padding-bottom: 40px;">
        @yield('content')
    </div>

    <footer class="site-footer">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Lost & Found — SMK Negeri 1 Purwokerto</p>
        </div>
    </footer>

    <!-- Script for SweetAlert Toast -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}'
            });
        @endif
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
