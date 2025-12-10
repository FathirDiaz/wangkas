<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('school-bg.jpg') }}') center/cover no-repeat fixed;
            background-attachment: fixed;
        }

        /* Overlay gelap di seluruh halaman agar teks tidak hilang */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
        }
        .hero {
            position: relative;
            
            min-height: 55vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-bottom: 10px;
        }

        .hero > * {
            position: relative;
            z-index: 2;
        }

        .typing {
            margin-top: 40px;
            font-size: 2rem;
            font-weight: 700;
            border-right: 3px solid white;
            white-space: nowrap;
            overflow: hidden;
            width: 0;
            display: inline-block;
            animation: typing 4s steps(52) forwards, blink .8s infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 52ch; }
        }

        @keyframes blink {
            0%, 100% { border-color: transparent; }
            50% { border-color: white; }
        }

        .hero-logo {
            width: 160px;
            filter: drop-shadow(0 0 5px black);
            margin-bottom: 15px;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #D34E4E; /* warna bg-primary */
            padding-top: 20px;
            color: white;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #e8e8e8;
            font-size: 1.05rem;
            padding: 10px 20px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar-brand {
            font-size: 1.4rem;
            font-weight: bold;
            padding: 0 20px;
            display: block;
            margin-bottom: 20px;
            color: white !important; /* ← PERBAIKAN */
        }


        .content {
            margin-left: 240px; /* agar tidak ketutup sidebar */
        }


        .btn-primary {
            background-color: #D34E4E !important;
            border-color: #D34E4E !important;
        }

        .btn-primary:hover {
            background-color: #b84343 !important; /* versi sedikit lebih gelap saat hover */
            border-color: #b84343 !important;
        }

        .bg-primary {
            background-color: #CE7E5A !important;
        }


    </style>
</head>

<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <a class="sidebar-brand" href="/">SMA Negeri 9</a>

    <nav class="nav flex-column">
        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Beranda</a>
        <a class="nav-link {{ request()->is('biodata') ? 'active' : '' }}" href="/biodata">Biodata</a>
        <a class="nav-link {{ request()->is('sejarah') ? 'active' : '' }}" href="/sejarah">Sejarah</a>
        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="/contact">Kontak</a>

        <hr class="bg-light mx-3">

        <a href="/login" class="btn btn-light btn-sm mx-3">Login</a>
    </nav>
</div>


    {{-- HERO --}}
    <section class="hero content">
        <img src="{{ asset('logo-sekolah.png') }}" class="hero-logo" alt="Logo Sekolah">
        <div class="typing">Selamat Datang di Website Resmi SMA Negeri 9 Kota Bogor</div>
    </section>

    {{-- KONTEN --}}
    <main class="bg-transparent mt-n5 content">
        {{ $slot }}
    </main>

    <footer class="bg-primary text-light text-center py-3 mt-5 content">
        <small>© {{ date('Y') }} SMA Negeri 9 Kota Bogor — Semua Hak Dilindungi</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
