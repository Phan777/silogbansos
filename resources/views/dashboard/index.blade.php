{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DASHBOARD INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Pusat Kendali" atau "Layar Utama" yang pertama kali dilihat oleh Admin dan Petugas
ketika baru saja berhasil login ke aplikasi SiLogBansos.

Cara kerja kode di bawah ini:
1. `@extends('layouts.app')` : Meminjam atau memakai "Bingkai Rumah Utama" (sidebar & topbar) dari layout kita.
2. Kartu Ringkasan (`dash-statcard`) : Menampilkan 4 angka penting secara real-time langsung dari database, yaitu:
   - Total seluruh stok fisik barang yang saat ini masih tersedia di gudang.
   - Nilai estimasi uang dari seluruh barang bantuan tersebut.
   - Jumlah penyaluran/distribusi barang yang sudah dilakukan bulan ini.
   - Peringatan aktif (kotak merah/kuning) jika ada barang yang stoknya habis atau hampir habis!
3. Grafik Visual (`Chart.js`) : Di bagian bawah ada grafik batang dan garis agar pimpinan bisa melihat tren
   masuk-keluar barang dalam 8 minggu terakhir dengan cepat tanpa perlu membaca angka tabel satu per satu.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="dash-page">

    <div class="dash-header">
        <div>
            <h1 class="dash-title">Dashboard</h1>
            <p class="dash-breadcrumb">Beranda / Dashboard monitoring</p>
        </div>
        <div class="dash-bell">
            <i class="ti ti-bell"></i>
            <span class="dash-bell-dot"></span>
        </div>
    </div>

    <div class="dash-pbi-banner">
        <div class="dash-pbi-icon"><i class="ti ti-chart-bar"></i></div>
        <div class="dash-pbi-text">
            <p class="dash-pbi-title">Dashboard visualisasi — integrasi Power BI</p>
            <p class="dash-pbi-sub">Visualisasi interaktif kondisi logistik untuk mendukung pengambilan keputusan pimpinan secara cepat &amp; berbasis data.</p>
        </div>
        <a href="{{ config('services.powerbi.report_url', '#') }}" class="dash-pbi-btn" target="_blank" rel="noopener">Buka Power BI <i class="ti ti-external-link"></i></a>
    </div>

    <div class="dash-stats-grid">
        <div class="dash-statcard">
            <div class="dash-statcard-top">
                <span>Total stok tersedia</span>
                <div class="dash-icon dash-icon-teal"><i class="ti ti-box"></i></div>
            </div>
            <p class="dash-statvalue">{{ number_format($totalStokUnit, 0, ',', '.') }}</p>
            <p class="dash-statsub dash-text-success">Real-time · {{ $totalBarang }} jenis barang</p>
        </div>

        <div class="dash-statcard">
            <div class="dash-statcard-top">
                <span>Nilai stok</span>
                <div class="dash-icon dash-icon-amber"><i class="ti ti-coin"></i></div>
            </div>
            <p class="dash-statvalue">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</p>
            <p class="dash-statsub">Estimasi seluruh batch</p>
        </div>

        <div class="dash-statcard">
            <div class="dash-statcard-top">
                <span>Distribusi bulan ini</span>
                <div class="dash-icon dash-icon-blue"><i class="ti ti-truck"></i></div>
            </div>
            <p class="dash-statvalue">{{ $distribusiBulanIni }}</p>
            <p class="dash-statsub">Transaksi · {{ $totalPenerima }} penerima terdaftar</p>
        </div>

        <div class="dash-statcard">
            <div class="dash-statcard-top">
                <span>Peringatan aktif</span>
                <div class="dash-icon dash-icon-red"><i class="ti ti-alert-triangle"></i></div>
            </div>
            <p class="dash-statvalue dash-text-danger">{{ $totalNotif }}</p>
            <p class="dash-statsub dash-text-danger">{{ $stokMasalah ?? 0 }} barang ≤ stok minimum</p>
        </div>
    </div>

    <div class="dash-charts-row">
        <div class="dash-card">
            <div class="dash-card-header-row">
                <p class="dash-card-title">Stok per jenis barang</p>
                <span class="dash-pill dash-pill-green"><i class="ti ti-point-filled"></i> Real-time</span>
            </div>
            @if (count($stokPerJenis))
                <div class="dash-chart-wrap" style="height:260px">
                    <canvas id="chartStokJenis" role="img" aria-label="Grafik stok per jenis barang"></canvas>
                </div>
            @else
                <p class="dash-muted">Belum ada data barang.</p>
            @endif
        </div>

        <div class="dash-card">
            <p class="dash-card-title">Komposisi per kategori</p>
            @if (count($komposisiKategori))
                <div class="dash-donut-row">
                    <div class="dash-donut-wrap">
                        <canvas id="chartKategori" role="img" aria-label="Diagram komposisi kategori stok"></canvas>
                        <div class="dash-donut-center">
                            <span class="dash-donut-total">{{ number_format($totalStokUnit, 0, ',', '.') }}</span>
                            <span class="dash-donut-label">total unit</span>
                        </div>
                    </div>
                    <div class="dash-legend">
                        @foreach ($komposisiKategori as $i => $k)
                            <div class="dash-legend-item">
                                <span class="dash-legend-label">
                                    <span class="dash-dot" style="background: {{ ['#1D9E75','#EF9F27','#7F77DD','#378ADD','#D85A30','#D4537E'][$i % 6] }}"></span>
                                    {{ $k['nama'] }}
                                </span>
                                <span>{{ number_format($k['total'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="dash-muted">Belum ada kategori dengan stok.</p>
            @endif
        </div>
    </div>

    <div class="dash-charts-row">
        <div class="dash-card">
            <div class="dash-card-header-row">
                <p class="dash-card-title">Tren masuk vs keluar</p>
                <span class="dash-pill dash-pill-purple">BI</span>
            </div>
            <div class="dash-legend-inline">
                <span><span class="dash-dot" style="background:#1D9E75"></span>Barang masuk</span>
                <span><span class="dash-dot" style="background:#EF9F27"></span>Barang keluar</span>
            </div>
            <div class="dash-chart-wrap" style="height:230px">
                <canvas id="chartTren" role="img" aria-label="Grafik tren barang masuk dan keluar 6 bulan terakhir"></canvas>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-header-row">
                <p class="dash-card-title">Peringatan terbaru</p>
                <span class="dash-muted">{{ $totalNotif }} total</span>
            </div>
            <div class="dash-alert-list">
                @forelse ($notifikasis as $n)
                    <div class="dash-alert">
                        <div class="dash-alert-icon"><i class="ti {{ $n->tipe == 'kadaluarsa' ? 'ti-hourglass-low' : 'ti-alert-triangle' }}"></i></div>
                        <div class="dash-alert-body">
                            <p class="dash-alert-title">{{ $n->judul }}</p>
                            <p class="dash-alert-desc">{{ \Illuminate\Support\Str::limit($n->pesan, 100) }}</p>
                            <p class="dash-alert-time">{{ $n->created_at?->format('d M Y') }} · Belum dibaca</p>
                        </div>
                        <a href="#" class="dash-alert-mark">Tandai dibaca</a>
                    </div>
                @empty
                    <p class="dash-muted">Tidak ada peringatan aktif saat ini.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

<style>
.dash-page{display:flex;flex-direction:column;gap:1.25rem;background:#F2EFE6;padding:1.5rem;border-radius:12px}
.dash-header{display:flex;justify-content:space-between;align-items:flex-start}
.dash-title{margin:0;font-size:22px;font-weight:700;color:#1f2937}
.dash-breadcrumb{margin:2px 0 0;font-size:12.5px;color:#6b7280}
.dash-bell{position:relative;width:36px;height:36px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;border:1px solid #e5e0d5}
.dash-bell-dot{position:absolute;top:7px;right:9px;width:6px;height:6px;border-radius:50%;background:#e24b4a}
.dash-pbi-banner{display:flex;align-items:center;gap:14px;background:#7F77DD;border-radius:12px;padding:14px 18px;color:#fff;flex-wrap:wrap}
.dash-pbi-icon{width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.dash-pbi-text{flex:1;min-width:200px}
.dash-pbi-title{margin:0;font-weight:600;font-size:14.5px}
.dash-pbi-sub{margin:2px 0 0;font-size:12px;color:rgba(255,255,255,0.85)}
.dash-pbi-btn{background:#fff;color:#3C3489;font-size:12.5px;font-weight:600;padding:8px 16px;border-radius:8px;text-decoration:none;display:flex;align-items:center;gap:6px;white-space:nowrap}
.dash-stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}
.dash-statcard{background:#fff;border:1px solid #e5e0d5;border-radius:12px;padding:1rem}
.dash-statcard-top{display:flex;justify-content:space-between;align-items:flex-start;font-size:11.5px;letter-spacing:.02em;color:#6b7280;text-transform:uppercase}
.dash-icon{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px}
.dash-icon-teal{background:#9FE1CB;color:#04342C}
.dash-icon-amber{background:#FAC775;color:#412402}
.dash-icon-blue{background:#85B7EB;color:#042C53}
.dash-icon-red{background:#F09595;color:#501313}
.dash-statvalue{margin:10px 0 2px;font-size:25px;font-weight:700;color:#1f2937}
.dash-statsub{margin:0;font-size:11.5px;color:#6b7280}
.dash-text-success{color:#0f6e56}
.dash-text-danger{color:#a32d2d}
.dash-charts-row{display:grid;grid-template-columns:1.2fr 1fr;gap:14px}
.dash-card{background:#fff;border:1px solid #e5e0d5;border-radius:12px;padding:1.1rem 1.25rem}
.dash-card-title{margin:0;font-weight:700;font-size:14.5px;color:#1f2937}
.dash-card-header-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.dash-pill{font-size:10.5px;font-weight:600;padding:3px 9px;border-radius:20px;display:flex;align-items:center;gap:3px}
.dash-pill-green{background:#E1F5EE;color:#085041}
.dash-pill-purple{background:#EEEDFE;color:#3C3489}
.dash-muted{font-size:12px;color:#6b7280;margin:0}
.dash-chart-wrap{position:relative}
.dash-donut-row{display:flex;align-items:center;gap:18px;margin-top:14px}
.dash-donut-wrap{position:relative;width:128px;height:128px;flex-shrink:0}
.dash-donut-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none}
.dash-donut-total{font-size:18px;font-weight:700;color:#1f2937}
.dash-donut-label{font-size:9.5px;color:#6b7280}
.dash-legend{flex:1;display:flex;flex-direction:column;gap:8px;font-size:12.5px;min-width:0}
.dash-legend-item{display:flex;justify-content:space-between;gap:6px;color:#374151}
.dash-legend-label{display:flex;align-items:center;gap:7px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dash-legend-inline{display:flex;gap:16px;margin-bottom:10px;font-size:12px;color:#6b7280}
.dash-legend-inline span{display:flex;align-items:center;gap:6px}
.dash-dot{width:9px;height:9px;border-radius:2px;display:inline-block;flex-shrink:0}
.dash-alert-list{display:flex;flex-direction:column;gap:10px}
.dash-alert{display:flex;gap:12px;align-items:flex-start;border:1px solid #f0d9b5;border-radius:10px;padding:12px 14px}
.dash-alert-icon{width:32px;height:32px;border-radius:8px;background:#FCE9D8;color:#9a5b1e;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px}
.dash-alert-body{flex:1;min-width:0}
.dash-alert-title{margin:0;font-size:13px;font-weight:700;color:#1f2937}
.dash-alert-desc{margin:3px 0 0;font-size:12px;color:#4b5563}
.dash-alert-time{margin:4px 0 0;font-size:10.5px;color:#9ca3af}
.dash-alert-mark{font-size:11px;color:#6b7280;text-decoration:underline;flex-shrink:0;white-space:nowrap}
@media (max-width:780px){
    .dash-charts-row{grid-template-columns:1fr}
}
@media (max-width:480px){
    .dash-stats-grid{grid-template-columns:repeat(2,1fr)}
    .dash-pbi-banner{flex-direction:column;align-items:flex-start}
    .dash-pbi-btn{align-self:stretch;justify-content:center}
}
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    const stokPerJenis  = @json($stokPerJenis);
    const komposisi     = @json($komposisiKategori);
    const masukPerBulan = @json($masukPerBulan);
    const keluarPerBulan = @json($distribusiPerBulan);

    if (stokPerJenis.length) {
        new Chart(document.getElementById('chartStokJenis'), {
            type: 'bar',
            data: {
                labels: stokPerJenis.map(s => s.nama),
                datasets: [{
                    data: stokPerJenis.map(s => s.total),
                    backgroundColor: stokPerJenis.map(s => s.low ? '#E24B4A' : '#1D9E75'),
                    borderRadius: 4,
                    maxBarThickness: 46
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { font: { size: 10 }, maxRotation: 45, autoSkip: false }, grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }
                }
            }
        });
    }

    if (komposisi.length) {
        new Chart(document.getElementById('chartKategori'), {
            type: 'doughnut',
            data: {
                labels: komposisi.map(k => k.nama),
                datasets: [{
                    data: komposisi.map(k => k.total),
                    backgroundColor: ['#1D9E75', '#EF9F27', '#7F77DD', '#378ADD', '#D85A30', '#D4537E'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }

    new Chart(document.getElementById('chartTren'), {
        type: 'line',
        data: {
            labels: masukPerBulan.map(m => m.bulan),
            datasets: [
                {
                    label: 'Barang masuk',
                    data: masukPerBulan.map(m => m.jumlah),
                    borderColor: '#1D9E75',
                    backgroundColor: 'rgba(29,158,117,0.15)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3
                },
                {
                    label: 'Barang keluar',
                    data: keluarPerBulan.map(k => k.jumlah),
                    borderColor: '#EF9F27',
                    backgroundColor: 'rgba(239,159,39,0.08)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    borderDash: [5, 3]
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });
})();
</script>
@endpush