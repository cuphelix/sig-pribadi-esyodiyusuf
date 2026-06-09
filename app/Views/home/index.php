<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>StudioMap Medan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --blue: #3674B5;
            --blue-md: #578FCA;
            --blue-lt: #A1E3F9;
            --mint: #D1F8EF;
            --bg: #F4F8FD;
            --surface: #FFFFFF;
            --border: #E2EDF8;
            --text: #0D1B2A;
            --muted: #7A92A9;
            --radius: 12px;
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

        /* ── NAV ── */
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
            letter-spacing: -0.3px;
        }

        .nav-logo-dot {
            width: 8px;
            height: 8px;
            background: var(--blue);
            border-radius: 50%;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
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
            background: var(--bg);
        }

        .nav-links a.active {
            color: var(--blue);
        }

        .nav-cta {
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: var(--blue);
            padding: 7px 16px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: 8px;
            transition: background .15s;
        }

        .nav-cta:hover {
            background: var(--blue-md);
            color: #fff;
        }

        /* ── HERO ── */
        .hero {
            max-width: 1180px;
            margin: 0 auto;
            padding: 72px 28px 64px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 60px;
            align-items: center;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--blue);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            background: rgba(54, 116, 181, 0.07);
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .hero-eyebrow span {
            width: 6px;
            height: 6px;
            background: var(--blue);
            border-radius: 50%;
            display: inline-block;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -1.5px;
            color: var(--text);
            margin-bottom: 18px;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--blue);
        }

        .hero-sub {
            font-size: 0.95rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 420px;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 11px 22px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: background .15s, transform .15s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: var(--blue-md);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-ghost {
            background: transparent;
            color: var(--blue);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 11px 22px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1.5px solid var(--border);
            transition: all .15s;
        }

        .btn-ghost:hover {
            border-color: var(--blue-md);
            background: rgba(54, 116, 181, 0.04);
            color: var(--blue);
        }

        /* HERO PANEL */
        .hero-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 24px rgba(54, 116, 181, 0.06);
        }

        .hero-panel-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 16px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .stat-cell {
            background: var(--surface);
            padding: 16px;
        }

        .stat-cell-num {
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text);
        }

        .stat-cell-label {
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .hero-panel-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .hpl-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            background: var(--bg);
            border-radius: 8px;
        }

        .hpl-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text);
        }

        .hpl-meta {
            font-size: 0.72rem;
            color: var(--muted);
        }

        .hpl-price {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--blue);
        }

        /* ── DIVIDER ── */
        .section-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 28px 72px;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .section-header-left {}

        .section-kicker {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--blue);
            margin-bottom: 6px;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .section-count {
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* ── STUDIO GRID ── */
        .studio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .s-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: box-shadow .2s, transform .2s;
        }

        .s-card:hover {
            box-shadow: 0 8px 32px rgba(54, 116, 181, 0.1);
            transform: translateY(-2px);
        }

        .s-card-img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .s-card-no-img {
            width: 100%;
            height: 190px;
            background: linear-gradient(135deg, #EAF4FD, #D1F8EF);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .s-card-no-img i {
            font-size: 2rem;
            color: var(--blue-md);
        }

        .s-card-body {
            padding: 16px;
        }

        .s-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .s-card-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.3;
        }

        .s-card-rating {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--blue);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .s-card-addr {
            font-size: 0.76rem;
            color: var(--muted);
            display: flex;
            align-items: flex-start;
            gap: 5px;
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .s-card-addr i {
            margin-top: 2px;
            color: var(--blue-md);
            flex-shrink: 0;
            font-size: 0.7rem;
        }

        .s-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .s-card-price {
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--blue);
        }

        .s-card-price sub {
            font-size: 0.65rem;
            font-weight: 400;
            color: var(--muted);
        }

        .s-card-jam {
            font-size: 0.72rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .s-card-jam i {
            color: var(--blue-md);
            font-size: 0.68rem;
        }

        /* ── CTA BANNER ── */
        .cta-wrap {
            background: var(--blue);
            border-radius: 18px;
            padding: 48px 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            margin: 0 28px 72px;
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-text h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .cta-text p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .btn-cta-white {
            background: #fff;
            color: var(--blue);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            transition: background .15s;
        }

        .btn-cta-white:hover {
            background: var(--mint);
            color: var(--blue);
        }

        /* ── FOOTER ── */
        footer {
            border-top: 1px solid var(--border);
            padding: 28px 28px;
            max-width: 1180px;
            margin: 0 auto;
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
            transition: color .15s;
        }

        footer nav a:hover {
            color: var(--blue);
        }
    </style>
</head>

<body>

    <!-- NAV -->
    <header class="nav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                <div class="nav-logo-dot"></div>
                StudioMap Medan
            </a>
            <div class="nav-links">
                <a href="/" class="active">Beranda</a>
                <a href="/about">Tentang</a>
                <a href="/map">Peta</a>
                <a href="/login" class="nav-cta">
                    <i class="fa-solid fa-lock" style="font-size:0.72rem"></i> Admin
                </a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section>
        <div class="hero">
            <div class="hero-left">
                <div class="hero-eyebrow"><span></span>Sistem Informasi Geografis</div>
                <h1>Direktori<br>Studio Foto<br><em>Kota Medan</em></h1>
                <p class="hero-sub">Temukan photo studio terbaik di Medan lengkap dengan lokasi peta interaktif, harga, jam operasional, dan rating pengguna.</p>
                <div class="hero-actions">
                    <a href="/map" class="btn-primary">
                        <i class="fa-solid fa-map-location-dot" style="font-size:0.8rem"></i> Buka Peta
                    </a>
                    <a href="#studios" class="btn-ghost">
                        Lihat Studio <i class="fa-solid fa-arrow-down" style="font-size:0.72rem"></i>
                    </a>
                </div>
            </div>

            <div class="hero-panel">
                <div class="hero-panel-title">Statistik Platform</div>
                <div class="stat-grid">
                    <div class="stat-cell">
                        <div class="stat-cell-num"><?= count($studios) ?></div>
                        <div class="stat-cell-label">Studio Terdaftar</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-cell-num">
                            <?php
                            $avg = count($studios) ? number_format(array_sum(array_column($studios, 'rating')) / count($studios), 1) : '—';
                            echo $avg;
                            ?>
                        </div>
                        <div class="stat-cell-label">Rata-rata Rating</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-cell-num">
                            <?php
                            $min = count($studios) ? 'Rp' . number_format(min(array_column($studios, 'harga')) / 1000, 0) . 'k' : '—';
                            echo $min;
                            ?>
                        </div>
                        <div class="stat-cell-label">Harga Terendah</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-cell-num">Free</div>
                        <div class="stat-cell-label">Akses Informasi</div>
                    </div>
                </div>

                <div class="hero-panel-title" style="margin-top:16px">Studio Teratas</div>
                <div class="hero-panel-list">
                    <?php
                    $top = $studios;
                    usort($top, fn($a, $b) => $b['rating'] <=> $a['rating']);
                    foreach (array_slice($top, 0, 3) as $s):
                    ?>
                        <div class="hpl-item">
                            <div>
                                <div class="hpl-name"><?= $s['nama'] ?></div>
                                <div class="hpl-meta"><i class="fa-solid fa-star" style="color:#f59e0b;font-size:0.65rem"></i> <?= $s['rating'] ?> · <?= $s['jam_buka'] ?></div>
                            </div>
                            <div class="hpl-price">Rp<?= number_format($s['harga'] / 1000, 0) ?>k</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- STUDIO LIST -->
    <section id="studios" class="section-wrap">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-kicker">Direktori</div>
                <div class="section-title">Semua Photo Studio</div>
            </div>
            <div class="section-count"><?= count($studios) ?> studio terdaftar</div>
        </div>

        <div class="studio-grid">
            <?php foreach ($studios as $s): ?>
                <div class="s-card">
                    <?php if ($s['gambar']): ?>
                        <img class="s-card-img" src="/uploads/studios/<?= $s['gambar'] ?>" alt="<?= $s['nama'] ?>">
                    <?php else: ?>
                        <div class="s-card-no-img"><i class="fa-regular fa-image"></i></div>
                    <?php endif; ?>
                    <div class="s-card-body">
                        <div class="s-card-top">
                            <div class="s-card-name"><?= $s['nama'] ?></div>
                            <div class="s-card-rating">
                                <i class="fa-solid fa-star" style="font-size:0.6rem"></i><?= $s['rating'] ?>
                            </div>
                        </div>
                        <div class="s-card-addr">
                            <i class="fa-solid fa-location-dot"></i><?= $s['alamat'] ?>
                        </div>
                        <div class="s-card-footer">
                            <div class="s-card-price">Rp <?= number_format($s['harga'], 0, ',', '.') ?><sub>/sesi</sub></div>
                            <div class="s-card-jam"><i class="fa-regular fa-clock"></i><?= $s['jam_buka'] ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CTA -->
    <div class="cta-wrap">
        <div class="cta-text">
            <h2>Cari studio lewat peta interaktif</h2>
            <p>Filter berdasarkan harga, jam buka, dan rating — langsung di peta.</p>
        </div>
        <a href="/map" class="btn-cta-white">
            <i class="fa-solid fa-map-location-dot" style="font-size:0.82rem"></i>Buka Peta
        </a>
    </div>

    <footer>
        <p>© 2024 StudioMap Medan</p>
        <nav>
            <a href="/">Beranda</a>
            <a href="/about">Tentang</a>
            <a href="/map">Peta</a>
        </nav>
    </footer>

</body>

</html>