{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN PENERIMA BANTUAN INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Buku Daftar Warga / Titik Penerima Bantuan".
Di sini petugas dan admin mendata siapa saja pihak yang berhak menerima bantuan sosial (desa, kelurahan,
posko pengungsian, atau warga).
Dilengkapi dengan fitur pilih koordinat lokasi di atas peta agar titik penerima bisa muncul saat dipantau di Peta GIS.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Penerima Bantuan')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #mapPilihLokasi {
        height: 220px;
        border-radius: 8px;
        border: 1px solid #d9e3dd;
        z-index: 1;
    }
    .map-pilih-hint {
        font-size: 11px;
        color: #888;
        margin-top: 4px;
        display: block;
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">Penerima Bantuan</h5>
        <small class="text-muted">Data penerima bantuan sosial Dinas Sosial Dumai</small>
    </div>
    <button class="btn btn-primary btn-sm"
            onclick="new bootstrap.Modal(
                document.getElementById('modalTambah')
            ).show()">
        <i class="ti ti-plus"></i> Tambah Penerima
    </button>
</div>

<div class="card-panel">
    <div class="card-panel-body p-0">
        <table class="table table-custom table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">NIK</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Kategori</th>
                    <th>No. Telp</th>
                    <th>Distribusi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penerimas as $p)
                <tr>
                    <td class="ps-3"><code>{{ $p->nik }}</code></td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td style="font-size:12px">{{ $p->alamat }}</td>
                    <td>
                        <span style="background:#f3e5f5;color:#6a1b9a;
                                     padding:2px 8px;border-radius:20px;font-size:11px">
                            {{ $p->kategori_penerima }}
                        </span>
                    </td>
                    <td>{{ $p->no_telp ?? '-' }}</td>
                    <td>
                        <span style="background:#e8f5e9;color:#2e7d32;
                                     padding:2px 8px;border-radius:20px;font-size:11px">
                            {{ $p->stok_keluars_count }}x
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('penerima.destroy', $p->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus penerima ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada data penerima.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <x-pagination :paginator="$penerimas" />

    </div>
</div>

{{-- Modal Tambah Penerima --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Tambah Penerima Bantuan</h6>
                <button type="button" class="btn-close btn-sm"
                        data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('penerima.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                NIK <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nik"
                                   class="form-control form-control-sm"
                                   required maxlength="16">
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                Nama <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama"
                                   class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px">
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="alamat"
                                   class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                No. Telp
                            </label>
                            <input type="text" name="no_telp"
                                   class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select name="kategori_penerima"
                                    class="form-select form-select-sm" required>
                                <option value="">-- Pilih --</option>
                                <option>Lansia</option>
                                <option>Keluarga Prasejahtera</option>
                                <option>Korban Bencana</option>
                                <option>Ibu & Balita</option>
                                <option>Disabilitas</option>
                            </select>
                        </div>

                        {{-- ===== PETA PEMILIH LOKASI ===== --}}
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px">
                                Pilih Lokasi di Peta
                            </label>
                            <div id="mapPilihLokasi"></div>
                            <span class="map-pilih-hint">
                                Klik di peta atau geser pin untuk mengisi Latitude/Longitude otomatis
                            </span>
                        </div>

                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                Latitude
                            </label>
                            <input type="number" step="any" name="lat" id="inputLat"
                                   class="form-control form-control-sm"
                                   placeholder="-1.6512">
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px">
                                Longitude
                            </label>
                            <input type="number" step="any" name="lng" id="inputLng"
                                   class="form-control form-control-sm"
                                   placeholder="101.4685">
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px">
                                Keterangan Lokasi
                            </label>
                            <input type="text" name="lokasi_ket"
                                   class="form-control form-control-sm"
                                   placeholder="cth: Rumah warna hijau dekat masjid">
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button"
                            class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const DEFAULT_CENTER = [-1.6715, 101.4470]; // Kota Dumai
    const DEFAULT_ZOOM = 14;

    let mapPilih = null;
    let markerPilih = null;

    function buatPinIcon() {
        return L.divIcon({
            className: '',
            html: `<div style="
                width: 26px; height: 26px;
                background: #1b5e3a;
                border: 3px solid white;
                border-radius: 50% 50% 50% 0;
                transform: rotate(-45deg);
                box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            "></div>`,
            iconSize: [26, 26],
            iconAnchor: [13, 26],
        });
    }

    // Isi field Lat/Lng dari posisi pin
    function setLatLngFields(lat, lng) {
        document.getElementById('inputLat').value = lat.toFixed(6);
        document.getElementById('inputLng').value = lng.toFixed(6);
    }

    // Pindahkan / buat pin pada posisi tertentu
    function tempatkanPin(lat, lng, recenter = false) {
        const posisi = [lat, lng];
        if (markerPilih) {
            markerPilih.setLatLng(posisi);
        } else {
            markerPilih = L.marker(posisi, {
                icon: buatPinIcon(),
                draggable: true,
            }).addTo(mapPilih);

            markerPilih.on('dragend', function (e) {
                const p = e.target.getLatLng();
                setLatLngFields(p.lat, p.lng);
            });
        }
        if (recenter) {
            mapPilih.setView(posisi, mapPilih.getZoom() < 15 ? 16 : mapPilih.getZoom());
        }
    }

    // Inisialisasi peta — hanya sekali, saat modal pertama kali benar-benar tampil
    document.getElementById('modalTambah').addEventListener('shown.bs.modal', function () {
        if (!mapPilih) {
            mapPilih = L.map('mapPilihLokasi').setView(DEFAULT_CENTER, DEFAULT_ZOOM);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
                maxZoom: 18,
            }).addTo(mapPilih);

            // Klik di peta -> pindahkan pin + isi field
            mapPilih.on('click', function (e) {
                tempatkanPin(e.latlng.lat, e.latlng.lng);
                setLatLngFields(e.latlng.lat, e.latlng.lng);
            });

            // Kalau field Lat/Lng sudah terisi duluan (misal hasil paste), tampilkan pin-nya
            syncMapFromFields(true);
        }

        // Wajib: paksa Leaflet hitung ulang ukuran kontainer setelah modal kelihatan
        setTimeout(() => mapPilih.invalidateSize(), 150);
    });

    // Sinkron dari field Lat/Lng -> peta (misal user ketik/paste manual)
    function syncMapFromFields(recenter = false) {
        const lat = parseFloat(document.getElementById('inputLat').value);
        const lng = parseFloat(document.getElementById('inputLng').value);

        if (!isNaN(lat) && !isNaN(lng) && mapPilih) {
            tempatkanPin(lat, lng, recenter);
        }
    }

    document.getElementById('inputLat').addEventListener('change', () => syncMapFromFields(true));
    document.getElementById('inputLng').addEventListener('change', () => syncMapFromFields(true));
})();
</script>
@endpush