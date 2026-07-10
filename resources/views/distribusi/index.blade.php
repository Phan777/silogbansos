{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN DISTRIBUSI BANTUAN INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Buku Riwayat Penyaluran / Surat Jalan Keluar Gudang".
Di sini admin dan petugas bisa melihat daftar seluruh pengiriman barang bantuan sosial kepada warga atau
titik bencana, lengkap dengan nomor transaksi, tanggal kirim, nama penerima, status pengiriman, serta tombol
untuk mencatat pengeluaran distribusi baru menggunakan metode FIFO (First-In First-Out).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Distribusi Bantuan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">Distribusi Bantuan</h5>
        <small class="text-muted">Riwayat penyaluran bantuan sosial</small>
    </div>
    <a href="{{ route('distribusi.create') }}" class="btn btn-primary btn-sm">
        <i class="ti ti-plus"></i> Distribusi Baru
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
        <form method="GET" action="{{ route('distribusi.index') }}"
              style="display:flex;gap:8px;align-items:center">
            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="dir" value="{{ $dir }}">

            <div style="position:relative;flex:1;max-width:320px">
                <i class="ti ti-search"
                   style="position:absolute;left:10px;top:50%;transform:translateY(-50%);
                          color:#999;font-size:14px"></i>
                <input type="text" name="search"
                       value="{{ $search }}"
                       placeholder="Cari no. distribusi, penerima, atau kategori..."
                       class="form-control form-control-sm"
                       style="padding-left:32px">
            </div>

            <button type="submit" class="btn btn-outline-primary btn-sm">
                Cari
            </button>

            @if($search)
            <a href="{{ route('distribusi.index') }}"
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
                    @php
                        function sortUrlD($kolom, $sortAktif, $dirAktif, $search) {
                            $dirBaru = ($sortAktif === $kolom && $dirAktif === 'asc') ? 'desc' : 'asc';
                            return request()->fullUrlWithQuery([
                                'sort'   => $kolom,
                                'dir'    => $dirBaru,
                                'search' => $search,
                            ]);
                        }
                        function sortIconD($kolom, $sortAktif, $dirAktif) {
                            if ($sortAktif !== $kolom) {
                                return '<i class="ti ti-arrows-sort" style="font-size:12px;opacity:.4"></i>';
                            }
                            return $dirAktif === 'asc'
                                ? '<i class="ti ti-sort-ascending" style="font-size:12px;color:#1b5e3a"></i>'
                                : '<i class="ti ti-sort-descending" style="font-size:12px;color:#1b5e3a"></i>';
                        }
                    @endphp

                    <th class="ps-3">
                        <a href="{{ sortUrlD('no_keluar', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            No. Distribusi {!! sortIconD('no_keluar', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ sortUrlD('penerima', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Penerima {!! sortIconD('penerima', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>Kategori</th>
                    <th>
                        <a href="{{ sortUrlD('tanggal_keluar', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Tanggal {!! sortIconD('tanggal_keluar', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ sortUrlD('jumlah_item', $sort, $dir, $search) }}"
                           style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px">
                            Barang {!! sortIconD('jumlah_item', $sort, $dir) !!}
                        </a>
                    </th>
                    <th>Keterangan</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distribusi as $d)
                <tr>
                    <td class="ps-3">
                        <code class="fw-bold">{{ $d->no_keluar }}</code>
                    </td>
                    <td>
                        <strong>{{ $d->penerima->nama }}</strong><br>
                        <small class="text-muted">{{ $d->penerima->alamat }}</small>
                    </td>
                    <td>
                        <span style="background:#f3e5f5;color:#6a1b9a;
                                     padding:2px 10px;border-radius:20px;font-size:12px">
                            {{ $d->penerima->kategori_penerima }}
                        </span>
                    </td>
                    <td>{{ $d->tanggal_keluar->format('d M Y') }}</td>
                    <td>{{ $d->details_count }} item</td>
                    <td>{{ $d->keterangan ?? '-' }}</td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <a href="{{ route('distribusi.show', $d->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2"
                               title="Lihat detail">
                                <i class="ti ti-eye"></i>
                            </a>

                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('distribusi.edit', $d->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2"
                               title="Edit distribusi">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('distribusi.destroy', $d->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus distribusi {{ $d->no_keluar }}?\n\nStok yang sudah diambil akan dikembalikan ke batch asalnya.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2"
                                        title="Hapus distribusi">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        @if($search)
                            Tidak ada distribusi yang cocok dengan pencarian "{{ $search }}".
                        @else
                            Belum ada distribusi.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <x-pagination :paginator="$distribusi" />

    </div>
</div>

@endsection
