{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN NOTIFIKASI & PERINGATAN INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Kotak Pesan Peringatan / Alarm Sistem".
Di sini admin, petugas, maupun pimpinan bisa melihat semua pesan darurat yang dibuat oleh sistem secara otomatis,
seperti peringatan stok barang yang sudah mencapai batas minimum atau info batch barang yang hampir kedaluwarsa.
Ada tombol "Tandai Dibaca" supaya pesan yang sudah dibereskan bisa ditandai selesai.
====================================================================================================
--}}
@extends(auth()->user()->role === 'pimpinan' ? 'layouts.pimpinan' : 'layouts.app')
@section('title', 'Notifikasi & Peringatan')

@section('content')

{{-- KPI Notifikasi --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fdecea">
                <i class="ti ti-bell" style="color:#c62828"></i>
            </div>
            <div>
                <p class="kpi-label">Total Peringatan</p>
                <p class="kpi-value" style="color:#c62828">{{ $totalUnread }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fff3e0">
                <i class="ti ti-alert-triangle" style="color:#e65100"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Minimum/Habis</p>
                <p class="kpi-value" style="color:#e65100">{{ $totalMinimum }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#f3e5f5">
                <i class="ti ti-clock" style="color:#6a1b9a"></i>
            </div>
            <div>
                <p class="kpi-label">Stok Lama</p>
                <p class="kpi-value" style="color:#6a1b9a">{{ $totalLama }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e8f5e9">
                <i class="ti ti-calendar-off" style="color:#2e7d32"></i>
            </div>
            <div>
                <p class="kpi-label">Mendekati Kadaluarsa</p>
                <p class="kpi-value" style="color:#2e7d32">{{ $totalKadaluarsa }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Tombol tandai semua --}}
@if($totalUnread > 0)
<div class="mb-3 text-end">
    <form action="{{ route('notifikasi.read-all') }}" method="POST" class="d-inline">
        @csrf
        <button class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-checks"></i> Tandai Semua Dibaca
        </button>
    </form>
</div>
@endif

{{-- Daftar Notifikasi --}}
<div class="card-panel">
    <div class="card-panel-header">
        <h6><i class="ti ti-bell"></i> Log Peringatan Otomatis</h6>
        <span style="font-size:12px;color:#888">Diperbarui setiap kali halaman dibuka</span>
    </div>
    <div class="card-panel-body p-0">
        @forelse($notifikasis as $n)
        <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 18px;
                    border-bottom:1px solid #f0f0f0;
                    background:{{ $n->status == 'unread' ? '#fffbf0' : '#fff' }}">

            {{-- Ikon tipe --}}
            <div style="width:38px;height:38px;border-radius:50%;display:flex;align-items:center;
                        justify-content:center;flex-shrink:0;font-size:17px;
                        background:{{ $n->tipe == 'minimum' ? '#fdecea' : ($n->tipe == 'kadaluarsa' ? '#e8f5e9' : '#f3e5f5') }}">
                {{ $n->tipe == 'minimum' ? '📉' : ($n->tipe == 'kadaluarsa' ? '📅' : '⏳') }}
            </div>

            {{-- Konten --}}
            <div style="flex:1">
                <div style="font-size:13px;font-weight:600;color:{{ $n->tipe == 'minimum' ? '#c62828' : ($n->tipe == 'kadaluarsa' ? '#2e7d32' : '#6a1b9a') }}">
                    {{ $n->judul }}
                    @if($n->status == 'unread')
                        <span style="background:#1565c0;color:#fff;font-size:10px;padding:1px 7px;border-radius:20px;margin-left:6px;font-weight:500">Baru</span>
                    @endif
                </div>
                <div style="font-size:12.5px;color:#555;margin-top:3px;line-height:1.5">
                    {{ $n->pesan }}
                </div>
                <div style="font-size:11px;color:#aaa;margin-top:4px">
                    {{ $n->created_at->format('d M Y H:i') }}
                </div>
            </div>

            {{-- Tombol tandai dibaca --}}
            @if($n->status == 'unread')
            <form action="{{ route('notifikasi.read', $n->id) }}" method="POST">
                @csrf @method('PATCH')
                <button class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:11px;white-space:nowrap">
                    Tandai Dibaca
                </button>
            </form>
            @endif
        </div>
        @empty
        <div style="padding:40px;text-align:center;color:#aaa">
            <div style="font-size:40px;margin-bottom:10px">✅</div>
            <div style="font-size:14px">Tidak ada peringatan. Semua kondisi logistik dalam batas aman.</div>
        </div>
        @endforelse
    </div>
</div>

@endsection