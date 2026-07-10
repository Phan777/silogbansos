{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DASHBOARD INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah dasbor alternatif atau dasbor ringkas untuk melihat ringkasan status barang dan transaksi.
Menampilkan angka-angka statistik kunci (KPI Cards) seperti Total Jenis Barang, Total Stok Masuk, Stok Keluar,
serta daftar barang dengan stok menipis agar petugas cepat mengambil tindakan.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e3f2fd">
                <i class="ti ti-box" style="color:#1565c0"></i>
            </div>
            <div>
                <p class="kpi-label">Total Jenis Barang</p>
                <p class="kpi-value">{{ $totalBarang }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e8f5e9">
                <i class="ti ti-arrow-bar-to-down" style="color:#2e7d32"></i>
            </div>
            <div>
                <p class="kpi-label">Transaksi Masuk</p>
                <p class="kpi-value">{{ $totalMasuk }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fff3e0">
                <i class="ti ti-arrow-bar-up" style="color:#e65100"></i>
            </div>
            <div>
                <p class="kpi-label">Distribusi Bulan Ini</p>
                <p class="kpi-value">{{ $distribusiBulanIni }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fdecea">
                <i class="ti ti-bell" style="color:#c62828"></i>
            </div>
            <div>
                <p class="kpi-label">Notifikasi Aktif</p>
                <p class="kpi-value" style="color:#c62828">{{ $totalNotif }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Tabel stok barang --}}
    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6><i class="ti ti-chart-bar"></i> Status Stok Barang</h6>
            </div>
            <div class="card-panel-body p-0">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok Saat Ini</th>
                            <th>Min. Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $b)
                        <tr>
                            <td class="ps-3"><code>{{ $b->kode_barang }}</code></td>
                            <td><strong>{{ $b->nama_barang }}</strong></td>
                            <td>{{ number_format($b->stok_saat_ini) }} {{ $b->satuan }}</td>
                            <td>{{ $b->stok_minimum }}</td>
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

    {{-- Notifikasi terbaru --}}
    <div class="col-md-4">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6><i class="ti ti-bell"></i> Peringatan Aktif</h6>
                <span class="badge bg-danger">{{ $totalNotif }}</span>
            </div>
            <div class="card-panel-body p-0">
                @forelse($notifikasis as $n)
                <div style="padding:12px 16px;border-bottom:1px solid #f0f0f0">
                    <div style="font-size:12px;font-weight:600;color:{{ $n->tipe=='minimum' ? '#c62828' : '#e65100' }}">
                        {{ $n->judul }}
                    </div>
                    <div style="font-size:12px;color:#666;margin-top:2px;line-height:1.4">
                        {{ Str::limit($n->pesan, 80) }}
                    </div>
                </div>
                @empty
                <div style="padding:20px;text-align:center;color:#aaa;font-size:13px">
                    ✅ Tidak ada peringatan aktif
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
