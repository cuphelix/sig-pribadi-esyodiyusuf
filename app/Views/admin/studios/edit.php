<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Studio — Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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

        .btn-ghost {
            background: var(--bg);
            color: var(--muted);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .15s;
        }

        .btn-ghost:hover {
            border-color: var(--blue-md);
            color: var(--blue);
        }

        .content {
            padding: 24px 28px;
            width: 100%;
        }

        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 26px;
            width: 100%;
            max-width: none;
        }

        .fs-title {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--blue);
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
            margin-bottom: 16px;
            margin-top: 24px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .fs-title:first-child {
            margin-top: 0;
        }

        .fgrid {
            display: grid;
            gap: 14px;
        }

        .fgrid.c2 {
            grid-template-columns: 1fr 1fr;
        }

        .fgrid.c3 {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .field label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .field input,
        .field select {
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.84rem;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border .15s;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--blue);
        }

        .field-hint {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .field-hint i {
            color: var(--blue-md);
        }

        .map-label {
            font-size: 0.68rem;
            color: var(--muted);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .map-label i {
            color: var(--blue-md);
        }

        #pickMap {
            height: 350px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
        }

        .preview-img {
            width: 180px;
            margin-top: 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            object-fit: cover;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            margin-top: 24px;
        }

        .btn-save {
            background: var(--blue);
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: background .15s;
        }

        .btn-save:hover {
            background: var(--blue-md);
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-dot"></div>
            StudioMap
        </div>

        <div class="sb-nav">
            <a href="/admin">
                <i class="fa-solid fa-house"></i>Dashboard
            </a>

            <a href="/admin/studios" class="active">
                <i class="fa-solid fa-building"></i>Data Studio
            </a>

            <hr>

            <a href="/" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>Lihat Website
            </a>

            <a href="/logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>Logout
            </a>
        </div>

        <div class="sb-user">
            <div class="sb-user-name"><?= session()->get('username') ?></div>
            <div class="sb-user-role">Administrator</div>
        </div>
    </div>

    <div class="main">

        <div class="topbar">
            <div class="topbar-left">
                <h1>Edit Studio</h1>
                <p>Perbarui data studio</p>
            </div>

            <a href="/admin/studios" class="btn-ghost">
                <i class="fa-solid fa-arrow-left" style="font-size:0.72rem"></i>
                Kembali
            </a>
        </div>

        <div class="content">

            <div class="form-card">

                <form action="/admin/studios/update/<?= $studio['id'] ?>" method="post" enctype="multipart/form-data">

                    <?= csrf_field() ?>

                    <div class="fs-title">
                        <i class="fa-solid fa-circle-info"></i>
                        Informasi Studio
                    </div>

                    <div class="fgrid c2" style="margin-bottom:14px">

                        <div class="field">
                            <label>Nama Studio</label>
                            <input type="text" name="nama"
                                value="<?= $studio['nama'] ?>" required>
                        </div>

                        <div class="field">
                            <label>Alamat</label>
                            <input type="text" name="alamat"
                                value="<?= $studio['alamat'] ?>" required>
                        </div>

                    </div>

                    <div class="fgrid c3">

                        <div class="field">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga"
                                value="<?= $studio['harga'] ?>" required>
                        </div>

                        <div class="field">
                            <label>Jam Buka</label>
                            <input type="text" name="jam_buka"
                                value="<?= $studio['jam_buka'] ?>" required>
                        </div>

                        <div class="field">
                            <label>Rating (0–5)</label>
                            <input type="number" name="rating"
                                step="0.1"
                                min="0"
                                max="5"
                                value="<?= $studio['rating'] ?>" required>
                        </div>

                    </div>

                    <div class="fs-title" style="margin-top:22px">
                        <i class="fa-solid fa-map-pin"></i>
                        Lokasi
                    </div>

                    <div class="fgrid c2" style="margin-bottom:12px">

                        <div class="field">
                            <label>Latitude</label>
                            <input type="text"
                                name="latitude"
                                id="lat"
                                value="<?= $studio['latitude'] ?>"
                                required>
                        </div>

                        <div class="field">
                            <label>Longitude</label>
                            <input type="text"
                                name="longitude"
                                id="lng"
                                value="<?= $studio['longitude'] ?>"
                                required>
                        </div>

                    </div>

                    <div class="map-label">
                        <i class="fa-solid fa-hand-pointer"></i>
                        Klik pada peta untuk menentukan koordinat
                    </div>

                    <div id="pickMap"></div>

                    <div class="fs-title" style="margin-top:22px">
                        <i class="fa-solid fa-image"></i>
                        Foto Studio
                    </div>

                    <div style="max-width:340px">

                        <div class="field">

                            <label>Upload Foto Baru</label>

                            <input type="file" name="gambar" accept="image/*">

                            <div class="field-hint">
                                <i class="fa-solid fa-circle-info"></i>
                                JPG / PNG, maks 2MB
                            </div>

                            <?php if ($studio['gambar']) : ?>
                                <img
                                    src="/uploads/<?= $studio['gambar'] ?>"
                                    class="preview-img">
                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-floppy-disk" style="font-size:0.75rem"></i>
                            Update Studio
                        </button>

                        <a href="/admin/studios" class="btn-ghost">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const lat = <?= $studio['latitude'] ?>;
        const lng = <?= $studio['longitude'] ?>;

        const map = L.map('pickMap').setView([lat, lng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
            .addTo(map);

        let marker = L.marker([lat, lng]).addTo(map);

        map.on('click', e => {

            marker.setLatLng(e.latlng);

            document.getElementById('lat').value =
                e.latlng.lat.toFixed(7);

            document.getElementById('lng').value =
                e.latlng.lng.toFixed(7);

        });
    </script>

</body>

</html>