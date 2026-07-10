{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN LAPORAN LOGISTIK INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Pusat Dokumen Resmi" yang sangat penting untuk keperluan akuntabilitas & sidang skripsi.
Halaman ini bisa dibuka oleh Admin, Petugas, dan juga Pimpinan (Kepala Dinas / Pengawas).

Fitur-fitur canggih di halaman ini:
1. Pemilihan Periode (Filter Bulan & Tahun) : Pengguna bisa memilih ingin melihat laporan bulan apa saja.
   Begitu tombol "Tampilkan" diklik, sistem akan membagi tabel menjadi 3 bagian:
   - Tabel Rekap Barang Masuk (beserta kolom lihat foto Bukti Kwitansi yang bisa diklik langsung!).
   - Tabel Rekap Penyaluran / Distribusi Bantuan ke penerima.
   - Tabel Sisa Stok Terakhir di gudang.
2. Tombol Export PDF (`Export PDF`) : Jika Pimpinan meminta dokumen cetak, admin cukup mengklik tombol merah ini!
   Sistem akan otomatis menata semua data tabel tersebut ke dalam format kertas A4 yang rapi dan resmi
   lengkap dengan garis tanda tangan untuk dilaporkan dalam rapat dinas.
====================================================================================================
--}}
@extends(auth()->user()->role === 'pimpinan' ? 'layouts.pimpinan' : 'layouts.app')
@section('title', 'Laporan Logistik')

@section('content')

{{-- Filter Periode --}}
<div class="card-panel mb-4">
    <div class="card-panel-body">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    @foreach(range(1,12) as $b)
                    <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($b)->isoFormat('MMMM') }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    @foreach(range(date('Y')-2, date('Y')) as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="ti ti-filter"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('laporan.pdf', ['bulan'=>$bulan,'tahun'=>$tahun]) }}"
                   class="btn btn-danger btn-sm w-100">
                    <i class="ti ti-file-type-pdf"></i> Export PDF
                </a>
            </div>
        </form>
    </div>
</div>

@php
    $namaBulan = \Carbon\Carbon::createFromDate(null, (int)$bulan, 1)->isoFormat('MMMM');
@endphp

{{-- KPI Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e3f2fd">
                <i class="ti ti-arrow-bar-to-down" style="color:#1565c0"></i>
            </div>
            <div>
                <p class="kpi-label">Transaksi Masuk</p>
                <p class="kpi-value">{{ $ringkasan['total_masuk'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#e8f5e9">
                <i class="ti ti-arrow-bar-up" style="color:#2e7d32"></i>
            </div>
            <div>
                <p class="kpi-label">Distribusi</p>
                <p class="kpi-value">{{ $ringkasan['total_distribusi'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#f3e5f5">
                <i class="ti ti-users" style="color:#6a1b9a"></i>
            </div>
            <div>
                <p class="kpi-label">Penerima Unik</p>
                <p class="kpi-value">{{ $ringkasan['total_penerima'] }}</p>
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
                <p class="kpi-value" style="color:#c62828">{{ $ringkasan['stok_habis'] }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Tab Laporan --}}
<ul class="nav nav-tabs mb-3" id="tabLaporan">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMasuk">
            <i class="ti ti-arrow-bar-to-down"></i> Barang Masuk
            <span class="badge bg-primary ms-1">{{ $stokMasuks->count() }}</span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabDistribusi">
            <i class="ti ti-arrow-bar-up"></i> Distribusi
            <span class="badge bg-success ms-1">{{ $distribusi->count() }}</span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRekap">
            <i class="ti ti-box"></i> Rekap Stok
        </button>
    </li>
</ul>

<div class="tab-content">

    {{-- Tab Barang Masuk --}}
    <div class="tab-pane fade show active" id="tabMasuk">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>Laporan Barang Masuk — {{ $namaBulan }} {{ $tahun }}</h6>
            </div>
            <div class="card-panel-body p-0">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No. Transaksi</th>
                            <th>Supplier</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Total Item</th>
                            <th class="text-center">Kwitansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokMasuks as $sm)
                        <tr>
                            <td class="ps-3"><code>{{ $sm->no_masuk }}</code></td>
                            <td>{{ $sm->nama_supplier }}</td>
                            <td>{{ $sm->tanggal_masuk->format('d M Y') }}</td>
                            <td>
                                @foreach($sm->details as $d)
                                    <div style="font-size:12px">
                                        {{ $d->barang->nama_barang }}:
                                        <strong>{{ number_format($d->qty) }} {{ $d->barang->satuan }}</strong>
                                    </div>
                                @endforeach
                            </td>
                            <td>{{ $sm->details->count() }} jenis</td>
                            <td class="text-center">
                                @if($sm->file_kwitansi)
                                    <button type="button" class="btn btn-sm btn-outline-info py-0 px-2"
                                            onclick="showKwitansiModal('{{ asset('storage/' . $sm->file_kwitansi) }}', '{{ $sm->no_masuk }}', '{{ \Illuminate\Support\Str::endsWith(strtolower($sm->file_kwitansi), '.pdf') ? 'pdf' : 'img' }}')"
                                            title="Lihat Bukti Kwitansi">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                @else
                                    <span class="text-muted" style="font-size:11px;">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada barang masuk pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tab Distribusi --}}
    <div class="tab-pane fade" id="tabDistribusi">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>Laporan Distribusi — {{ $namaBulan }} {{ $tahun }}</h6>
            </div>
            <div class="card-panel-body p-0">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No. Distribusi</th>
                            <th>Penerima</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Barang (Batch FIFO)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distribusi as $d)
                        <tr>
                            <td class="ps-3"><code>{{ $d->no_keluar }}</code></td>
                            <td>
                                <strong>{{ $d->penerima->nama }}</strong><br>
                                <small class="text-muted">{{ $d->penerima->alamat }}</small>
                            </td>
                            <td>
                                <span style="background:#f3e5f5;color:#6a1b9a;padding:2px 8px;border-radius:20px;font-size:11px">
                                    {{ $d->penerima->kategori_penerima }}
                                </span>
                            </td>
                            <td>{{ $d->tanggal_keluar->format('d M Y') }}</td>
                            <td>
                                @foreach($d->details as $item)
                                <div style="font-size:12px">
                                    {{ $item->barang->nama_barang }}:
                                    <strong>{{ number_format($item->qty) }}</strong>
                                    <code style="font-size:10px;color:#888">[{{ $item->batch }}]</code>
                                </div>
                                @endforeach
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada distribusi pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tab Rekap Stok --}}
    <div class="tab-pane fade" id="tabRekap">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>Rekap Stok Barang Saat Ini</h6>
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
                        @foreach($rekapStok as $b)
                        <tr>
                            <td class="ps-3"><code>{{ $b->kode_barang }}</code></td>
                            <td><strong>{{ $b->nama_barang }}</strong></td>
                            <td><strong>{{ number_format($b->stok_saat_ini) }} {{ $b->satuan }}</strong></td>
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

</div>

{{-- Modal Pratinjau Kwitansi --}}
<div class="modal fade" id="modalKwitansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-2">
                <h6 class="modal-title fw-bold" style="font-size:14px">
                    <i class="ti ti-file-invoice"></i> Bukti Kwitansi — <span id="modalKwitansiTitle"></span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4" id="modalKwitansiBody">
                {{-- Konten kwitansi diisi lewat JS --}}
            </div>
            <div class="modal-footer py-2 bg-light d-flex justify-content-between">
                <a href="#" id="btnDownloadKwitansi" class="btn btn-primary btn-sm px-3" download target="_blank">
                    <i class="ti ti-download"></i> Download Kwitansi
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showKwitansiModal(fileUrl, noMasuk, type) {
    document.getElementById('modalKwitansiTitle').textContent = noMasuk;
    const modalBody = document.getElementById('modalKwitansiBody');
    const btnDownload = document.getElementById('btnDownloadKwitansi');
    btnDownload.href = fileUrl;

    if (type === 'pdf') {
        modalBody.innerHTML = `
            <div class="p-5 border rounded bg-light">
                <i class="ti ti-file-text text-danger" style="font-size: 64px;"></i>
                <div class="fw-bold mt-3" style="font-size:16px;">Dokumen PDF Kwitansi / Bukti Transaksi</div>
                <p class="text-muted mb-4">Dokumen tidak dapat dipratinjau langsung dalam modal. Silakan klik tombol di bawah untuk melihat atau mengunduh.</p>
                <a href="${fileUrl}" target="_blank" class="btn btn-outline-danger btn-sm px-4">
                    <i class="ti ti-external-link"></i> Buka PDF di Tab Baru
                </a>
            </div>`;
    } else {
        modalBody.innerHTML = `<img src="${fileUrl}" class="img-fluid rounded border shadow-sm" style="max-height: 70vh; object-fit: contain;">`;
    }

    new bootstrap.Modal(document.getElementById('modalKwitansi')).show();
}
</script>
@endpush