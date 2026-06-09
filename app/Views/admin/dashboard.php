<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard — Admin StudioMap</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* paste CSS admin base di atas */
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

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background: #0D1B2A;
            display: flex;
            flex-direction: column;
            z-index: 50;
        }

        .sb-logo {
            padding: 20px 20px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.88rem;
            font-weight: 800;
            color: #fff;
        }

        .sb-logo-dot {
            width: 7px;
            height: 7px;
            background: var(--blue-lt);
            border-radius: 50%;
        }

        .sb-nav {
            flex: 1;
            padding: 12px 10px;
        }

        .sb-nav a {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: all .15s;
            margin-bottom: 2px;
        }

        .sb-nav a i {
            width: 14px;
            text-align: center;
            font-size: 0.78rem;
        }

        .sb-nav a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
        }

        .sb-nav a.active {
            color: #fff;
            background: rgba(54, 116, 181, 0.3);
        }

        .sb-nav a.active i {
            color: var(--blue-lt);
        }

        .sb-nav hr {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            margin: 8px 0;
        }

        .sb-user {
            padding: 14px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sb-user-name {
            font-size: 0.8rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.8);
        }

        .sb-user-role {
            font-size: 0.68rem;
            color: rgba(255, 255, 255, 0.3);
            margin-top: 1px;
        }

        .main {
            margin-left: 220px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left h1 {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--text);
        }

        .topbar-left p {
            font-size: 0.72rem;
            color: var(--muted);
        }

        .content {
            padding: 24px 28px;
        }

        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
        }

        .sc-label {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sc-label i {
            color: var(--blue);
        }

        .sc-num {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text);
        }

        .sc-sub {
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 3px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .panel-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-title i {
            color: var(--blue);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
        }

        thead th {
            padding: 10px 16px;
            text-align: left;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .1s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFCFF;
        }

        tbody td {
            padding: 11px 16px;
            color: var(--text);
            vertical-align: middle;
        }

        .td-name {
            font-weight: 600;
            font-size: 0.82rem;
        }

        .td-muted {
            color: var(--muted);
            font-size: 0.74rem;
        }

        .badge-rating {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: rgba(54, 116, 181, 0.08);
            color: var(--blue);
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-dot"></div>StudioMap
        </div>
        <div class="sb-nav">
            <a href="/admin" class="active"><i class="fa-solid fa-house"></i>Dashboard</a>
            <a href="/admin/studios"><i class="fa-solid fa-building"></i>Data Studio</a>
            <hr>
            <a href="/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i>Lihat Website</a>
            <a href="/logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a>
        </div>
        <div class="sb-user">
            <div class="sb-user-name"><?= session()->get('username') ?></div>
            <div class="sb-user-role">Administrator</div>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <div class="topbar-left">
                <h1>Dashboard</h1>
                <p>Selamat datang, <?= session()->get('username') ?></p>
            </div>
        </div>

        <div class="content">
            <div class="stat-row">
                <div class="stat-card">
                    <div class="sc-label"><i class="fa-solid fa-building"></i>Total Studio</div>
                    <div class="sc-num"><?= $total ?></div>
                    <div class="sc-sub">Studio terdaftar</div>
                </div>
                <div class="stat-card">
                    <div class="sc-label"><i class="fa-solid fa-star"></i>Avg Rating</div>
                    <div class="sc-num">
                        <?= count($studios) ? number_format(array_sum(array_column($studios, 'rating')) / count($studios), 1) : '—' ?>
                    </div>
                    <div class="sc-sub">Rata-rata penilaian</div>
                </div>
                <div class="stat-card">
                    <div class="sc-label"><i class="fa-solid fa-tag"></i>Harga Terendah</div>
                    <div class="sc-num">
                        <?= count($studios) ? 'Rp ' . number_format(min(array_column($studios, 'harga')) / 1000, 0) . 'k' : '—' ?>
                    </div>
                    <div class="sc-sub">Per sesi</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title"><i class="fa-solid fa-clock-rotate-left"></i>Studio Terdaftar</div>
                    <a href="/admin/studios" style="font-size:0.75rem;color:var(--blue);text-decoration:none;font-weight:600">Lihat semua →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Studio</th>
                            <th>Alamat</th>
                            <th>Jam Buka</th>
                            <th>Harga</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($studios, 0, 6) as $s): ?>
                            <tr>
                                <td>
                                    <div class="td-name"><?= $s['nama'] ?></div>
                                </td>
                                <td>
                                    <div class="td-muted"><?= $s['alamat'] ?></div>
                                </td>
                                <td>
                                    <div class="td-muted"><?= $s['jam_buka'] ?></div>
                                </td>
                                <td style="color:var(--blue);font-weight:700;font-size:0.8rem">Rp <?= number_format($s['harga'], 0, ',', '.') ?></td>
                                <td><span class="badge-rating"><i class="fa-solid fa-star" style="font-size:0.55rem;color:#F59E0B"></i><?= $s['rating'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>