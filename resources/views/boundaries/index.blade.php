<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Boundaries — Drag, Scale & Pentagon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    #map { height: 78vh; }
    .toolbar { padding: 8px; display:flex; gap:10px; align-items:center; flex-wrap: wrap; }
    .toolbar button { padding: 6px 10px; }
    .toolbar label { display:flex; align-items:center; gap:6px; }
    .toolbar input[type=number]{ padding:4px 6px; }
    .status { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; }
    .pill { padding: 3px 8px; background:#f2f2f2; border-radius:999px; }
  </style>
</head>
<body>
  <div class="toolbar">
    <button id="addPoly">+ Polygon demo</button>
    <button id="addCircle">+ Circle demo</button>
    <button id="addPentagon">+ Pentagon (5 sisi)</button>

    <label>Radius (m):
      <input type="number" id="radiusInput" value="300" min="10" step="10" style="width:100px">
    </label>
    <button id="applyRadius">Set ke Circle aktif</button>

    <label>Scale ×:
      <input type="number" id="scaleInput" value="1.2" step="0.1" style="width:80px">
    </label>
    <button id="applyScale">Scale Polygon aktif</button>

    <button id="saveAll">💾 Save all</button>
    <span class="pill">Klik shape untuk memilih; drag untuk pindah</span>
    <span class="status" id="status"></span>
  </div>

  <div id="map"></div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <!-- Plugin path-drag dari GitHub (serve dengan MIME JS yang benar) -->
  <script src="/js/leaflet.path.drag.js"></script>

  <script>
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const BLOB_BASE_URL = "{{ $BLOB_BASE_URL }}";

  // Matikan 'tap' agar drag shape aman di device touch
  const map = L.map('map', { tap:false }).setView([-2.2318,115.4963], 14);
  // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ maxZoom:19 }).addTo(map);
  const baseTileLayer = L.tileLayer(`${BLOB_BASE_URL}/map-mhr/{z}/{x}/{y}.jpg`,{
      attribution:'&copy; BukitMakmur & contributors', tileSize:512, zoomOffset:-1, opacity:.8
  }).addTo(map);
  const drawnLayers = []; // { layer, meta }
  const statusEl = document.getElementById('status');
  function setStatus(msg){ statusEl.textContent = msg || ''; }

  // ===== Helper: aktifkan drag + cegah map ikut geser
  function armDrag(layer) {
    if (layer.dragging) layer.dragging.enable();
    layer.on('dragstart', () => map.dragging.disable());
    layer.on('dragend',   () => map.dragging.enable());
  }

  // ===== Helper: aktifkan selection (layer aktif)
  let activeLayer = null;
  function setActive(layer) {
    if (activeLayer && activeLayer.setStyle) {
      activeLayer.setStyle({ weight: activeLayer._origWeight || 2 });
    }
    activeLayer = layer;
    if (layer.setStyle) {
      layer._origWeight = layer.options.weight || 2;
      layer.setStyle({ weight: (layer._origWeight || 2) + 2 });
    }
  }

  // ===== Geodesic: (lat,lng) + jarak(m) + bearing(deg) -> titik baru
  function destinationPoint(lat, lng, distanceMeters, bearingDeg) {
    const R = 6371000;
    const δ = distanceMeters / R;
    const θ = (bearingDeg * Math.PI) / 180;
    const φ1 = (lat * Math.PI) / 180;
    const λ1 = (lng * Math.PI) / 180;

    const sinφ1 = Math.sin(φ1), cosφ1 = Math.cos(φ1);
    const sinδ = Math.sin(δ), cosδ = Math.cos(δ);
    const sinθ = Math.sin(θ), cosθ = Math.cos(θ);

    const sinφ2 = sinφ1 * cosδ + cosφ1 * sinδ * cosθ;
    const φ2 = Math.asin(sinφ2);
    const y = sinθ * sinδ * cosφ1;
    const x = cosδ - sinφ1 * sinφ2;
    const λ2 = λ1 + Math.atan2(y, x);

    return [ (φ2 * 180) / Math.PI, ((λ2 * 180) / Math.PI) ];
  }

  // ===== Regular polygon (pentagon/sisi lain)
  function createRegularPolygon(centerLatLng, radiusMeters, sides = 5, rotationDeg = -90) {
    const coords = [];
    const step = 360 / sides;
    for (let i = 0; i < sides; i++) {
      const bearing = rotationDeg + i * step; // mulai dari atas (-90)
      coords.push(destinationPoint(centerLatLng.lat, centerLatLng.lng, radiusMeters, bearing));
    }
    return coords;
  }

  // ===== Scale polygon terhadap centroid (project/unproject pixel)
  function scalePolygonLatLngs(latlngs, factor, map) {
    let cx = 0, cy = 0;
    const pts = latlngs.map(([lat, lng]) => map.latLngToLayerPoint([lat, lng]));
    pts.forEach(p => { cx += p.x; cy += p.y; });
    cx /= pts.length; cy /= pts.length;

    const scaled = pts.map(p => {
      const x = cx + (p.x - cx) * factor;
      const y = cy + (p.y - cy) * factor;
      const ll = map.layerPointToLatLng([x, y]);
      return [ll.lat, ll.lng];
    });
    return scaled;
  }

  // ===== Buat layer dari 1 record DB
  function createLayerFromBoundary(rec){
    const type = rec.type;
    const coords = rec.coordinates ? JSON.parse(rec.coordinates) : null;

    let layer, meta = { id: rec.id || null, name: rec.name, type };

    if (type === 'polygon' || type === 'rectangle') {
      layer = L.polygon(coords, { color:'#0077ff', weight:2, fillOpacity:0.25, interactive:true });
    } else if (type === 'polyline') {
      layer = L.polyline(coords, { color:'#00aa66', weight:3, interactive:true });
    } else if (type === 'circle') {
      layer = L.circle(coords, { radius: rec.radius || 300, color:'#dd3333', weight:2, fillOpacity:0.25, interactive:true });
    } else {
      return null;
    }

    layer.addTo(map).bindPopup(`${rec.name} <small>(${type})</small>`);
    armDrag(layer);
    layer.on('click', () => setActive(layer));

    // Update koordinat saat selesai drag
    layer.on('dragend', () => {
      updateMetaFromLayer(layer, meta);
      setStatus(`Dragged: ${meta.name}`);
    });

    const bundle = { layer, meta: updateMetaFromLayer(layer, meta) };
    drawnLayers.push(bundle);
    return layer;
  }

  // ===== Sinkronkan koordinat layer -> meta
  function updateMetaFromLayer(layer, meta){
    if (meta.type === 'polygon' || meta.type === 'rectangle') {
      const latlngs = layer.getLatLngs()[0].map(p => [p.lat, p.lng]);
      meta.coordinates = latlngs; meta.radius = null;
    } else if (meta.type === 'polyline') {
      const latlngs = layer.getLatLngs().map(p => [p.lat, p.lng]);
      meta.coordinates = latlngs; meta.radius = null;
    } else if (meta.type === 'circle') {
      const c = layer.getLatLng();
      meta.coordinates = { lat: c.lat, lng: c.lng };
      meta.radius = layer.getRadius();
    }
    return meta;
  }

  // ===== LOAD dari DB
  fetch("{{ route('boundaries.list') }}")
    .then(r => r.json())
    .then(rows => {
      rows.forEach(rec => {
        const lyr = createLayerFromBoundary(rec);
        if (lyr && !activeLayer) setActive(lyr); // set aktif yang pertama
      });
      if (rows.length) {
        const group = L.featureGroup(drawnLayers.map(x => x.layer));
        map.fitBounds(group.getBounds().pad(0.2));
      }
    });

  // ===== Tambah Polygon demo
  document.getElementById('addPoly').addEventListener('click', () => {
    const coords = [
      [-2.2325,115.4959],
      [-2.2330,115.4970],
      [-2.2320,115.4974],
      [-2.2316,115.4962]
    ];
    const layer = L.polygon(coords, { color:'#0077ff', weight:2, fillOpacity:0.25, interactive:true }).addTo(map);
    layer.bindPopup('Polygon Demo <small>(polygon)</small>');
    armDrag(layer);
    layer.on('click', () => setActive(layer));
    setActive(layer);

    const meta = updateMetaFromLayer(layer, { id:null, name:'Polygon Demo', type:'polygon' });
    drawnLayers.push({ layer, meta });
    setStatus('Polygon demo ditambahkan.');
  });

  // ===== Tambah Circle demo
  document.getElementById('addCircle').addEventListener('click', () => {
    const center = map.getCenter();
    const r = Number(document.getElementById('radiusInput').value || 300);
    const layer = L.circle(center, { radius:r, color:'#dd3333', weight:2, fillOpacity:0.25, interactive:true }).addTo(map);
    layer.bindPopup('Circle Demo <small>(circle)</small>');
    armDrag(layer);
    layer.on('click', () => setActive(layer));
    setActive(layer);

    const meta = updateMetaFromLayer(layer, { id:null, name:'Circle Demo', type:'circle' });
    drawnLayers.push({ layer, meta });
    setStatus('Circle demo ditambahkan.');
  });

  // ===== Tambah Pentagon (5 sisi)
  document.getElementById('addPentagon').addEventListener('click', () => {
    const radius = Number(document.getElementById('radiusInput').value || 300);
    const center = map.getCenter();
    const coords = createRegularPolygon(center, radius, 5, -90);

    const layer = L.polygon(coords, { color:'#ff8800', weight:2, fillOpacity:0.25, interactive:true }).addTo(map);
    layer.bindPopup('Pentagon (5 sisi)');
    armDrag(layer);
    layer.on('click', () => setActive(layer));
    setActive(layer);

    const meta = updateMetaFromLayer(layer, { id:null, name:'Pentagon', type:'polygon' });
    drawnLayers.push({ layer, meta });
    setStatus('Pentagon dibuat. Drag untuk pindah, atur Scale untuk besar-kecil.');
  });

  // ===== Apply Radius ke Circle aktif
  document.getElementById('applyRadius').addEventListener('click', () => {
    const val = Number(document.getElementById('radiusInput').value || 300);
    if (!activeLayer || !(activeLayer instanceof L.Circle)) { alert('Pilih circle dulu'); return; }
    activeLayer.setRadius(val);
    setStatus(`Radius circle = ${val} m`);
  });

  // ===== Scale Polygon aktif
  document.getElementById('applyScale').addEventListener('click', () => {
    const factor = Number(document.getElementById('scaleInput').value || 1.2);
    if (!activeLayer || !(activeLayer instanceof L.Polygon) || (activeLayer instanceof L.Rectangle)) {
      alert('Pilih polygon dulu (bukan rectangle/circle)'); return;
    }
    const latlngs = activeLayer.getLatLngs()[0].map(p => [p.lat, p.lng]);
    const scaled = scalePolygonLatLngs(latlngs, factor, map);
    activeLayer.setLatLngs([scaled]);
    setStatus(`Polygon discale ×${factor}`);
  });

  // ===== SAVE semua layer
  document.getElementById('saveAll').addEventListener('click', async () => {
    setStatus('Saving...');
    for (const item of drawnLayers) {
      updateMetaFromLayer(item.layer, item.meta);
      const payload = {
        id: item.meta.id,
        name: item.meta.name,
        type: item.meta.type,
        coordinates: item.meta.coordinates,
        radius: item.meta.radius
      };

      const res = await fetch("{{ route('boundaries.save') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(payload)
      });

      if (!res.ok) {
        const err = await res.json().catch(()=>({}));
        console.error('Save error', err);
        setStatus('❌ Gagal menyimpan (lihat console).');
        alert('Gagal menyimpan salah satu boundary.');
        return;
      }

      const json = await res.json();
      if (json?.ok && json?.id) item.meta.id = json.id;
    }
    setStatus('Saved ✔');
    alert('Semua boundaries tersimpan.');
  });

  // Debug: cek plugin loaded
  console.log('Path drag enabled?', !!(L.Path && L.Path.prototype && L.Path.prototype.hasOwnProperty('dragging')));
  </script>
</body>
</html>
