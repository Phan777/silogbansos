{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DASHBOARD PIMPINAN INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Dasbor Eksekutif Khusus Pimpinan / Kepala Dinas".
Tujuannya supaya pimpinan yang sibuk tidak perlu pusing melihat tabel rumit, melainkan cukup melihat
grafik-grafik cantik, total persediaan barang, serta daerah mana yang sudah mendapat bantuan secara cepat
dan mudah dimengerti (Executive Summary).
====================================================================================================
--}}
@extends('layouts.pimpinan')
@section('title', 'Dashboard Eksekutif')

@section('content')

{{-- Sambutan --}}
<div style="margin-bottom:24px">
    <h4 style="font-weight:700;margin:0;color:var(--text-heading)">
        Selamat datang, {{ auth()->user()->name }} 👋
    </h4>
    <p style="color:var(--text-muted);font-size:13px;margin:4px 0 0">
        Ringkasan kondisi logistik bantuan sosial Dinas Sosial Kota Dumai hari ini.
    </p>
</div>

{{-- Banner Integrasi Power BI Khusus Pimpinan --}}
<div class="card p-3 mb-4" style="background:linear-gradient(135deg, rgba(56,189,248,0.15) 0%, rgba(168,85,247,0.15) 100%);border:1px solid rgba(56,189,248,0.3);border-radius:12px">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;border-radius:10px;background:#38bdf8;display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;flex-shrink:0">
                <i class="ti ti-chart-bar"></i>
            </div>
            <div>
                <h6 style="margin:0;font-weight:700;color:var(--text-heading);font-size:14.5px">Dashboard Eksekutif — Integrasi Microsoft Power BI</h6>
                <p style="margin:2px 0 0;font-size:12.5px;color:var(--text-muted)">Visualisasi analitik mendalam kondisi logistik bantuan sosial untuk mendukung pengambilan keputusan strategis.</p>
            </div>
        </div>
        <a href="{{ config('services.powerbi.report_url', '#') }}" target="_blank" rel="noopener" class="btn btn-sm" style="background:#38bdf8;color:#0f172a;font-weight:600;padding:8px 16px;border-radius:8px;display:inline-flex;align-items:center;gap:6px">
            <span>Buka Power BI</span>
            <i class="ti ti-external-link"></i>
        </a>
    </div>
</div>

{{-- KPI Row 1 --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(56,189,248,.15)">
                <i class="ti ti-box" style="color:#38bdf8"></i>
            </div>
            <div>
                <p class="kpi-label">Total Jenis Barang</p>
                <p class="kpi-value">{{ $totalBarang }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(34,197,94,.15)">
                <i class="ti ti-users" style="color:#4ade80"></i>
            </div>
            <div>
                <p class="kpi-label">Total Penerima</p>
                <p class="kpi-value">{{ $totalPenerima }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(168,85,247,.15)">
                <i class="ti ti-arrow-bar-up" style="color:#c084fc"></i>
            </div>
            <div>
                <p class="kpi-label">Total Distribusi</p>
                <p class="kpi-value">{{ $totalDistribusi }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="border-color:{{ $totalNotif > 0 ? 'rgba(239,68,68,.3)' : 'var(--border-card)' }}">
            <div class="kpi-icon" style="background:rgba(239,68,68,.15)">
                <i class="ti ti-bell" style="color:#f87171"></i>
            </div>
            <div>
                <p class="kpi-label">Peringatan Aktif</p>
                <p class="kpi-value" style="color:#f87171">{{ $totalNotif }}</p>
            </div>
        </div>
    </div>
</div>

{{-- KPI Row 2 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(251,191,36,.15)">
                <i class="ti ti-currency-dollar" style="color:#fbbf24"></i>
            </div>
            <div>
                <p class="kpi-label">Nilai Stok Saat Ini</p>
                <p class="kpi-value" style="font-size:18px">
                    Rp {{ number_format($nilaiStok/1000000, 1) }}Jt
                </p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(34,197,94,.15)">
                <i class="ti ti-circle-check" style="color:#4ade80"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Aman</p>
                <p class="kpi-value" style="color:#4ade80">{{ $stokAman }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(239,68,68,.15)">
                <i class="ti ti-alert-triangle" style="color:#f87171"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Bermasalah</p>
                <p class="kpi-value" style="color:#f87171">{{ $stokMasalah }}</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:rgba(56,189,248,.15)">
                <i class="ti ti-arrow-bar-to-down" style="color:#38bdf8"></i>
            </div>
            <div>
                <p class="kpi-label">Transaksi Masuk</p>
                <p class="kpi-value">{{ $totalMasuk }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Grafik & Tabel --}}
<div class="row g-3 mb-3">
    {{-- Grafik Distribusi 6 Bulan --}}
    <div class="col-md-8">
        <div class="panel">
            <div class="panel-header">
                <h6>📈 Tren Distribusi Bantuan (6 Bulan Terakhir)</h6>
            </div>
            <div class="panel-body" style="position:relative;height:280px">
                <canvas id="chartDistribusi"></canvas>
            </div>
        </div>
    </div>

    {{-- Penerima per Kategori --}}
    <div class="col-md-4">
        <div class="panel h-100">
            <div class="panel-header">
                <h6>👥 Penerima per Kategori</h6>
            </div>
            <div class="panel-body" style="position:relative;height:280px">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Status Stok Barang --}}
    <div class="col-md-7">
        <div class="panel">
            <div class="panel-header">
                <h6>📦 Status Stok Barang</h6>
                <a href="{{ route('monitoring') }}"
                   style="font-size:12px;color:#38bdf8;text-decoration:none">
                    Lihat detail →
                </a>
            </div>
            <div class="panel-body p-0" style="overflow-x:auto">
                <table class="table table-dark-custom mb-0" style="min-width:480px">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Barang</th>
                            <th>Stok</th>
                            <th>Progress</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $b)
                        @php
                            $persen = $b->stok_minimum > 0
                                ? min(100, ($b->stok_saat_ini / ($b->stok_minimum * 3)) * 100)
                                : 0;
                            $warna = $b->stok_saat_ini == 0 ? '#ef4444'
                                   : ($b->stok_saat_ini <= $b->stok_minimum ? '#fb923c' : '#4ade80');
                        @endphp
                        <tr>
                            <td class="ps-3">
                                <strong style="color:var(--text-heading)">{{ $b->nama_barang }}</strong>
                            </td>
                            <td style="color:{{ $warna }};font-weight:600">
                                {{ number_format($b->stok_saat_ini) }} {{ $b->satuan }}
                            </td>
                            <td style="min-width:100px">
                                <div class="progress-dark">
                                    <div class="bar" style="width:{{ $persen }}%;background:{{ $warna }}"></div>
                                </div>
                            </td>
                            <td>
                                @if($b->stok_saat_ini == 0)
                                    <span class="badge-habis">Habis</span>
                                @elseif($b->stok_saat_ini <= $b->stok_minimum)
                                    <span class="badge-min">Minimum</span>
                                @else
                                    <span class="badge-aman">Aman</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Notifikasi Aktif --}}
    <div class="col-md-5">
        <div class="panel">
            <div class="panel-header">
                <h6>🔔 Peringatan Aktif</h6>
                <a href="{{ route('notifikasi.index') }}"
                   style="font-size:12px;color:#38bdf8;text-decoration:none">
                    Lihat semua →
                </a>
            </div>
            <div class="panel-body">
                @forelse($notifikasis as $n)
                <div class="notif-item">
                    <div class="notif-dot"
                         style="background:{{ $n->tipe=='minimum' ? '#f87171' : ($n->tipe=='kadaluarsa' ? '#4ade80' : '#c084fc') }}">
                    </div>
                    <div style="flex:1">
                        <div style="font-size:12.5px;font-weight:600;color:var(--text-heading)">
                            {{ $n->judul }}
                        </div>
                        <div style="font-size:11.5px;color:var(--text-muted);line-height:1.4;margin-top:2px">
                            {{ Str::limit($n->pesan, 90) }}
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:13px">
                    ✅ Tidak ada peringatan aktif
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart.js tidak baca CSS variable secara otomatis (itu Canvas, bukan DOM/CSS),
// jadi warna teks/grid chart ditentukan manual di sini berdasarkan tema yang
// aktif SAAT HALAMAN DIMUAT. Kalau user toggle tema lalu balik ke halaman ini
// (reload), warnanya otomatis ikut menyesuaikan.
const temaAktif   = document.documentElement.getAttribute('data-theme') || 'dark';
const modeTerang  = temaAktif === 'light';
const chartTeks   = modeTerang ? 'rgba(0,0,0,0.55)' : 'rgba(255,255,255,0.5)';
const chartGrid   = modeTerang ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.05)';

// Grafik Distribusi 6 Bulan
const distribusiData = @json($distribusiPerBulan);
new Chart(document.getElementById('chartDistribusi'), {
    type: 'bar',
    data: {
        labels: distribusiData.map(d => d.bulan),
        datasets: [
            {
                label: 'Distribusi',
                data: distribusiData.map(d => d.jumlah),
                backgroundColor: 'rgba(56,189,248,0.3)',
                borderColor: '#38bdf8',
                borderWidth: 2,
                borderRadius: 6,
            },
            {
                label: 'Stok Masuk',
                data: @json(array_column($masukPerBulan, 'jumlah')),
                backgroundColor: 'rgba(168,85,247,0.3)',
                borderColor: '#c084fc',
                borderWidth: 2,
                borderRadius: 6,
                type: 'line',
                tension: 0.4,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: { color: chartTeks, font: { size: 11 } }
            }
        },
        scales: {
            x: {
                ticks: { color: chartTeks, font: { size: 11 } },
                grid: { color: chartGrid }
            },
            y: {
                ticks: { color: chartTeks, font: { size: 11 } },
                grid: { color: chartGrid },
                beginAtZero: true
            }
        }
    }
});

// Grafik Penerima per Kategori (Donut)
const katData = @json($penerimaPerKategori);
new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: katData.map(k => k.kategori_penerima),
        datasets: [{
            data: katData.map(k => k.total),
            backgroundColor: [
                'rgba(56,189,248,0.8)',
                'rgba(168,85,247,0.8)',
                'rgba(251,191,36,0.8)',
                'rgba(34,197,94,0.8)',
                'rgba(239,68,68,0.8)',
            ],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: chartTeks,
                    font: { size: 11 },
                    padding: 12,
                    usePointStyle: true,
                }
            }
        }
    }
});
</script>
@endpush