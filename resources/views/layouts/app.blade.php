<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK Vendor ATK</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }
        body {
            background: #f4f6f9;
        }
        /* wrapper untuk sticky footer */
        .page-wrapper {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
        }
        .navbar-brand {
            font-weight: 700;
        }
        .nav-link.active,
        .nav-link:hover {
            color: #ffc107 !important;
        }
        footer {
            background: #fff;
            border-top: 1px solid #ddd;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    {{-- HEADER --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="{{ route('hasil') }}">
                <i class="bi bi-diagram-3-fill me-2"></i> SPK Vendor ATK
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}"
                           href="{{ route('kriteria.index') }}">
                            <i class="bi bi-list-check me-1"></i> Kriteria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('alternatif.*') ? 'active' : '' }}"
                           href="{{ route('alternatif.index') }}">
                            <i class="bi bi-building me-1"></i> Alternatif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}"
                           href="{{ route('nilai.index') }}">
                            <i class="bi bi-pencil-square me-1"></i> Nilai
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('spk.saw') ? 'active' : '' }}"
                            href="{{ route('spk.saw') }}">
                            <i class="bi bi-bar-chart-steps me-1"></i> Normalisasi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('hasil') ? 'active' : '' }}"
                           href="{{ route('hasil') }}">
                            <i class="bi bi-trophy-fill me-1"></i> Hasil
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- CONTENT (ADA JARAK DARI HEADER) --}}
    <main class="container mt-4 mb-5">
        @yield('content')
    </main>

    {{-- FOOTER (NEMPEL BAWAH) --}}
    <footer class="py-3 text-center">
        Sistem Pendukung Keputusan Pemilihan Vendor ATK<br>
        <strong>Metode SAW</strong> © {{ date('Y') }}
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
