<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tentang — StudioMap Medan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --blue: #3674B5;
            --blue-md: #578FCA;
            --blue-lt: #A1E3F9;
            --mint: #D1F8EF;
            --bg: #F4F8FD;
            --surface: #fff;
            --border: #E2EDF8;
            --text: #0D1B2A;
            --muted: #7A92A9;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            height: 58px;
            display: flex;
            align-items: center;
        }

        .nav-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 28px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .nav-logo-dot {
            width: 8px;
            height: 8px;
            background: var(--blue);
            border-radius: 50%;
        }

        .nav-links a {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all .15s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-cta {
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: var(--blue);
            padding: 7px 16px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: 8px;
        }

        .nav-cta:hover {
            background: var(--blue-md);
            color: #fff;
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* PAGE HEADER */
        .page-header {
            padding: 60px 0 52px;
        }

        .ph-kicker {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--blue);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ph-kicker::before {
            content: '';
            width: 18px;
            height: 2px;
            background: var(--blue);
            display: inline-block;
        }

        .page-header h1 {
            font-size: 2.6rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text);
            margin-bottom: 14px;
        }

        .page-header p {
            font-size: 0.95rem;
            color: var(--muted);
            max-width: 520px;
            line-height: 1.7;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 28px;
            padding-bottom: 72px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 26px;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .card-title i {
            color: var(--blue);
            width: 14px;
            text-align: center;
        }

        .card p {
            font-size: 0.85rem;
            color: var(--muted);
            line-height: 1.75;
            margin-bottom: 10px;
        }

        .card p:last-child {
            margin-bottom: 0;
        }

        .card strong {
            color: var(--text);
        }

        .card ul {
            padding-left: 18px;
            font-size: 0.85rem;
            color: var(--muted);
            line-height: 1.9;
        }

        /* TECH STACK */
        .tech-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .tech-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: var(--bg);
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .tech-item-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tech-icon {
            width: 30px;
            height: 30px;
            background: rgba(54, 116, 181, 0.08);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: var(--blue);
        }

        .tech-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
        }

        .tech-desc {
            font-size: 0.7rem;
            color: var(--muted);
        }

        .tech-badge {
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--blue);
            background: rgba(54, 116, 181, 0.08);
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* FEATURE GRID */
        .feat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 4px;
        }

        .feat-item {
            padding: 14px;
            background: var(--bg);
            border-radius: 9px;
            border: 1px solid var(--border);
        }

        .feat-item i {
            color: var(--blue);
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
        }

        .feat-item p {
            font-size: 0.78rem;
            color: var(--text);
            font-weight: 600;
            margin: 0 0 2px;
        }

        .feat-item span {
            font-size: 0.72rem;
            color: var(--muted);
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 28px 0;
            margin: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        footer p {
            font-size: 0.78rem;
            color: var(--muted);
        }

        footer nav a {
            font-size: 0.78rem;
            color: var(--muted);
            text-decoration: none;
            margin-left: 20px;
        }

        footer nav a:hover {
            color: var(--blue);
        }
    </style>
</head>

<body>

    <header class="nav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                <div class="nav-logo-dot"></div>StudioMap Medan
            </a>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/about">Tentang</a>
                <a href="/map">Peta</a>
                <a href="/login" class="nav-cta"><i class="fa-solid fa-lock" style="font-size:0.72rem"></i>Admin</a>
            </div>
        </div>
    </header>

    <div class="wrap">
        <div class="page-header">
            <div class="ph-kicker">Informasi Platform</div>
            <h1>Tentang StudioMap</h1>
            <p>Platform direktori photo studio berbasis peta untuk mempermudah pencarian studio foto di Kota Medan.</p>
        </div>

        <div class="content-grid">
            <div>
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-bullseye"></i>Tentang Platform</div>
                    <p><strong>StudioMap Medan</strong> adalah Sistem Informasi Geografis (SIG) yang dirancang untuk membantu masyarakat menemukan photo studio terbaik di Kota Medan melalui peta interaktif.</p>
                    <p>Pengguna dapat menelusuri lokasi studio, membandingkan harga, jam operasional, dan rating — semua dalam satu platform yang terintegrasi.</p>
                </div>

                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-bolt"></i>Fitur Platform</div>
                    <div class="feat-grid">
                        <div class="feat-item">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <p>Peta Interaktif</p>
                            <span>Visualisasi lokasi studio berbasis Leaflet.js</span>
                        </div>
                        <div class="feat-item">
                            <i class="fa-solid fa-sliders"></i>
                            <p>Filter Cerdas</p>
                            <span>Filter harga, jam buka, dan rating</span>
                        </div>
                        <div class="feat-item">
                            <i class="fa-solid fa-shield-halved"></i>
                            <p>Panel Admin</p>
                            <span>CRUD data studio dengan autentikasi</span>
                        </div>
                        <div class="feat-item">
                            <i class="fa-solid fa-image"></i>
                            <p>Upload Foto</p>
                            <span>Manajemen gambar studio langsung</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-layer-group"></i>Tech Stack</div>
                    <div class="tech-list">
                        <div class="tech-item">
                            <div class="tech-item-left">
                                <div class="tech-icon"><i class="fa-brands fa-php"></i></div>
                                <div>
                                    <div class="tech-name">CodeIgniter 4</div>
                                    <div class="tech-desc">Backend Framework</div>
                                </div>
                            </div>
                            <div class="tech-badge">PHP</div>
                        </div>
                        <div class="tech-item">
                            <div class="tech-item-left">
                                <div class="tech-icon"><i class="fa-solid fa-database"></i></div>
                                <div>
                                    <div class="tech-name">PostgreSQL</div>
                                    <div class="tech-desc">Database</div>
                                </div>
                            </div>
                            <div class="tech-badge">SQL</div>
                        </div>
                        <div class="tech-item">
                            <div class="tech-item-left">
                                <div class="tech-icon"><i class="fa-solid fa-map"></i></div>
                                <div>
                                    <div class="tech-name">Leaflet.js</div>
                                    <div class="tech-desc">Peta Interaktif</div>
                                </div>
                            </div>
                            <div class="tech-badge">JS</div>
                        </div>
                        <div class="tech-item">
                            <div class="tech-item-left">
                                <div class="tech-icon"><i class="fa-brands fa-bootstrap"></i></div>
                                <div>
                                    <div class="tech-name">Bootstrap 5</div>
                                    <div class="tech-desc">UI Framework</div>
                                </div>
                            </div>
                            <div class="tech-badge">CSS</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-users"></i>Pengguna</div>
                    <ul>
                        <li><strong>Pengunjung</strong> — Melihat & mencari studio tanpa perlu login</li>
                        <li style="margin-top:8px"><strong>Admin</strong> — Mengelola data studio melalui panel khusus</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="wrap">
        <footer>
            <p>© 2024 StudioMap Medan</p>
            <nav><a href="/">Beranda</a><a href="/about">Tentang</a><a href="/map">Peta</a></nav>
        </footer>
    </div>
</body>

</html>