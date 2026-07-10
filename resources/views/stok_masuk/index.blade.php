{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN STOK MASUK INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Buku Riwayat Penerimaan Barang Masuk" di gudang Dinas Sosial.
Menampilkan daftar lengkap seluruh surat penerimaan (dari mana asalnya, nomor surat pengantar donator/supplier,
tanggal terima, bukti foto/dokumen, serta tombol untuk mencatat penerimaan barang baru atau mengunduh bukti).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Stok Masuk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">Stok Masuk</h5>
        <small class="text-muted">Riwayat semua barang yang masuk gudang</small>
    </div>
    <a href="{{ route('stok-masuk.create') }}" class="btn btn-primary btn-sm">
        <i class="ti ti-plus"></i> Catat Barang Masuk
    </a>
</div>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="ti ti-alert-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Kolom Pencarian --}}
<div class="card-panel mb-3">
    <div class="card-panel-body py-2">
        <form method="GET" action="{{ route('stok-masuk.index') }}"
              style="display:flex;gap:8px;align-items:center">
            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="dir" value="{{ $dir }}">

            <div style="position:relative;flex:1;max-width:320px">
                <i class="ti ti-search"
                   style="position:absolute;left:10px;top:50%;transform:translateY(-50%);
                          color:#999;font-size:14px"></i>
                <input type="text" name="search"
                       value="{{ $search }}"
                       placeholder="Cari no. transaksi atau supplier..."
                       class="form-control form-control-sm"
                       style="padding-left:32px">
            </div>

            <button type="submit" class="btn btn-outline-primary btn-sm">
                Cari
            </button>

            @if($search)
            <a href="{{ route('stok-masuk.index') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-x"></i> Reset
            </a>
            @endif
        </form>
    </div>
</div>

<div class="card-panel">
    <div class="card-panel-body p-0">
        <table class="table table-custom table-hover mb-0">
            <thead>
                <tr>
                    {{-- Helper sort link --}}
                    @php
                        function sortUrl($kolom, $sortAktif, $dirAktif, $search) {
                            $dirBaru = ($sortAktif === $kolom && $dirAktif === 'asc') ? 'desc' : 'asc';
                            return request()->fullUrlWithQuery([
                                'sort'   => $kolom,
                                'dir'    => $dirBaru,
                                'search' => $search,
                            ]);
                        }
                        function sortIcon($kolom, $sortAktif, $dirAktif) {
                            if ($sortAktif !== $kolom) {
                                return '<i class="ti ti-arrows-sort" style="font-size:12px;opacity:.4"></i>';
                            }
                            return $dirAktif === 'asc'
                                ? '<i class="ti ti-sort-ascending" style="font-size:12px;color:#1b5e3a"></i>'
                                : '<i class="ti ti-sort-descending" style="font-size:12px;color:#1b5e3a"></i>';
                        }
                    @endphp

                    <th class="ps-3">
                        <a href="{{ sortUrl('no_masuk', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            No. Transaksi {!! sortIcon('no_masuk', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ sortUrl('supplier', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Supplier {!! sortIcon('supplier', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ sortUrl('tanggal_masuk', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Tanggal Masuk {!! sortIcon('tanggal_masuk', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ sortUrl('jumlah_item', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Jumlah Item {!! sortIcon('jumlah_item', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>Dicatat Oleh</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stokMasuks as $sm)
                <tr>
                    <td class="ps-3">
                        <code class="fw-bold">{{ $sm->no_masuk }}</code>
                    </td>
                    <td>{{ $sm->nama_supplier }}</td>
                    <td>{{ $sm->tanggal_masuk->format('d M Y') }}</td>
                    <td>
                        <span style="background:#e3f5ea;color:#1b7a43;
                                     padding:2px 10px;border-radius:20px;font-size:12px">
                            {{ $sm->details_count }} jenis barang
                        </span>
                    </td>
                    <td>{{ $sm->createdBy->name }}</td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <a href="{{ route('stok-masuk.show', $sm->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2"
                               title="Lihat detail">
                                <i class="ti ti-eye"></i>
                            </a>

                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('stok-masuk.edit', $sm->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2"
                               title="Edit transaksi">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('stok-masuk.destroy', $sm->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus transaksi {{ $sm->no_masuk }}?\n\nTransaksi yang sudah didistribusikan sebagian tidak bisa dihapus.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2"
                                        title="Hapus transaksi">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        @if($search)
                            Tidak ada transaksi yang cocok dengan pencarian "{{ $search }}".
                        @else
                            Belum ada transaksi masuk.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <x-pagination :paginator="$stokMasuks" />

    </div>
</div>

@endsection
