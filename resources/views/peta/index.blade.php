{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN PETA DISTRIBUSI INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Peta Digital Interaktif (GIS)" yang memetakan seluruh titik penerima bantuan logistik
di atas peta geografis (menggunakan teknologi Leaflet.js / OpenStreetMap).
Setiap titik penanda (marker) bisa diklik untuk melihat riwayat kapan terakhir kali daerah tersebut disalurkan
bantuan, siapa contact person di lokasi, dan berapa persentase pemerataan distribusinya.
====================================================================================================
--}}
@extends(auth()->user()->role === 'pimpinan' ? 'layouts.pimpinan' : 'layouts.app')
@section('title', 'Peta Distribusi Bantuan')

{{-- Leaflet CSS --}}
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map {
        height: 500px;
        border-radius: 10px;
        border: 1px solid #e8ecf0;
        z-index: 1;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        padding: 0;
        overflow: hidden;
    }
    .leaflet-popup-content {
        margin: 0;
        width: 240px !important;
    }
    .popup-header {
        padding: 10px 14px;
        font-weight: 700;
        font-size: 13px;
        color: #fff;
    }
    .popup-body {
        padding: 10px 14px;
        font-size: 12px;
        color: #333;
        line-height: 1.7;
    }
    .popup-body span {
        color: #888;
        display: inline-block;
        min-width: 90px;
    }
    .legend {
        background: white;
        padding: 10px 14px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        font-size: 12px;
        line-height: 1.8;
    }
    .legend-dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
    }

    /* ===== BAR KOORDINAT KLIK PETA ===== */
    .coord-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f3f6f4;
        border: 1px solid #e2ede6;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }
    .coord-bar-icon {
        color: #1b5e3a;
        font-size: 16px;
        flex-shrink: 0;
    }
    .coord-bar-text {
        font-size: 12.5px;
        color: #444;
        flex: 1;
        min-width: 220px;
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .coord-bar-text strong {
        color: #1f2937;
        font-family: 'Courier New', monospace;
    }
    .coord-bar-hint {
        font-size: 11px;
        color: #9ca3af;
        flex-basis: 100%;
    }
    .coord-copy-btn {
        background: #fff;
        border: 1px solid #d9e3dd;
        border-radius: 5px;
        width: 22px;
        height: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #1b5e3a;
        cursor: pointer;
        padding: 0;
        margin-right: 8px;
    }
    .coord-copy-btn:hover { background: #e9f3ee; }
    .coord-copy-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')

{{-- KPI Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e3f2fd">
                <i class="ti ti-map-pin" style="color:#1565c0"></i>
            </div>
            <div>
                <p class="kpi-label">Total Titik Penerima</p>
                <p class="kpi-value">{{ $total }}</p>
            </div>
        </div>
    </div>
    @foreach($ringkasan as $kategori => $jumlah)
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#f3e5f5">
                <i class="ti ti-users" style="color:#6a1b9a"></i>
            </div>
            <div>
                <p class="kpi-label">{{ $kategori }}</p>
                <p class="kpi-value">{{ $jumlah }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    {{-- Peta --}}
    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6><i class="ti ti-map"></i> Peta Sebaran Penerima Bantuan — Kota Dumai</h6>
                <div style="display:flex;gap:6px">
                    <button class="btn btn-outline-secondary btn-sm"
                            onclick="filterMarker('semua')">Semua</button>
                    @foreach($ringkasan->keys() as $kat)
                    <button class="btn btn-outline-primary btn-sm"
                            onclick="filterMarker('{{ $kat }}')">
                        {{ $kat }}
                    </button>
                    @endforeach
                </div>
            </div>
            <div class="card-panel-body p-2">

                {{-- Bar koordinat hasil klik peta --}}
                <div class="coord-bar">
                    <span class="coord-bar-icon"><i class="ti ti-crosshair"></i></span>
                    <span class="coord-bar-text">
                        <button type="button" id="btnCopyLat" class="coord-copy-btn" disabled title="Salin Latitude">
                            <i class="ti ti-copy"></i>
                        </button>
                        Latitude: <strong id="coordLat">—</strong>

                        <button type="button" id="btnCopyLng" class="coord-copy-btn" disabled title="Salin Longitude" style="margin-left:10px">
                            <i class="ti ti-copy"></i>
                        </button>
                        Longitude: <strong id="coordLng">—</strong>

                        <span class="coord-bar-hint">Klik di mana saja pada peta untuk mengambil koordinat, lalu klik ikon salin untuk paste ke kolom Lat/Lng form Penerima</span>
                    </span>
                </div>

                <div id="map"></div>
            </div>
        </div>
    </div>

    {{-- Daftar Penerima --}}
    <div class="col-md-4">
        <div class="card-panel" style="height:580px;display:flex;flex-direction:column">
            <div class="card-panel-header">
                <h6><i class="ti ti-list"></i> Daftar Penerima</h6>
                <span style="font-size:12px;color:#888">{{ $total }} titik</span>
            </div>
            <div style="flex:1;overflow-y:auto">
                @forelse($markerData as $p)
                <div class="penerima-item"
                     data-lat="{{ $p['lat'] }}"
                     data-lng="{{ $p['lng'] }}"
                     data-id="{{ $p['id'] }}"
                     onclick="fokusMarker({{ $p['lat'] }}, {{ $p['lng'] }}, {{ $p['id'] }})"
                     style="padding:12px 16px;border-bottom:1px solid #f0f0f0;cursor:pointer;transition:background .15s">
                    <div style="display:flex;align-items:center;gap:8px">
                        <div style="width:8px;height:8px;border-radius:50%;flex-shrink:0;
                            background:{{ match($p['kategori_penerima']) {
                                'Lansia'               => '#e53935',
                                'Keluarga Prasejahtera'=> '#1e88e5',
                                'Korban Bencana'       => '#fb8c00',
                                'Ibu & Balita'         => '#8e24aa',
                                default                => '#43a047'
                            } }}">
                        </div>
                        <div style="flex:1;min-width:0">
                            <strong style="font-size:13px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                {{ $p['nama'] }}
                            </strong>
                            <span style="font-size:11px;color:#888">{{ $p['kategori_penerima'] }}</span>
                        </div>
                        <div style="text-align:right;flex-shrink:0">
                            <span style="font-size:11px;color:#888">{{ $p['total_distribusi'] }}x</span>
                        </div>
                    </div>
                    <div style="font-size:11px;color:#aaa;margin-top:3px;padding-left:16px">
                        {{ Str::limit($p['lokasi_ket'], 50) }}
                    </div>
                </div>
                @empty
                <div style="padding:30px;text-align:center;color:#aaa;font-size:13px">
                    <i class="ti ti-map-off" style="font-size:32px;display:block;margin-bottom:8px;opacity:.3"></i>
                    Belum ada penerima dengan koordinat lokasi.
                    <br>
                    <a href="{{ route('penerima.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                        Tambah Penerima
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Data marker dari PHP ke JavaScript
const markerData = @json($markerData);

// Warna per kategori — sama seperti di prototype
const warnaMaker = {
    'Lansia'                : '#e53935',
    'Keluarga Prasejahtera' : '#1e88e5',
    'Korban Bencana'        : '#fb8c00',
    'Ibu & Balita'          : '#8e24aa',
    'Disabilitas'           : '#43a047',
};

// Inisialisasi peta — center di Kota Dumai
const map = L.map('map').setView([-1.6715, 101.4470], 13);

// Tile layer OpenStreetMap (gratis, tidak butuh API key)
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
    maxZoom: 18,
}).addTo(map);

// Fungsi buat icon marker custom warna
function buatIcon(warna) {
    return L.divIcon({
        className: '',
        html: `<div style="
            width: 28px; height: 28px;
            background: ${warna};
            border: 3px solid white;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        "></div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 28],
        popupAnchor: [0, -30],
    });
}

// Warna header popup per kategori
const warnaBg = {
    'Lansia'                : '#e53935',
    'Keluarga Prasejahtera' : '#1e88e5',
    'Korban Bencana'        : '#fb8c00',
    'Ibu & Balita'          : '#8e24aa',
    'Disabilitas'           : '#43a047',
};

// Simpan semua marker
let markers = {};
let markerLayer = L.layerGroup().addTo(map);

// Buat semua marker
markerData.forEach(p => {
    const warna = warnaMaker[p.kategori_penerima] || '#43a047';
    const bgHeader = warnaBg[p.kategori_penerima] || '#555';

    const popupContent = `
        <div class="popup-header" style="background:${bgHeader}">
            📍 ${p.nama}
        </div>
        <div class="popup-body">
            <div><span>NIK:</span> ${p.nik}</div>
            <div><span>Kategori:</span> ${p.kategori_penerima}</div>
            <div><span>Alamat:</span> ${p.alamat}</div>
            <div><span>Lokasi:</span> ${p.lokasi_ket}</div>
            <div><span>No. Telp:</span> ${p.no_telp}</div>
            <div><span>Distribusi:</span> <strong>${p.total_distribusi}x</strong></div>
            <div><span>Terakhir:</span> ${p.distribusi_terakhir}</div>
        </div>`;

    const marker = L.marker([p.lat, p.lng], { icon: buatIcon(warna) })
                    .bindPopup(popupContent, { maxWidth: 260 });

    marker.kategori = p.kategori_penerima;
    marker.markerId = p.id;
    markers[p.id] = marker;
    markerLayer.addLayer(marker);

    // Klik marker penerima yang sudah ada -> tampilkan juga koordinatnya di bar
    marker.on('click', function () {
        setCoordDisplay(p.lat, p.lng);
    });
});

// Legend
const legend = L.control({ position: 'bottomleft' });
legend.onAdd = function() {
    const div = L.DomUtil.create('div', 'legend');
    div.innerHTML = '<strong style="display:block;margin-bottom:4px">Kategori Penerima</strong>';
    Object.entries(warnaMaker).forEach(([kat, warna]) => {
        div.innerHTML += `<div><span class="legend-dot" style="background:${warna}"></span>${kat}</div>`;
    });
    return div;
};
legend.addTo(map);

// Filter marker berdasarkan kategori
function filterMarker(kategori) {
    markerLayer.clearLayers();
    Object.values(markers).forEach(m => {
        if (kategori === 'semua' || m.kategori === kategori) {
            markerLayer.addLayer(m);
        }
    });
}

// Fokus ke marker saat klik item di daftar
function fokusMarker(lat, lng, id) {
    map.flyTo([lat, lng], 16, { duration: 1 });
    if (markers[id]) markers[id].openPopup();

    // Highlight item aktif
    document.querySelectorAll('.penerima-item').forEach(el => {
        el.style.background = el.dataset.id == id ? '#f0f7ff' : '';
    });
}

// ====== FITUR BARU: AMBIL & SALIN KOORDINAT DARI KLIK PETA ======

// Marker sementara (pin hitam) menandai titik terakhir yang diklik di peta kosong
let clickMarker = null;

// Update tampilan teks Latitude/Longitude di bar + aktifkan tombol Salin
function setCoordDisplay(lat, lng) {
    const latFixed = parseFloat(lat).toFixed(6);
    const lngFixed = parseFloat(lng).toFixed(6);

    document.getElementById('coordLat').textContent = latFixed;
    document.getElementById('coordLng').textContent = lngFixed;

    document.getElementById('btnCopyLat').disabled = false;
    document.getElementById('btnCopyLng').disabled = false;
}

// Helper copy-to-clipboard yang aman untuk HTTP (non-HTTPS) maupun HTTPS.
// navigator.clipboard hanya berfungsi di secure context (HTTPS/localhost),
// jadi disediakan fallback execCommand('copy') untuk domain HTTP biasa.
function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        return navigator.clipboard.writeText(text);
    }
    return new Promise((resolve, reject) => {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        try {
            document.execCommand('copy');
            resolve();
        } catch (err) {
            reject(err);
        } finally {
            document.body.removeChild(ta);
        }
    });
}

// Klik di area kosong peta -> tampilkan koordinat + pindahkan pin penanda
map.on('click', function (e) {
    const { lat, lng } = e.latlng;
    setCoordDisplay(lat, lng);

    if (clickMarker) {
        clickMarker.setLatLng(e.latlng);
    } else {
        clickMarker = L.marker(e.latlng, {
            icon: L.divIcon({
                className: '',
                html: `<div style="
                    width: 16px; height: 16px;
                    background: #1f2937;
                    border: 3px solid #fff;
                    border-radius: 50%;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.45);
                "></div>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8],
            }),
            zIndexOffset: 1000,
        }).addTo(map);
    }
});

// Pasang event ke satu tombol salin: ambil teks dari elemen target, salin, beri feedback ✓
function bindCopyButton(btnId, sourceElId) {
    const btn = document.getElementById(btnId);
    btn.addEventListener('click', function () {
        const text = document.getElementById(sourceElId).textContent;
        if (!text || text === '—') return;

        const originalIcon = btn.innerHTML;
        copyToClipboard(text).then(() => {
            btn.innerHTML = '<i class="ti ti-check"></i>';
            setTimeout(() => { btn.innerHTML = originalIcon; }, 1200);
        }).catch(() => {
            alert('Gagal menyalin otomatis. Salin manual: ' + text);
        });
    });
}

bindCopyButton('btnCopyLat', 'coordLat');
bindCopyButton('btnCopyLng', 'coordLng');
</script>
@endpush