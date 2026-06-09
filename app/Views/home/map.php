<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Peta — StudioMap Medan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
            height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* NAV */
        .nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            height: 58px;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .nav-inner {
            max-width: 100%;
            padding: 0 24px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .nav-logo-dot {
            width: 7px;
            height: 7px;
            background: var(--blue);
            border-radius: 50%;
        }

        .nav-links a {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 7px;
            transition: all .15s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-cta {
            font-size: 0.78rem;
            font-weight: 600;
            color: #fff;
            background: var(--blue);
            padding: 6px 14px;
            border-radius: 7px;
            text-decoration: none;
            margin-left: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .nav-cta:hover {
            background: var(--blue-md);
            color: #fff;
        }

        /* LAYOUT */
        .map-layout {
            flex: 1;
            display: flex;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sb-head {
            padding: 16px 18px 14px;
            border-bottom: 1px solid var(--border);
        }

        .sb-head h2 {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 2px;
        }

        .sb-head p {
            font-size: 0.72rem;
            color: var(--muted);
        }

        /* FILTERS */
        .sb-filters {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow-y: auto;
        }

        .filter-row label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            display: block;
            margin-bottom: 5px;
        }

        .filter-row input,
        .filter-row select {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.8rem;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--bg);
            outline: none;
            transition: border .15s;
        }

        .filter-row input:focus,
        .filter-row select:focus {
            border-color: var(--blue);
            background: #fff;
        }

        .filter-divider {
            height: 1px;
            background: var(--border);
            margin: 2px 0;
        }

        .filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px;
        }

        .btn-apply {
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: background .15s;
        }

        .btn-apply:hover {
            background: var(--blue-md);
        }

        .btn-reset {
            background: var(--bg);
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all .15s;
        }

        .btn-reset:hover {
            border-color: var(--blue-md);
            color: var(--blue);
        }

        .btn-nearby {
            width: 100%;
            background: var(--bg);
            color: var(--blue);
            border: 1.5px solid var(--blue);
            border-radius: 7px;
            padding: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all .15s;
        }

        .btn-nearby:hover {
            background: rgba(54, 116, 181, 0.08);
        }

        .btn-nearby:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .nearby-info {
            display: none;
            background: rgba(54, 116, 181, 0.06);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 11px;
            align-items: center;
            gap: 7px;
        }

        .nearby-info i {
            color: var(--blue);
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .nearby-info span {
            font-size: 0.72rem;
            color: var(--text);
            font-weight: 500;
            line-height: 1.4;
        }

        /* RESULTS */
        .sb-results {
            padding: 10px 18px 8px;
            border-bottom: 1px solid var(--border);
        }

        .result-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(54, 116, 181, 0.07);
            color: var(--blue);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* LIST */
        .sb-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .sb-list::-webkit-scrollbar {
            width: 4px;
        }

        .sb-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .sb-list::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .studio-item {
            padding: 12px;
            border-radius: 9px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all .15s;
            margin-bottom: 6px;
        }

        .studio-item:hover {
            background: var(--bg);
            border-color: var(--border);
        }

        .si-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .si-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.3;
        }

        .si-rating {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: var(--blue);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            flex-shrink: 0;
            margin-left: 6px;
        }

        .si-addr {
            font-size: 0.72rem;
            color: var(--muted);
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
            gap: 4px;
            line-height: 1.4;
        }

        .si-addr i {
            font-size: 0.65rem;
            margin-top: 2px;
            color: var(--blue-md);
            flex-shrink: 0;
        }

        .si-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .si-price {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--blue);
        }

        .si-jam {
            font-size: 0.68rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .si-jam i {
            font-size: 0.62rem;
            color: var(--blue-md);
        }

        .si-jarak {
            font-size: 0.68rem;
            color: var(--blue-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 3px;
            margin-top: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 32px 16px;
        }

        .empty-state i {
            font-size: 2rem;
            color: var(--border);
            display: block;
            margin-bottom: 10px;
        }

        .empty-state p {
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* MAP */
        #map {
            flex: 1;
        }

        /* POPUP */
        .leaflet-popup-content-wrapper {
            border-radius: 12px !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 8px 32px rgba(13, 27, 42, 0.1) !important;
            padding: 0 !important;
            overflow: hidden;
        }

        .leaflet-popup-content {
            margin: 0 !important;
            width: 210px !important;
            font-family: 'Inter', sans-serif;
        }

        .leaflet-popup-tip-container {
            display: none;
        }

        .p-img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .p-no-img {
            height: 70px;
            background: linear-gradient(135deg, #EAF4FD, #D1F8EF);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .p-no-img i {
            color: var(--blue-md);
            font-size: 1.4rem;
        }

        .p-body {
            padding: 13px;
        }

        .p-name {
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .p-addr {
            font-size: 0.7rem;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .p-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .p-price {
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--blue);
        }

        .p-rating {
            background: var(--blue);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .p-jam {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .p-jarak {
            font-size: 0.68rem;
            color: var(--blue-md);
            font-weight: 600;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 3px;
        }
    </style>
</head>

<body>

    <!-- NAV -->
    <header class="nav">
        <div class="nav-inner">
            <a href="/" class="nav-logo">
                <div class="nav-logo-dot"></div>StudioMap Medan
            </a>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/about">Tentang</a>
                <a href="/map">Peta</a>
                <a href="/login" class="nav-cta">
                    <i class="fa-solid fa-lock" style="font-size:0.68rem"></i>Admin
                </a>
            </div>
        </div>
    </header>

    <div class="map-layout">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sb-head">
                <h2>Peta Studio Foto</h2>
                <p>Medan, Sumatera Utara</p>
            </div>

            <div class="sb-filters">

                <!-- Filter Harga -->
                <div class="filter-row">
                    <label>Harga Maks (Rp)</label>
                    <input type="number" id="fHarga" placeholder="500000">
                </div>

                <!-- Filter Jam -->
                <div class="filter-row">
                    <label>Jam Buka</label>
                    <input type="text" id="fJam" placeholder="08:00">
                </div>

                <!-- Filter Rating -->
                <div class="filter-row">
                    <label>Rating Minimal</label>
                    <select id="fRating">
                        <option value="">Semua</option>
                        <option value="3">≥ 3.0</option>
                        <option value="4">≥ 4.0</option>
                        <option value="4.5">≥ 4.5</option>
                    </select>
                </div>

                <!-- Divider -->
                <div class="filter-divider"></div>

                <!-- Radius -->
                <div class="filter-row">
                    <label>
                        <i class="fa-solid fa-location-crosshairs" style="color:var(--blue);margin-right:3px"></i>
                        Radius Terdekat
                    </label>
                    <select id="fRadius">
                        <option value="1000">1 km</option>
                        <option value="3000" selected>3 km</option>
                        <option value="5000">5 km</option>
                        <option value="10000">10 km</option>
                    </select>
                </div>

                <!-- Tombol Terapkan + Reset -->
                <div class="filter-actions">
                    <button class="btn-apply" onclick="applyFilter()">
                        <i class="fa-solid fa-sliders" style="font-size:0.7rem"></i>Terapkan
                    </button>
                    <button class="btn-reset" onclick="resetFilter()">Reset</button>
                </div>

                <!-- Tombol Lokasi -->
                <button class="btn-nearby" id="btnNearby" onclick="cariTerdekat()">
                    <i class="fa-solid fa-location-crosshairs" style="font-size:0.72rem"></i>
                    Gunakan Lokasi Saya
                </button>

                <!-- Info hasil nearby -->
                <div class="nearby-info" id="nearbyInfo">
                    <i class="fa-solid fa-circle-check"></i>
                    <span id="nearbyText"></span>
                </div>

            </div>

            <!-- Result count -->
            <div class="sb-results">
                <div class="result-pill" id="resultCount">
                    <i class="fa-solid fa-building" style="font-size:0.6rem"></i>
                    <span>Memuat...</span>
                </div>
            </div>

            <!-- List studio -->
            <div class="sb-list" id="studioList"></div>
        </div>

        <!-- MAP -->
        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([3.5952, 98.6722], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let all = [],
            markers = [],
            userMarker = null,
            userCircle = null;

        fetch('/api/studios').then(r => r.json()).then(data => {
            all = data;
            renderAll(all);
        });

        function renderAll(list) {
            renderMarkers(list);
            renderList(list);
            document.querySelector('#resultCount span').textContent = list.length + ' studio';
        }

        function renderMarkers(list) {
            markers.forEach(m => map.removeLayer(m));
            markers = [];
            list.forEach((s, i) => {
                if (!s.latitude || !s.longitude) return;
                const img = s.gambar ?
                    `<img class="p-img" src="/uploads/studios/${s.gambar}">` :
                    `<div class="p-no-img"><i class="fa-regular fa-image"></i></div>`;
                const jarakHtml = s.jarak_meter ?
                    `<div class="p-jarak"><i class="fa-solid fa-route" style="font-size:0.6rem"></i>${parseInt(s.jarak_meter) >= 1000 ? (s.jarak_meter/1000).toFixed(1)+' km' : parseInt(s.jarak_meter)+' m'} dari lokasi kamu</div>` :
                    '';
                const html = `
      ${img}
      <div class="p-body">
        <div class="p-name">${s.nama}</div>
        <div class="p-addr">${s.alamat}</div>
        <div class="p-row">
          <div class="p-price">Rp ${parseInt(s.harga).toLocaleString('id-ID')}</div>
          <div class="p-rating"><i class="fa-solid fa-star" style="font-size:0.58rem"></i>${s.rating}</div>
        </div>
        <div class="p-jam"><i class="fa-regular fa-clock"></i>${s.jam_buka}</div>
        ${jarakHtml}
      </div>`;
                const m = L.marker([s.latitude, s.longitude])
                    .addTo(map)
                    .bindPopup(html, {
                        maxWidth: 210
                    });
                markers.push(m);
            });
        }

        function renderList(list) {
            const el = document.getElementById('studioList');
            if (!list.length) {
                el.innerHTML = `
      <div class="empty-state">
        <i class="fa-solid fa-magnifying-glass"></i>
        <p>Tidak ada studio yang cocok</p>
      </div>`;
                return;
            }
            el.innerHTML = list.map((s, i) => {
                const jarakHtml = s.jarak_meter ?
                    `<div class="si-jarak"><i class="fa-solid fa-route" style="font-size:0.6rem"></i>${parseInt(s.jarak_meter) >= 1000 ? (s.jarak_meter/1000).toFixed(1)+' km' : parseInt(s.jarak_meter)+' m'}</div>` :
                    '';
                return `
      <div class="studio-item" onclick="focusStudio(${s.latitude},${s.longitude},${i})">
        <div class="si-header">
          <div class="si-name">${s.nama}</div>
          <div class="si-rating"><i class="fa-solid fa-star" style="font-size:0.58rem"></i>${s.rating}</div>
        </div>
        <div class="si-addr"><i class="fa-solid fa-location-dot"></i>${s.alamat}</div>
        <div class="si-meta">
          <div class="si-price">Rp ${parseInt(s.harga).toLocaleString('id-ID')}</div>
          <div class="si-jam"><i class="fa-regular fa-clock"></i>${s.jam_buka}</div>
        </div>
        ${jarakHtml}
      </div>`;
            }).join('');
        }

        function focusStudio(lat, lng, i) {
            map.setView([lat, lng], 16);
            if (markers[i]) markers[i].openPopup();
        }

        function applyFilter() {
            const h = document.getElementById('fHarga').value;
            const j = document.getElementById('fJam').value.toLowerCase();
            const r = document.getElementById('fRating').value;
            renderAll(all.filter(s => {
                if (h && parseInt(s.harga) > parseInt(h)) return false;
                if (j && !s.jam_buka.toLowerCase().includes(j)) return false;
                if (r && parseFloat(s.rating) < parseFloat(r)) return false;
                return true;
            }));
        }

        function resetFilter() {
            document.getElementById('fHarga').value = '';
            document.getElementById('fJam').value = '';
            document.getElementById('fRating').value = '';
            // Hapus marker & circle user juga
            if (userMarker) {
                map.removeLayer(userMarker);
                userMarker = null;
            }
            if (userCircle) {
                map.removeLayer(userCircle);
                userCircle = null;
            }
            document.getElementById('nearbyInfo').style.display = 'none';
            renderAll(all);
        }

        function cariTerdekat() {
            const btn = document.getElementById('btnNearby');
            const info = document.getElementById('nearbyInfo');

            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin" style="font-size:0.72rem"></i> Mendapatkan lokasi...';
            btn.disabled = true;

            if (!navigator.geolocation) {
                btn.innerHTML = '<i class="fa-solid fa-location-crosshairs" style="font-size:0.72rem"></i> Gunakan Lokasi Saya';
                btn.disabled = false;
                return;
            }

            navigator.geolocation.getCurrentPosition(
                pos => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    const radius = parseInt(document.getElementById('fRadius').value);

                    // Hapus layer lama
                    if (userMarker) map.removeLayer(userMarker);
                    if (userCircle) map.removeLayer(userCircle);

                    // Circle radius
                    userCircle = L.circle([lat, lng], {
                        radius: radius,
                        color: '#3674B5',
                        fillColor: '#A1E3F9',
                        fillOpacity: 0.1,
                        weight: 1.5,
                        dashArray: '6 4'
                    }).addTo(map);

                    // Marker user
                    const userIcon = L.divIcon({
                        className: '',
                        html: `<div style="
          width:34px;height:34px;
          background:#3674B5;
          border:3px solid #fff;
          border-radius:50%;
          box-shadow:0 2px 12px rgba(54,116,181,0.4);
          display:flex;align-items:center;justify-content:center;
        ">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="4" fill="white"/>
            <path d="M12 2v3M12 19v3M2 12h3M19 12h3"
              stroke="white" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>`,
                        iconSize: [34, 34],
                        iconAnchor: [17, 17],
                        popupAnchor: [0, -20]
                    });

                    userMarker = L.marker([lat, lng], {
                        icon: userIcon
                    }).addTo(map);
                    userMarker.bindPopup(`
        <div style="font-family:'Inter',sans-serif;padding:4px 2px">
          <div style="display:flex;align-items:center;gap:7px;margin-bottom:4px">
            <div style="width:8px;height:8px;background:#3674B5;border-radius:50%;flex-shrink:0"></div>
            <span style="font-size:0.82rem;font-weight:700;color:#0D1B2A">Lokasi Kamu</span>
          </div>
          <div style="font-size:0.7rem;color:#7A92A9;padding-left:15px">
            ${lat.toFixed(5)}, ${lng.toFixed(5)}
          </div>
          <div style="font-size:0.7rem;color:#578FCA;padding-left:15px;margin-top:2px;font-weight:600">
            Radius: ${radius >= 1000 ? radius/1000+' km' : radius+' m'}
          </div>
        </div>
      `, {
                        maxWidth: 200
                    }).openPopup();

                    map.fitBounds(userCircle.getBounds(), {
                        padding: [30, 30]
                    });

                    fetch(`/api/nearby?lat=${lat}&lng=${lng}&radius=${radius}`)
                        .then(r => r.json())
                        .then(data => {
                            renderMarkers(data);
                            renderList(data);
                            document.querySelector('#resultCount span').textContent = data.length + ' studio';

                            document.getElementById('nearbyText').textContent = data.length > 0 ?
                                `${data.length} studio dalam ${radius >= 1000 ? radius/1000+' km' : radius+' m'} dari lokasi kamu` :
                                'Tidak ada studio di radius ini';
                            info.style.display = 'flex';

                            btn.innerHTML = '<i class="fa-solid fa-location-crosshairs" style="font-size:0.72rem"></i> Gunakan Lokasi Saya';
                            btn.disabled = false;
                        });
                },
                () => {
                    document.getElementById('nearbyText').textContent = 'Izinkan akses lokasi di browser.';
                    document.getElementById('nearbyInfo').style.display = 'flex';
                    btn.innerHTML = '<i class="fa-solid fa-location-crosshairs" style="font-size:0.72rem"></i> Gunakan Lokasi Saya';
                    btn.disabled = false;
                }
            );
        }
    </script>
</body>

</html>