{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN MONITORING STOK REAL-TIME INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Radar Pengawas Kondisi Stok Gudang".
Menampilkan pengelompokan barang berdasarkan warna indikator bahaya:
- Hijau (Aman): Stok mencukupi.
- Kuning (Menipis): Stok mendekati batas minimum.
- Merah (Habis): Stok 0 / kosong di gudang.
Selain itu juga menampilkan daftar rincian batch barang yang mendekati kadaluwarsa supaya tidak terbuang sia-sia.
====================================================================================================
--}}
@extends(auth()->user()->role === 'pimpinan' ? 'layouts.pimpinan' : 'layouts.app')
@section('title', 'Monitoring Stok Real-Time')

@section('content')

{{-- Ringkasan KPI --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e3f2fd">
                <i class="ti ti-box" style="color:#1565c0"></i>
            </div>
            <div>
                <p class="kpi-label">Total Jenis Barang</p>
                <p class="kpi-value">{{ $ringkasan['total'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e8f5e9">
                <i class="ti ti-circle-check" style="color:#2e7d32"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Aman</p>
                <p class="kpi-value" style="color:#2e7d32">
                    {{ $ringkasan['aman'] }}
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fff3e0">
                <i class="ti ti-alert-triangle" style="color:#e65100"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Minimum</p>
                <p class="kpi-value" style="color:#e65100">
                    {{ $ringkasan['minimum'] }}
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fdecea">
                <i class="ti ti-circle-x" style="color:#c62828"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Habis</p>
                <p class="kpi-value" style="color:#c62828">
                    {{ $ringkasan['habis'] }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ===== FILTER & PENCARIAN (server-side, menjangkau semua halaman) ===== --}}
<div class="card-panel mb-3 p-3">
    <form method="GET" action="{{ route('monitoring') }}">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div style="position:relative">
                    <i class="ti ti-search"
                       style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#999;font-size:14px"></i>
                    <input type="text" name="cari" value="{{ $cari }}"
                           class="form-control form-control-sm"
                           style="padding-left:30px"
                           placeholder="Cari kode atau nama barang...">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ (string) $kategoriId === (string) $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-6">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="aman" {{ $status === 'aman' ? 'selected' : '' }}>Aman</option>
                    <option value="minimum" {{ $status === 'minimum' ? 'selected' : '' }}>Minimum</option>
                    <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="ti ti-search"></i> Cari
                </button>
                @if($cari || $kategoriId || $status)
                <a href="{{ route('monitoring') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                    <i class="ti ti-x"></i>
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Pesan kalau hasil filter kosong --}}
@if($barangs->isEmpty())
<div style="text-align:center;padding:40px 20px;color:#aaa;
            background:#fff;border:1px solid #e8ecf0;border-radius:10px;margin-bottom:16px">
    <i class="ti ti-search-off" style="font-size:36px;display:block;margin-bottom:8px;opacity:.4"></i>
    Tidak ada barang yang cocok dengan filter/pencarian.
</div>
@endif

{{-- Tabel per Barang --}}
@foreach($barangs as $b)
<div class="card-panel mb-3">
    <div class="card-panel-header">
        <div style="display:flex;align-items:center;gap:10px">
            <code>{{ $b->kode_barang }}</code>
            <strong>{{ $b->nama_barang }}</strong>
            <span style="background:#f0f4ff;color:#3451b2;
                         padding:2px 10px;border-radius:20px;font-size:11px">
                {{ $b->kategori->nama_kategori }}
            </span>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <span style="font-size:13px;color:#888">Total stok:</span>
            <strong style="font-size:16px;
                color:{{ $b->stok_saat_ini == 0 ? '#c62828'
                       : ($b->stok_saat_ini <= $b->stok_minimum ? '#e65100' : '#2e7d32') }}">
                {{ number_format($b->stok_saat_ini) }} {{ $b->satuan }}
            </strong>
            @if($b->stok_saat_ini == 0)
                <span class="badge-habis">Habis</span>
            @elseif($b->stok_saat_ini <= $b->stok_minimum)
                <span class="badge-min">Minimum</span>
            @else
                <span class="badge-aman">Aman</span>
            @endif
        </div>
    </div>

    {{-- Progress bar --}}
    @php
        $persen = $b->stok_minimum > 0
            ? min(100, ($b->stok_saat_ini / ($b->stok_minimum * 3)) * 100)
            : 0;
        $warna = $b->stok_saat_ini == 0 ? '#ef5350'
               : ($b->stok_saat_ini <= $b->stok_minimum ? '#ff9800' : '#4caf50');
    @endphp
    <div style="height:5px;background:#f0f0f0">
        <div style="height:5px;width:{{ $persen }}%;
                    background:{{ $warna }};transition:width .3s">
        </div>
    </div>

    {{-- Tabel Batch FIFO --}}
    @if($b->batches->count() > 0)
    <div class="card-panel-body p-0">
        <table class="table table-sm mb-0" style="font-size:12px">
            <thead style="background:#f8f9fa">
                <tr>
                    <th class="ps-3" width="40">Urutan FIFO</th>
                    <th>Batch</th>
                    <th>No. Masuk</th>
                    <th>Tgl Masuk</th>
                    <th>Sisa Stok</th>
                    <th>Exp. Date</th>
                    <th>Status Kadaluarsa</th>
                    <th>Prioritas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($b->batches as $idx => $batch)
                <tr style="{{ $idx == 0 ? 'background:#fffde7' : '' }}">
                    <td class="ps-3 text-center">
                        @if($idx == 0)
                            <span style="background:#f9a825;color:#fff;
                                         border-radius:50%;width:22px;height:22px;
                                         display:inline-flex;align-items:center;
                                         justify-content:center;font-size:11px;
                                         font-weight:700">1</span>
                        @else
                            <span style="color:#aaa">{{ $idx + 1 }}</span>
                        @endif
                    </td>
                    <td>
                        <code style="background:{{ $idx == 0 ? '#fff8e1' : '#f5f5f5' }};
                                     color:{{ $idx == 0 ? '#f57f17' : '#555' }};
                                     padding:2px 8px;border-radius:4px">
                            {{ $batch->batch }}
                        </code>
                    </td>
                    <td>{{ $batch->no_masuk }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($batch->tanggal_masuk)->format('d M Y') }}
                    </td>
                    <td>
                        <strong>{{ number_format($batch->qty_sisa) }} {{ $b->satuan }}</strong>
                    </td>
                    <td>
                        @if($batch->expire_date)
                            {{ \Carbon\Carbon::parse($batch->expire_date)->format('d M Y') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $sisaHari = $batch->expire_date
                                ? now()->diffInDays(
                                    \Carbon\Carbon::parse($batch->expire_date), false)
                                : null;
                        @endphp
                        @if($sisaHari === null)
                            <span style="color:#aaa;font-size:11px">—</span>
                        @elseif($sisaHari < 0)
                            <span style="background:#fdecea;color:#c62828;
                                         padding:2px 9px;border-radius:20px;
                                         font-size:11px;font-weight:600">
                                💀 {{ abs((int)$sisaHari) }} hari lalu
                            </span>
                        @elseif($sisaHari <= 7)
                            <span style="background:#fff3e0;color:#e65100;
                                         padding:2px 9px;border-radius:20px;
                                         font-size:11px;font-weight:600">
                                🚨 {{ (int)$sisaHari }} hari lagi
                            </span>
                        @elseif($sisaHari <= 30)
                            <span style="background:#fff8e1;color:#f57f17;
                                         padding:2px 9px;border-radius:20px;
                                         font-size:11px">
                                ⚠️ {{ (int)$sisaHari }} hari lagi
                            </span>
                        @else
                            <span style="background:#e8f5e9;color:#2e7d32;
                                         padding:2px 9px;border-radius:20px;
                                         font-size:11px">
                                ✅ Aman
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($idx == 0)
                            <span style="background:#fff8e1;color:#f57f17;
                                         padding:2px 10px;border-radius:20px;
                                         font-size:11px;font-weight:600">
                                ← Keluar Pertama
                            </span>
                        @else
                            <span class="text-muted" style="font-size:11px">
                                Antrian {{ $idx + 1 }}
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="padding:14px 18px;font-size:13px;color:#aaa">
        Tidak ada stok tersedia untuk barang ini.
    </div>
    @endif

</div>
@endforeach

{{-- Pagination --}}
<div style="background:#fff;border:1px solid #e8ecf0;
            border-radius:10px;overflow:hidden">
    <x-pagination :paginator="$barangs" />
</div>

@endsection