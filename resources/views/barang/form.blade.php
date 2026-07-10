{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN FORM BARANG INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah formulir (form) untuk mendaftarkan jenis barang baru ke dalam sistem ataupun untuk
mengedit/mengubah informasi barang yang sudah ada (misalnya mengubah nama barang, kategori, satuan kg/dus,
atau batas minimum peringatan stok).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')

@section('content')

<div class="mb-3">
    <a href="{{ route('barang.index') }}"
       class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali ke Data Barang
    </a>
</div>

<div class="card-panel" style="max-width:600px">
    <div class="card-panel-header">
        <h6>{{ isset($barang) ? '✏️ Edit Barang' : '➕ Tambah Barang Baru' }}</h6>
    </div>
    <div class="card-panel-body">

        <form action="{{ isset($barang) ? route('barang.update', $barang->id) : route('barang.store') }}"
              method="POST">
            @csrf
            @if(isset($barang)) @method('PUT') @endif

            {{-- Kategori --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select name="kategori_id"
                        class="form-select form-select-sm @error('kategori_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}"
                        {{ old('kategori_id', $barang->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kode Barang --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Kode Barang <span class="text-danger">*</span>
                </label>
                <input type="text" name="kode_barang"
                       class="form-control form-control-sm @error('kode_barang') is-invalid @enderror"
                       value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
                       placeholder="cth: BRG-005">
                @error('kode_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nama Barang --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Nama Barang <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_barang"
                       class="form-control form-control-sm @error('nama_barang') is-invalid @enderror"
                       value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                       placeholder="cth: Beras Medium">
                @error('nama_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Satuan & Stok Minimum --}}
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Satuan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="satuan"
                           class="form-control form-control-sm @error('satuan') is-invalid @enderror"
                           value="{{ old('satuan', $barang->satuan ?? '') }}"
                           placeholder="kg / liter / pcs">
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Stok Minimum <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="stok_minimum"
                           class="form-control form-control-sm @error('stok_minimum') is-invalid @enderror"
                           value="{{ old('stok_minimum', $barang->stok_minimum ?? 50) }}"
                           min="1">
                    @error('stok_minimum')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          class="form-control form-control-sm"
                          rows="3"
                          placeholder="Keterangan tambahan (opsional)">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
            </div>

            {{-- Tombol --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="ti ti-check"></i>
                    {{ isset($barang) ? 'Simpan Perubahan' : 'Tambah Barang' }}
                </button>
                <a href="{{ route('barang.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
