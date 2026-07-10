{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DETAIL DISTRIBUSI INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Bukti Rincian Surat Jalan Pengiriman".
Menampilkan informasi lengkap 1 transaksi distribusi (nomor surat, tanggal pengeluaran, siapa penerimanya,
keterangan pengiriman, serta daftar barang apa saja dan berapa jumlah yang dikirimkan).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Detail ' . $distribusi->no_keluar)

@section('content')

<div class="mb-3">
    <a href="{{ route('distribusi.index') }}" class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali ke Distribusi
    </a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card-panel">
            <div class="card-panel-header"><h6>📋 Info Distribusi</h6></div>
            <div class="card-panel-body">
                <table class="table table-sm mb-0" style="font-size:13px">
                    <tr>
                        <td class="text-muted" width="120">No. Distribusi</td>
                        <td><code class="fw-bold">{{ $distribusi->no_keluar }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Penerima</td>
                        <td><strong>{{ $distribusi->penerima->nama }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>{{ $distribusi->penerima->kategori_penerima }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat</td>
                        <td>{{ $distribusi->penerima->alamat }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $distribusi->tanggal_keluar->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>{{ $distribusi->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dicatat Oleh</td>
                        <td>{{ $distribusi->createdBy->name }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>📦 Detail Pengambilan Batch FIFO</h6>
            </div>
            <div class="card-panel-body p-0">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Batch Diambil</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Diambil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distribusi->details as $d)
                        <tr>
                            <td class="ps-3">
                                <code style="background:#fff8e1;color:#f57f17;padding:2px 8px;border-radius:4px">
                                    {{ $d->batch }}
                                </code>
                            </td>
                            <td><strong>{{ $d->barang->nama_barang }}</strong></td>
                            <td>
                                <strong style="color:#1565c0">
                                    {{ number_format($d->qty) }} {{ $d->barang->satuan }}
                                </strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
