<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Studio — Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
        }

        .main {
            margin-left: 220px;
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
        }

        .topbar-left p {
            font-size: 0.72rem;
            color: var(--muted);
        }

        .content {
            padding: 24px 28px;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: background .15s;
        }

        .btn-primary:hover {
            background: var(--blue-md);
            color: #fff;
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
            vertical-align: middle;
        }

        .td-img {
            width: 46px;
            height: 34px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .td-noimg {
            width: 46px;
            height: 34px;
            background: var(--bg);
            border-radius: 6px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .td-noimg i {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .td-name {
            font-weight: 600;
            font-size: 0.82rem;
        }

        .td-muted {
            color: var(--muted);
            font-size: 0.74rem;
            max-width: 180px;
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

        .act-edit {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            text-decoration: none;
            background: rgba(54, 116, 181, 0.07);
            color: var(--blue);
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all .15s;
            margin-right: 4px;
        }

        .act-edit:hover {
            background: rgba(54, 116, 181, 0.15);
        }

        .act-del {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            text-decoration: none;
            background: #FFF5F5;
            color: #DC2626;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all .15s;
        }

        .act-del:hover {
            background: #FEE2E2;
        }

        .alert-ok {
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #15803D;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 0.8rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-dot"></div>StudioMap
        </div>
        <div class="sb-nav">
            <a href="/admin"><i class="fa-solid fa-house"></i>Dashboard</a>
            <a href="/admin/studios" class="active"><i class="fa-solid fa-building"></i>Data Studio</a>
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
                <h1>Data Studio</h1>
                <p>Kelola semua photo studio</p>
            </div>
            <a href="/admin/studios/create" class="btn-primary">
                <i class="fa-solid fa-plus" style="font-size:0.72rem"></i>Tambah Studio
            </a>
        </div>

        <div class="content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-ok"><i class="fa-solid fa-circle-check"></i><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title"><i class="fa-solid fa-table-list"></i>Daftar Studio</div>
                    <span style="font-size:0.72rem;color:var(--muted)"><?= count($studios) ?> studio</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Studio</th>
                            <th>Alamat</th>
                            <th>Harga</th>
                            <th>Jam Buka</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($studios as $s): ?>
                            <tr>
                                <td>
                                    <?php if ($s['gambar']): ?>
                                        <img class="td-img" src="/uploads/studios/<?= $s['gambar'] ?>">
                                    <?php else: ?>
                                        <div class="td-noimg"><i class="fa-regular fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="td-name"><?= $s['nama'] ?></div>
                                </td>
                                <td>
                                    <div class="td-muted"><?= $s['alamat'] ?></div>
                                </td>
                                <td style="font-weight:700;color:var(--blue);font-size:0.8rem">Rp <?= number_format($s['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <div class="td-muted"><?= $s['jam_buka'] ?></div>
                                </td>
                                <td><span class="badge-rating"><i class="fa-solid fa-star" style="font-size:0.55rem;color:#F59E0B"></i><?= $s['rating'] ?></span></td>
                                <td>
                                    <a href="/admin/studios/edit/<?= $s['id'] ?>" class="act-edit"><i class="fa-solid fa-pen" style="font-size:0.65rem"></i>Edit</a>
                                    <a href="/admin/studios/delete/<?= $s['id'] ?>" class="act-del" onclick="return confirm('Hapus studio ini?')"><i class="fa-solid fa-trash" style="font-size:0.65rem"></i>Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>