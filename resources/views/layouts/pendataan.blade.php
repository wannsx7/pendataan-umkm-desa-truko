<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pendataan UMKM')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #eef5ec;
            --ink: #142018;
            --muted: #5d6f60;
            --leaf: #2a6a38;
            --leaf-dark: #184826;
            --line: #d5e2d3;
            --card: #ffffff;
            --danger: #b42318;
            --ragu: #9a6700;
            --ok: #067647;
            --soft: #f7fbf6;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "DM Sans", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(ellipse 80% 50% at 50% -10%, rgba(42, 106, 56, 0.12), transparent),
                linear-gradient(180deg, #f6faf5 0%, var(--bg) 100%);
            min-height: 100vh;
        }

        a { color: var(--leaf-dark); text-decoration: none; }
        a:hover { text-decoration: underline; }

        .shell {
            width: min(880px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 1.75rem 0 3rem;
        }

        .shell.is-scan {
            width: min(440px, calc(100% - 2rem));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .topnav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .topnav-brand {
            font-family: "Fraunces", serif;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--leaf-dark);
            text-decoration: none;
        }

        .topnav-links {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .nav-link {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--muted);
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            text-decoration: none;
        }

        .nav-link:hover,
        .nav-link.is-active {
            background: #fff;
            color: var(--leaf-dark);
            text-decoration: none;
        }

        .brand {
            font-family: "Fraunces", serif;
            font-size: clamp(2rem, 5vw, 2.75rem);
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin: 0;
            color: var(--leaf-dark);
        }

        .eyebrow {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--leaf);
            margin-bottom: 0.65rem;
        }

        .lead {
            color: var(--muted);
            line-height: 1.6;
            margin: 0.85rem 0 0;
            max-width: 36rem;
            font-size: 1.02rem;
        }

        .scan-page {
            text-align: center;
        }

        .scan-title {
            font-size: clamp(2.2rem, 8vw, 3rem);
        }

        .scan-lead {
            margin-left: auto;
            margin-right: auto;
            max-width: 22rem;
            font-size: 0.98rem;
        }

        .scan-qr {
            margin-top: 1.75rem;
            box-shadow: 0 28px 60px rgba(20, 32, 24, 0.1);
        }

        .scan-hint {
            margin: 0;
            font-weight: 600;
            color: var(--leaf-dark);
            font-size: 1rem;
        }

        .qr-poster {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 1.5rem;
            padding: 1.5rem;
            text-align: center;
        }

        .qr-frame {
            display: grid;
            place-items: center;
            background: var(--soft);
            border-radius: 1.1rem;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }

        .qr-frame svg {
            width: min(280px, 72vw);
            height: auto;
            display: block;
        }

        .qr-poster h2 {
            font-family: "Fraunces", serif;
            font-size: 1.2rem;
            margin: 0 0 0.35rem;
            color: var(--leaf-dark);
        }

        .qr-poster p {
            margin: 0;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.45;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.7rem;
            margin-top: 1.35rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            border: 0;
            border-radius: 999px;
            padding: 0.85rem 1.25rem;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover { text-decoration: none; }

        .btn-primary {
            background: var(--leaf);
            color: #fff;
        }

        .btn-primary:hover { background: var(--leaf-dark); }

        .btn-ghost {
            background: #fff;
            color: var(--ink);
            border: 1px solid var(--line);
        }

        .btn-sm {
            padding: 0.55rem 0.95rem;
            font-size: 0.88rem;
        }

        .panel {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--line);
            border-radius: 1.25rem;
            padding: 1.25rem;
            margin-top: 1.25rem;
            box-shadow: 0 12px 28px rgba(20, 32, 24, 0.04);
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-bottom: 1rem;
        }

        .toolbar form {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            flex: 1;
        }

        .search-input,
        .filter-select {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 0.7rem 1rem;
            font: inherit;
            background: #fff;
            color: var(--ink);
        }

        .search-input { flex: 1; min-width: 180px; }

        .umkm-list { display: grid; gap: 0.85rem; }

        .umkm-item {
            display: grid;
            grid-template-columns: 72px 1fr auto;
            gap: 0.9rem;
            align-items: center;
            padding: 0.9rem;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 1rem;
            text-decoration: none;
            color: inherit;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .umkm-item:hover {
            border-color: var(--leaf);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .umkm-thumb {
            width: 72px;
            height: 72px;
            border-radius: 0.85rem;
            object-fit: cover;
            background: var(--soft);
            display: block;
        }

        .umkm-thumb.placeholder {
            display: grid;
            place-items: center;
            color: var(--leaf);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .umkm-item h3 {
            margin: 0 0 0.2rem;
            font-size: 1.05rem;
            font-family: "Fraunces", serif;
            color: var(--leaf-dark);
        }

        .umkm-meta {
            margin: 0;
            color: var(--muted);
            font-size: 0.86rem;
            line-height: 1.4;
        }

        .detail-hero {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 1.25rem;
            align-items: start;
        }

        .detail-photo {
            width: 160px;
            height: 160px;
            border-radius: 1.1rem;
            object-fit: cover;
            background: var(--soft);
            border: 1px solid var(--line);
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem 1.25rem;
            margin-top: 1.25rem;
        }

        .detail-field dt {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 0.2rem;
        }

        .detail-field dd {
            margin: 0;
            font-weight: 600;
            word-break: break-word;
        }

        .flash {
            background: #dcfae6;
            border: 1px solid #abefc6;
            color: var(--ok);
            border-radius: 0.9rem;
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .field { margin-bottom: 1rem; }

        .hint {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 0.25rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="url"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 0.75rem;
            padding: 0.75rem 0.9rem;
            font: inherit;
            background: #fff;
            color: var(--ink);
        }

        textarea { resize: vertical; min-height: 90px; }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
        }

        .section-title {
            font-family: "Fraunces", serif;
            font-size: 1.15rem;
            margin: 1.5rem 0 0.75rem;
            color: var(--leaf-dark);
        }

        .status-group { display: grid; gap: 0.65rem; }

        .status-option {
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            border: 1px solid var(--line);
            border-radius: 0.9rem;
            padding: 0.85rem;
            background: #fff;
            cursor: pointer;
        }

        .status-option:has(input:checked) {
            border-color: var(--leaf);
            box-shadow: inset 0 0 0 1px var(--leaf);
            background: #f2faf3;
        }

        .status-option input { margin-top: 0.2rem; }
        .status-option strong { display: block; }
        .status-option span { color: var(--muted); font-size: 0.85rem; }

        .check-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin: 0.5rem 0 1rem;
        }

        .alert {
            border-radius: 0.9rem;
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
            background: #fff5f5;
            border: 1px solid #fecdca;
            color: var(--danger);
        }

        .alert ul { margin: 0.35rem 0 0; padding-left: 1.1rem; }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.25rem 0.7rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-ok { background: #dcfae6; color: var(--ok); }
        .badge-ragu { background: #fef0c7; color: var(--ragu); }
        .badge-gray { background: #eff2ef; color: var(--muted); }

        .empty {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--muted);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.35rem;
            margin-top: 1.25rem;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 0.45rem 0.75rem;
            border-radius: 0.55rem;
            border: 1px solid var(--line);
            background: #fff;
            font-size: 0.88rem;
            color: var(--ink);
            text-decoration: none;
        }

        .pagination .active span {
            background: var(--leaf);
            border-color: var(--leaf);
            color: #fff;
        }

        footer {
            margin-top: 2rem;
            text-align: center;
            color: var(--muted);
            font-size: 0.85rem;
        }

        .shell.is-scan footer { margin-top: 1.5rem; }

        @media (max-width: 760px) {
            .grid-2,
            .detail-grid { grid-template-columns: 1fr; }

            .detail-hero {
                grid-template-columns: 1fr;
                justify-items: start;
            }

            .umkm-item {
                grid-template-columns: 64px 1fr;
            }

            .umkm-item .item-actions {
                grid-column: 1 / -1;
            }

            .actions { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
    @stack('head')
</head>
<body>
    @php $isScanHome = request()->routeIs('home'); @endphp
    <main class="shell {{ $isScanHome ? 'is-scan' : '' }}">
        @unless ($isScanHome)
            <nav class="topnav">
                <a class="topnav-brand" href="{{ route('home') }}">Pendataan UMKM</a>
                <div class="topnav-links">
                    <a class="nav-link {{ request()->routeIs('umkm.daftar') ? 'is-active' : '' }}" href="{{ route('umkm.daftar') }}">Daftar UMKM</a>
                    <a class="nav-link {{ request()->routeIs('pendataan.create') ? 'is-active' : '' }}" href="{{ route('pendataan.create') }}">Isi data</a>
                </div>
            </nav>
        @endunless

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')

        <footer>
            @if ($isScanHome)
                Scan QR untuk melihat data UMKM
            @else
                Pendataan UMKM
            @endif
        </footer>
    </main>
</body>
</html>
