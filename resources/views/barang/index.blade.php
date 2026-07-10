{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DATA BARANG INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Katalog Utama" tempat admin dan petugas melihat seluruh daftar jenis barang bantuan sosial
yang dimiliki oleh Dinas Sosial (seperti Beras, Minyak Goreng, Selimut, dll).
Di halaman ini petugas bisa melihat sisa stok masing-masing barang, status batch kedaluwarsanya, menambah
barang baru, serta mengedit atau melihat riwayat keluar-masuk setiap barang.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">Data Barang</h5>
        <small class="text-muted">Kelola data barang dan status batch logistik</small>
    </div>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
        <i class="ti ti-plus"></i> Tambah Barang
    </a>
    @endif
</div>

{{-- Tabel Daftar Barang --}}
<div class="card-panel mb-3">
    <div class="card-panel-body p-0">
        <table class="table table-custom table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3" width="40">No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Stok Saat Ini</th>
                    <th>Min. Stok</th>
                    <th>Status Stok</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $b)

                {{-- Baris Barang --}}
                <tr>
                    <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                    <td><code>{{ $b->kode_barang }}</code></td>
                    <td><strong>{{ $b->nama_barang }}</strong></td>
                    <td>
                        <span style="background:#f0f4ff;color:#3451b2;
                                     padding:2px 10px;border-radius:20px;font-size:12px">
                            {{ $b->kategori->nama_kategori }}
                        </span>
                    </td>
                    <td>{{ $b->satuan }}</td>
                    <td><strong>{{ number_format($b->stok_saat_ini) }}</strong></td>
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
                    <td>
                        <div style="display:flex;gap:4px">
                            {{-- Tombol expand batch --}}
                            <button
                                class="btn btn-sm btn-outline-info py-0 px-2"
                                onclick="toggleBatch({{ $b->id }})"
                                id="btn-batch-{{ $b->id }}"
                                title="Lihat detail batch">
                                <i class="ti ti-layers-subtract"></i>
                            </button>

                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('barang.edit', $b->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2"
                               title="Edit barang">
                                <i class="ti ti-edit"></i>
                            </a>
                            <button
                                class="btn btn-sm btn-outline-danger py-0 px-2"
                                onclick="bukaModalHapus({{ $b->id }}, '{{ addslashes($b->nama_barang) }}')"
                                title="Hapus barang / batch">
                                <i class="ti ti-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>

                {{-- Panel Detail Batch --}}
                <tr id="panel-batch-{{ $b->id }}" style="display:none">
                    <td colspan="9" style="padding:0;background:#f8fafc;border-top:none">
                        <div style="padding:16px 20px;
                                    border-top:2px solid #e3f2fd;
                                    border-bottom:2px solid #e3f2fd">

                            {{-- Header panel --}}
                            <div style="display:flex;justify-content:space-between;
                                        align-items:center;margin-bottom:12px">
                                <div style="display:flex;align-items:center;gap:8px">
                                    <i class="ti ti-layers-subtract"
                                       style="color:#1565c0;font-size:16px"></i>
                                    <span style="font-size:13px;font-weight:600;color:#1a2942">
                                        Detail Batch — {{ $b->nama_barang }}
                                    </span>
                                    <span style="font-size:12px;color:#888">
                                        ({{ $b->stokMasukDetails->where('qty_sisa','>',0)->count() }} batch aktif)
                                    </span>
                                </div>
                                @if(auth()->user()->role === 'admin')
                                <span style="background:#fdecea;color:#c62828;
                                             padding:3px 12px;border-radius:20px;
                                             font-size:11px;font-weight:600">
                                    🔐 Mode Edit — Admin
                                </span>
                                @else
                                <span style="background:#e3f2fd;color:#1565c0;
                                             padding:3px 12px;border-radius:20px;
                                             font-size:11px;font-weight:600">
                                    👁️ Mode Lihat — {{ ucfirst(auth()->user()->role) }}
                                </span>
                                @endif
                            </div>

                            {{-- Data batch --}}
                            @php
                                $batches = $b->stokMasukDetails()
                                    ->join('stok_masuks',
                                        'stok_masuk_details.stok_masuk_id',
                                        '=', 'stok_masuks.id')
                                    ->orderBy('stok_masuks.tanggal_masuk', 'asc')
                                    ->select(
                                        'stok_masuk_details.*',
                                        'stok_masuks.tanggal_masuk as tgl_masuk',
                                        'stok_masuks.no_masuk as no_sm'
                                    )
                                    ->get();
                            @endphp

                            @if($batches->count() > 0)
                            <div style="overflow-x:auto">
                            <table class="table table-sm mb-0"
                                   style="background:#fff;border-radius:8px;
                                          overflow:hidden;font-size:12.5px;
                                          border:1px solid #e8ecf0">
                                <thead style="background:#1a2942;color:#fff">
                                    <tr>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Urutan</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Batch</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">No. Masuk</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Tgl Masuk</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Qty Masuk</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Sisa Stok</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Exp. Date</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Status Kadaluarsa</th>
                                        <th style="padding:9px 12px;font-size:11px;font-weight:500;white-space:nowrap">Status Batch</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($batches as $idx => $d)
                                    @php
                                        $info     = $d->infoStatus();
                                        $sisaHari = $d->sisaHariKadaluarsa();
                                        $statExp  = $d->statusKadaluarsa();
                                        $isFirst  = $idx === 0 && $d->qty_sisa > 0;
                                    @endphp
                                    <tr id="baris-batch-{{ $d->id }}"
                                        style="
                                            background:{{ $isFirst ? '#fffde7' : '#fff' }};
                                            opacity:{{ in_array($d->status ?? 'aktif', ['kadaluarsa','rusak','ditarik']) ? '0.6' : '1' }};
                                            transition: background .2s;
                                        ">

                                        {{-- Urutan FIFO --}}
                                        <td style="padding:9px 12px;text-align:center">
                                            @if($isFirst)
                                                <span style="background:#f9a825;color:#fff;
                                                             border-radius:50%;width:22px;height:22px;
                                                             display:inline-flex;align-items:center;
                                                             justify-content:center;font-size:11px;
                                                             font-weight:700">1</span>
                                            @elseif($d->qty_sisa > 0)
                                                <span style="color:#aaa;font-size:12px">{{ $idx + 1 }}</span>
                                            @else
                                                <span style="color:#ddd;font-size:11px">—</span>
                                            @endif
                                        </td>

                                        {{-- Batch --}}
                                        <td style="padding:9px 12px">
                                            <code style="
                                                background:{{ $isFirst ? '#fff8e1' : '#f0f4ff' }};
                                                color:{{ $isFirst ? '#f57f17' : '#3451b2' }};
                                                padding:2px 8px;border-radius:4px;font-size:11px">
                                                {{ $d->batch }}
                                            </code>
                                            @if($isFirst)
                                            <span style="background:#fff8e1;color:#f57f17;
                                                         font-size:9px;padding:1px 5px;
                                                         border-radius:20px;margin-left:3px;
                                                         font-weight:600">FIFO ↑</span>
                                            @endif
                                        </td>

                                        {{-- No Masuk --}}
                                        <td style="padding:9px 12px;color:#888;font-size:12px">
                                            {{ $d->no_sm }}
                                        </td>

                                        {{-- Tgl Masuk --}}
                                        <td style="padding:9px 12px;white-space:nowrap">
                                            {{ \Carbon\Carbon::parse($d->tgl_masuk)->format('d M Y') }}
                                        </td>

                                        {{-- Qty Masuk --}}
                                        <td style="padding:9px 12px">
                                            {{ number_format($d->qty) }} {{ $b->satuan }}
                                        </td>

                                        {{-- Sisa Stok --}}
                                        <td style="padding:9px 12px">
                                            <strong style="color:{{ $d->qty_sisa > 0 ? '#2e7d32' : '#c62828' }}">
                                                {{ number_format($d->qty_sisa) }} {{ $b->satuan }}
                                            </strong>
                                        </td>

                                        {{-- Exp Date --}}
                                        <td style="padding:9px 12px;white-space:nowrap">
                                            @if($d->expire_date)
                                                <span style="
                                                    color:{{ $sisaHari !== null && $sisaHari < 0 ? '#c62828'
                                                           : ($sisaHari !== null && $sisaHari <= 7 ? '#e65100' : '#555') }};
                                                    font-weight:{{ $sisaHari !== null && $sisaHari <= 7 ? '700' : '400' }}">
                                                    {{ $d->expire_date->format('d M Y') }}
                                                </span>
                                            @else
                                                <span style="color:#aaa">—</span>
                                            @endif
                                        </td>

                                        {{-- Status Kadaluarsa --}}
                                        <td style="padding:9px 12px;white-space:nowrap">
                                            @if($statExp === 'tidak_ada')
                                                <span style="color:#aaa;font-size:11px">—</span>
                                            @elseif($statExp === 'kadaluarsa')
                                                <span style="background:#fdecea;color:#c62828;
                                                             padding:2px 9px;border-radius:20px;
                                                             font-size:11px;font-weight:600">
                                                    💀 {{ abs((int)$sisaHari) }} hari lalu
                                                </span>
                                            @elseif($statExp === 'kritis')
                                                <span style="background:#fff3e0;color:#e65100;
                                                             padding:2px 9px;border-radius:20px;
                                                             font-size:11px;font-weight:600">
                                                    🚨 {{ (int)$sisaHari }} hari lagi
                                                </span>
                                            @elseif($statExp === 'mendekat')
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

                                        {{-- Status Batch --}}
                                        <td style="padding:9px 12px;white-space:nowrap">
                                            @if(auth()->user()->role === 'admin')
                                                <div style="display:flex;align-items:center;gap:5px">
                                                    <button
                                                        id="badge-{{ $d->id }}"
                                                        onclick="bukaModalStatus(
                                                            {{ $d->id }},
                                                            '{{ $d->batch }}',
                                                            '{{ $d->status ?? 'aktif' }}'
                                                        )"
                                                        style="
                                                            background:{{ $info['bg'] }};
                                                            color:{{ $info['warna'] }};
                                                            border:1.5px solid {{ $info['warna'] }};
                                                            padding:3px 10px;border-radius:20px;
                                                            font-size:11px;font-weight:600;
                                                            cursor:pointer;
                                                            display:inline-flex;
                                                            align-items:center;gap:4px;
                                                            transition:all .15s;
                                                            white-space:nowrap;
                                                        "
                                                        title="Klik untuk ubah status"
                                                    >
                                                        {{ $info['icon'] }} {{ $info['label'] }}
                                                        <i class="ti ti-pencil"
                                                           style="font-size:10px;opacity:.7"></i>
                                                    </button>
                                                    <button
                                                        onclick="hapusBatchLangsung(
                                                            {{ $d->id }},
                                                            '{{ $d->batch }}'
                                                        )"
                                                        style="
                                                            background:#fdecea;color:#c62828;
                                                            border:1px solid #e57373;
                                                            width:28px;height:28px;
                                                            border-radius:6px;
                                                            display:inline-flex;
                                                            align-items:center;
                                                            justify-content:center;
                                                            cursor:pointer;flex-shrink:0;
                                                            transition:all .15s;
                                                        "
                                                        title="Hapus batch {{ $d->batch }}"
                                                        onmouseover="this.style.background='#c62828';this.style.color='#fff'"
                                                        onmouseout="this.style.background='#fdecea';this.style.color='#c62828'"
                                                    >
                                                        <i class="ti ti-trash" style="font-size:12px"></i>
                                                    </button>
                                                </div>
                                            @else
                                                <span style="
                                                    background:{{ $info['bg'] }};
                                                    color:{{ $info['warna'] }};
                                                    border:1px solid {{ $info['warna'] }}40;
                                                    padding:3px 10px;border-radius:20px;
                                                    font-size:11px;font-weight:600;
                                                    display:inline-flex;
                                                    align-items:center;gap:4px;">
                                                    {{ $info['icon'] }} {{ $info['label'] }}
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>

                            @else
                            <div style="text-align:center;padding:24px;
                                        color:#aaa;font-size:13px">
                                <i class="ti ti-box-off"
                                   style="font-size:28px;display:block;
                                          margin-bottom:8px;opacity:.3"></i>
                                Belum ada batch untuk barang ini.
                                <br>
                                <a href="{{ route('stok-masuk.create') }}"
                                   class="btn btn-sm btn-outline-primary mt-2"
                                   style="font-size:12px">
                                    + Catat Stok Masuk
                                </a>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="ti ti-box-off"
                           style="font-size:32px;display:block;
                                  margin-bottom:8px;opacity:.3"></i>
                        Belum ada data barang.
                        @if(auth()->user()->role === 'admin')
                        <br>
                        <a href="{{ route('barang.create') }}"
                           class="btn btn-sm btn-outline-primary mt-2">
                            + Tambah Barang Pertama
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== MODAL HAPUS BARANG / BATCH ===== --}}
@if(auth()->user()->role === 'admin')
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content"
             style="border-radius:12px;overflow:hidden;border:none">
            <div class="modal-header py-2 px-3"
                 style="background:#c62828;border:none">
                <div>
                    <h6 class="modal-title mb-0"
                        style="color:#fff;font-size:14px">
                        🗑️ Hapus Data
                    </h6>
                    <small id="labelHapusBarang"
                           style="color:rgba(255,255,255,0.6);font-size:11px">
                    </small>
                </div>
                <button type="button"
                        class="btn-close btn-close-white btn-sm"
                        data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body p-3">

                {{-- Hapus batch tertentu --}}
                <div style="margin-bottom:12px">
                    <div style="font-size:12px;font-weight:600;color:#333;
                                margin-bottom:8px;display:flex;
                                align-items:center;gap:6px">
                        <i class="ti ti-layers-subtract"
                           style="color:#1565c0"></i>
                        Hapus Batch Tertentu
                    </div>
                    <div id="daftarBatchHapus"
                         style="display:flex;flex-direction:column;gap:5px;
                                max-height:220px;overflow-y:auto">
                        <div style="text-align:center;padding:14px;
                                    color:#aaa;font-size:12px">
                            <span class="spinner-border spinner-border-sm me-1">
                            </span>
                            Memuat batch...
                        </div>
                    </div>
                </div>

                <div style="height:1px;background:#f0f0f0;margin:12px 0"></div>

                {{-- Hapus semua --}}
                <div>
                    <div style="font-size:12px;font-weight:600;color:#c62828;
                                margin-bottom:6px;display:flex;
                                align-items:center;gap:6px">
                        <i class="ti ti-alert-triangle"></i>
                        Hapus Semua (Barang + Semua Batch)
                    </div>
                    <p style="font-size:11px;color:#999;
                              margin-bottom:8px;line-height:1.5">
                        ⚠️ Menghapus barang beserta seluruh batch
                        dan riwayat stoknya secara permanen.
                    </p>
                    <button
                        onclick="hapusSemuaBarang()"
                        style="
                            width:100%;padding:9px;border-radius:8px;
                            background:#fdecea;color:#c62828;
                            border:1.5px solid #e57373;
                            font-size:12px;font-weight:600;
                            cursor:pointer;transition:all .15s;
                        "
                        onmouseover="this.style.background='#c62828';this.style.color='#fff'"
                        onmouseout="this.style.background='#fdecea';this.style.color='#c62828'"
                    >
                        <i class="ti ti-trash"></i>
                        Hapus Barang Beserta Semua Batch
                    </button>
                </div>
            </div>
            <div class="modal-footer py-2"
                 style="border-top:1px solid #f0f0f0">
                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODAL EDIT STATUS ===== --}}
<div class="modal fade" id="modalEditStatus" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content"
             style="border-radius:12px;overflow:hidden;border:none">
            <div class="modal-header py-2 px-3"
                 style="background:#1a2942;border:none">
                <div>
                    <h6 class="modal-title mb-0"
                        style="color:#fff;font-size:14px">
                        🔐 Ubah Status Batch
                    </h6>
                    <small id="labelBatch"
                           style="color:rgba(255,255,255,0.45);
                                  font-size:11px">
                    </small>
                </div>
                <button type="button"
                        class="btn-close btn-close-white btn-sm"
                        data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body p-3">
                <p style="font-size:11px;color:#999;margin-bottom:10px">
                    Pilih status baru untuk batch ini:
                </p>
                <div style="display:flex;flex-direction:column;gap:7px">
                    @foreach(\App\Models\StokMasukDetail::daftarStatus() as $key => $info)
                    <button
                        class="status-opt"
                        data-val="{{ $key }}"
                        onclick="pilihStatusModal('{{ $key }}')"
                        style="
                            display:flex;align-items:center;gap:10px;
                            padding:10px 14px;border-radius:8px;
                            border:1.5px solid {{ $info['warna'] }}40;
                            background:{{ $info['bg'] }};
                            color:{{ $info['warna'] }};
                            cursor:pointer;font-size:13px;font-weight:600;
                            text-align:left;width:100%;transition:all .15s;
                        "
                    >
                        <span style="font-size:18px;flex-shrink:0">
                            {{ $info['icon'] }}
                        </span>
                        <div style="flex:1">
                            <div>{{ $info['label'] }}</div>
                            <div style="font-size:10px;font-weight:400;
                                        opacity:.65;margin-top:1px">
                                @if($key==='aktif')
                                    Siap didistribusikan
                                @elseif($key==='kadaluarsa')
                                    Masa berlaku sudah habis
                                @elseif($key==='rusak')
                                    Tidak dapat digunakan
                                @elseif($key==='karantina')
                                    Sedang dalam pemeriksaan
                                @elseif($key==='ditarik')
                                    Ditarik dari peredaran
                                @endif
                            </div>
                        </div>
                        <i class="ti ti-check check-mark"
                           style="display:none;font-size:15px;flex-shrink:0">
                        </i>
                    </button>
                    @endforeach
                </div>
                <div class="mt-3">
                    <label style="font-size:12px;color:#666;
                                  display:block;margin-bottom:4px">
                        Keterangan
                        <span style="color:#aaa">(opsional)</span>
                    </label>
                    <input type="text"
                           id="inputKet"
                           class="form-control form-control-sm"
                           placeholder="cth: Barang rusak saat pengiriman">
                </div>
            </div>
            <div class="modal-footer py-2"
                 style="border-top:1px solid #f0f0f0">
                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button"
                        class="btn btn-primary btn-sm"
                        id="btnSimpan"
                        disabled
                        onclick="simpanStatusBatch()">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ===== SEMUA JAVASCRIPT LANGSUNG DI SINI ===== --}}
<script>
// Ambil CSRF token
const CSRF = document.querySelector('meta[name="csrf-token"]')
                      ?.getAttribute('content');

// ============ TOGGLE PANEL BATCH ============
function toggleBatch(id) {
    const panel  = document.getElementById('panel-batch-' + id);
    const btn    = document.getElementById('btn-batch-' + id);
    const isOpen = panel.style.display !== 'none';

    // Tutup semua panel
    document.querySelectorAll('[id^="panel-batch-"]').forEach(p => {
        p.style.display = 'none';
    });
    document.querySelectorAll('[id^="btn-batch-"]').forEach(b => {
        b.style.background  = '';
        b.style.color       = '';
        b.style.borderColor = '';
    });

    // Buka panel yang diklik (toggle)
    if (!isOpen) {
        panel.style.display  = '';
        btn.style.background  = '#e3f2fd';
        btn.style.color       = '#1565c0';
        btn.style.borderColor = '#1565c0';
        setTimeout(() => {
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 50);
    }
}

// ============ VARIABEL MODAL STATUS ============
let activeDetailId = null;
let statusTerpilih = null;
let modalStatusObj = null;

// ============ BUKA MODAL EDIT STATUS ============
function bukaModalStatus(id, batch, statusSkrg) {
    activeDetailId = id;
    statusTerpilih = null;

    document.getElementById('labelBatch').textContent = 'Batch: ' + batch;
    document.getElementById('inputKet').value = '';
    document.getElementById('btnSimpan').disabled = true;

    document.querySelectorAll('.status-opt').forEach(btn => {
        btn.style.borderWidth = '1.5px';
        btn.style.transform   = 'scale(1)';
        btn.querySelector('.check-mark').style.display = 'none';
    });

    const skrg = document.querySelector(`.status-opt[data-val="${statusSkrg}"]`);
    if (skrg) skrg.querySelector('.check-mark').style.display = 'inline';

    modalStatusObj = new bootstrap.Modal(
        document.getElementById('modalEditStatus')
    );
    modalStatusObj.show();
}

// ============ PILIH STATUS ============
function pilihStatusModal(val) {
    statusTerpilih = val;

    document.querySelectorAll('.status-opt').forEach(btn => {
        btn.style.borderWidth = '1.5px';
        btn.style.transform   = 'scale(1)';
        btn.querySelector('.check-mark').style.display = 'none';
    });

    const dipilih = document.querySelector(`.status-opt[data-val="${val}"]`);
    if (dipilih) {
        dipilih.style.borderWidth = '2.5px';
        dipilih.style.transform   = 'scale(1.02)';
        dipilih.querySelector('.check-mark').style.display = 'inline';
    }

    document.getElementById('btnSimpan').disabled = false;
}

// ============ SIMPAN STATUS BATCH ============
function simpanStatusBatch() {
    if (!activeDetailId || !statusTerpilih) return;

    const btn = document.getElementById('btnSimpan');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
    btn.disabled  = true;

    fetch(`/status-batch/${activeDetailId}`, {
        method  : 'PATCH',
        headers : {
            'Content-Type' : 'application/json',
            'X-CSRF-TOKEN' : CSRF,
            'Accept'       : 'application/json',
        },
        body: JSON.stringify({
            status     : statusTerpilih,
            keterangan : document.getElementById('inputKet').value,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('badge-' + activeDetailId);
            if (badge) {
                const info = data.info;
                badge.innerHTML         = `${info.icon} ${info.label} <i class="ti ti-pencil" style="font-size:10px;opacity:.7"></i>`;
                badge.style.background  = info.bg;
                badge.style.color       = info.warna;
                badge.style.borderColor = info.warna;
            }
            toast(data.message, true);
            modalStatusObj.hide();
        } else {
            toast(data.message, false);
        }
    })
    .catch(err => toast('Koneksi gagal: ' + err.message, false))
    .finally(() => {
        btn.innerHTML = '<i class="ti ti-check"></i> Simpan Perubahan';
        btn.disabled  = false;
    });
}

// ============ HAPUS BATCH LANGSUNG (dari tabel) ============
function hapusBatchLangsung(id, namaBatch) {
    if (!confirm(
        `Yakin hapus batch "${namaBatch}"?\n\n` +
        `Batch yang sudah digunakan distribusi tidak bisa dihapus.`
    )) return;

    fetch(`/status-batch/${id}`, {
        method  : 'DELETE',
        headers : { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const baris = document.getElementById('baris-batch-' + id);
            if (baris) {
                baris.style.transition = 'opacity .3s, transform .3s';
                baris.style.opacity    = '0';
                baris.style.transform  = 'translateX(30px)';
                setTimeout(() => baris.remove(), 320);
            }
            toast(data.message, true);
        } else {
            toast(data.message, false);
        }
    })
    .catch(() => toast('Koneksi gagal.', false));
}

// ============ VARIABEL MODAL HAPUS ============
let activeBarangId   = null;
let activeBarangNama = null;
let modalHapusObj    = null;

// ============ BUKA MODAL HAPUS BARANG ============
function bukaModalHapus(barangId, namaBarang) {
    activeBarangId   = barangId;
    activeBarangNama = namaBarang;

    document.getElementById('labelHapusBarang').textContent = namaBarang;
    document.getElementById('daftarBatchHapus').innerHTML = `
        <div style="text-align:center;padding:14px;color:#aaa;font-size:12px">
            <span class="spinner-border spinner-border-sm me-1"></span>
            Memuat batch...
        </div>`;

    modalHapusObj = new bootstrap.Modal(
        document.getElementById('modalHapus')
    );
    modalHapusObj.show();

    muatDaftarBatch(barangId);
}

// ============ MUAT DAFTAR BATCH ============
function muatDaftarBatch(barangId) {
    fetch(`/barang/${barangId}/batches`, {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(r => r.json())
    .then(data => {
        const k = document.getElementById('daftarBatchHapus');

        if (data.batches.length === 0) {
            k.innerHTML = `
                <div style="text-align:center;padding:14px;
                            color:#aaa;font-size:12px">
                    Tidak ada batch untuk barang ini.
                </div>`;
            return;
        }

        k.innerHTML = data.batches.map(b => `
            <div id="item-batch-${b.id}"
                 style="display:flex;align-items:center;
                        justify-content:space-between;
                        padding:8px 10px;border-radius:8px;
                        border:1px solid #e8ecf0;
                        background:#fff;font-size:12px;
                        margin-bottom:2px">
                <div style="flex:1;min-width:0">
                    <code style="background:#f0f4ff;color:#3451b2;
                                 padding:1px 7px;border-radius:4px;
                                 font-size:11px">${b.batch}</code>
                    <span style="color:#888;margin-left:6px;font-size:11px">
                        ${b.tgl_masuk}
                    </span>
                    <span style="color:#555;margin-left:6px;font-size:11px">
                        Sisa: <strong>${b.qty_sisa}</strong>
                    </span>
                    ${b.sudah_distribusi
                        ? `<span style="background:#fff3e0;color:#e65100;
                                        padding:1px 7px;border-radius:20px;
                                        font-size:10px;margin-left:4px;
                                        display:inline-block">
                                Sudah distribusi
                           </span>`
                        : ''}
                </div>
                <button
                    onclick="hapusBatchDariModal(${b.id}, '${b.batch}')"
                    ${b.sudah_distribusi
                        ? 'disabled title="Tidak bisa hapus — sudah digunakan distribusi"'
                        : ''}
                    style="
                        background:${b.sudah_distribusi ? '#f5f5f5' : '#fdecea'};
                        color:${b.sudah_distribusi ? '#aaa' : '#c62828'};
                        border:1px solid ${b.sudah_distribusi ? '#ddd' : '#e57373'};
                        padding:4px 12px;border-radius:6px;
                        font-size:11px;font-weight:600;
                        cursor:${b.sudah_distribusi ? 'not-allowed' : 'pointer'};
                        white-space:nowrap;flex-shrink:0;
                        margin-left:8px;transition:all .15s;
                    "
                >
                    <i class="ti ti-trash" style="font-size:11px"></i> Hapus
                </button>
            </div>
        `).join('');
    })
    .catch(() => {
        document.getElementById('daftarBatchHapus').innerHTML = `
            <div style="color:#c62828;font-size:12px;padding:8px">
                Gagal memuat batch.
            </div>`;
    });
}

// ============ HAPUS BATCH DARI MODAL ============
function hapusBatchDariModal(id, namaBatch) {
    if (!confirm(`Yakin hapus batch "${namaBatch}"?`)) return;

    fetch(`/status-batch/${id}`, {
        method  : 'DELETE',
        headers : { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Hapus dari list di modal
            const item = document.getElementById('item-batch-' + id);
            if (item) {
                item.style.transition = 'opacity .2s';
                item.style.opacity    = '0';
                setTimeout(() => item.remove(), 220);
            }
            // Hapus dari tabel juga kalau panel terbuka
            const baris = document.getElementById('baris-batch-' + id);
            if (baris) {
                baris.style.transition = 'opacity .3s';
                baris.style.opacity    = '0';
                setTimeout(() => baris.remove(), 320);
            }
            toast(data.message, true);
        } else {
            toast(data.message, false);
        }
    })
    .catch(() => toast('Koneksi gagal.', false));
}

// ============ HAPUS SEMUA BARANG ============
function hapusSemuaBarang() {
    if (!confirm(
        `PERHATIAN!\n\n` +
        `Hapus "${activeBarangNama}" beserta SEMUA batch?\n\n` +
        `Tindakan ini tidak bisa dibatalkan!`
    )) return;

    const form    = document.createElement('form');
    form.method   = 'POST';
    form.action   = `/barang/${activeBarangId}`;
    form.innerHTML = `
        <input type="hidden" name="_token"  value="${CSRF}">
        <input type="hidden" name="_method" value="DELETE">`;
    document.body.appendChild(form);
    form.submit();
}

// ============ TOAST ============
function toast(pesan, sukses) {
    const lama = document.getElementById('toastCustom');
    if (lama) lama.remove();

    const el  = document.createElement('div');
    el.id     = 'toastCustom';
    el.innerHTML = `
        <div style="
            position:fixed;bottom:24px;right:24px;z-index:99999;
            background:${sukses ? '#1a2942' : '#c62828'};
            color:#fff;padding:13px 20px;border-radius:10px;
            font-size:13px;box-shadow:0 4px 20px rgba(0,0,0,0.25);
            display:flex;align-items:center;gap:10px;
            max-width:380px;
            animation:slideInToast .3s ease;">
            <span style="font-size:18px">${sukses ? '✅' : '❌'}</span>
            <span>${pesan}</span>
        </div>`;
    document.body.appendChild(el);
    setTimeout(() => el?.remove(), 3000);
}
</script>

<style>
@keyframes slideInToast {
    from { transform: translateX(80px); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
</style>

@endsection
