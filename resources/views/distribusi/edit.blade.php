{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN EDIT DISTRIBUSI INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah formulir untuk mengoreksi atau memperbarui data penyaluran bantuan (misalnya mengubah
penerima, tanggal penyaluran, atau catatan keterangan) jika ada salah ketik sebelumnya.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Edit Distribusi')

@section('content')

<div class="mb-3">
    <a href="{{ route('distribusi.index') }}"
       class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali ke Distribusi
    </a>
</div>

<div class="card-panel" style="max-width:600px">
    <div class="card-panel-header">
        <h6>✏️ Edit Distribusi — {{ $distribusi->no_keluar }}</h6>
    </div>
    <div class="card-panel-body">

        <div style="background:#fff8e1;border-left:3px solid #f9a825;
                    padding:10px 14px;border-radius:0 8px 8px 0;
                    margin-bottom:20px;font-size:12px;color:#5d4037">
            <strong>ℹ️ Catatan:</strong> Hanya penerima, tanggal, dan keterangan
            yang bisa diubah. Barang dan jumlah tidak bisa diedit karena
            berkaitan dengan perhitungan stok FIFO. Hapus dan buat ulang
            distribusi jika perlu ubah barang.
        </div>

        <form action="{{ route('distribusi.update', $distribusi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    No. Distribusi
                </label>
                <input type="text" class="form-control form-control-sm"
                       value="{{ $distribusi->no_keluar }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Penerima <span class="text-danger">*</span>
                </label>
                <select name="penerima_id"
                        class="form-select form-select-sm @error('penerima_id') is-invalid @enderror">
                    @foreach($penerimas as $p)
                    <option value="{{ $p->id }}"
                        {{ old('penerima_id', $distribusi->penerima_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }} — {{ $p->kategori_penerima }}
                    </option>
                    @endforeach
                </select>
                @error('penerima_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Tanggal Distribusi <span class="text-danger">*</span>
                </label>
                <input type="date" name="tanggal_keluar"
                       class="form-control form-control-sm @error('tanggal_keluar') is-invalid @enderror"
                       value="{{ old('tanggal_keluar', $distribusi->tanggal_keluar->format('Y-m-d')) }}">
                @error('tanggal_keluar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Keterangan
                </label>
                <input type="text" name="keterangan"
                       class="form-control form-control-sm"
                       value="{{ old('keterangan', $distribusi->keterangan) }}"
                       placeholder="cth: Bantuan rutin lansia">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
                <a href="{{ route('distribusi.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
