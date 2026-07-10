{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DETAIL STOK MASUK INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Bukti Rincian Surat Terima Barang".
Menampilkan informasi lengkap 1 transaksi penerimaan barang masuk (nomor dokumen, asal pengirim, tanggal terima,
foto surat jalan/bukti, serta daftar rincian barang apa saja beserta batch dan tanggal kedaluwarsanya).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Detail ' . $stokMasuk->no_masuk)

@section('content')

<div class="mb-3">
    <a href="{{ route('stok-masuk.index') }}" class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali ke Stok Masuk
    </a>
</div>

<div class="row g-3">
    {{-- Info Header --}}
    <div class="col-md-4">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <h6>📋 Info Transaksi</h6>
            </div>
            <div class="card-panel-body">
                <table class="table table-sm mb-0" style="font-size:13px">
                    <tr>
                        <td class="text-muted" width="120">No. Transaksi</td>
                        <td><code class="fw-bold">{{ $stokMasuk->no_masuk }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Supplier</td>
                        <td>{{ $stokMasuk->nama_supplier }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Masuk</td>
                        <td>{{ $stokMasuk->tanggal_masuk->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dicatat Oleh</td>
                        <td>{{ $stokMasuk->createdBy->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jumlah Item</td>
                        <td>{{ $stokMasuk->details->count() }} jenis barang</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Bukti Kwitansi</td>
                        <td>
                            @if($stokMasuk->file_kwitansi)
                                <a href="{{ asset('storage/' . $stokMasuk->file_kwitansi) }}" target="_blank" class="badge bg-info text-decoration-none">
                                    <i class="ti ti-file-invoice"></i> Lihat / Unduh
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Detail Batch --}}
    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>📦 Detail Barang & Batch FIFO</h6>
            </div>
            <div class="card-panel-body p-0">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Batch</th>
                            <th>Nama Barang</th>
                            <th>Qty Masuk</th>
                            <th>Sisa Stok</th>
                            <th>Harga Satuan</th>
                            <th>Exp. Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokMasuk->details as $d)
                        <tr>
                            <td class="ps-3">
                                <code style="background:#f0f4ff;color:#3451b2;padding:2px 8px;border-radius:4px">
                                    {{ $d->batch }}
                                </code>
                            </td>
                            <td><strong>{{ $d->barang->nama_barang }}</strong></td>
                            <td>{{ number_format($d->qty) }} {{ $d->barang->satuan }}</td>
                            <td>
                                <strong style="color:{{ $d->qty_sisa > 0 ? '#2e7d32' : '#c62828' }}">
                                    {{ number_format($d->qty_sisa) }} {{ $d->barang->satuan }}
                                </strong>
                            </td>
                            <td>Rp {{ number_format($d->harga) }}</td>
                            <td>
                                @if($d->expire_date)
                                    {{ $d->expire_date->format('d M Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($d->qty_sisa == 0)
                                    <span class="badge-habis">Terdistribusi</span>
                                @elseif($d->qty_sisa < $d->qty)
                                    <span class="badge-min">Sebagian</span>
                                @else
                                    <span class="badge-aman">Penuh</span>
                                @endif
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
