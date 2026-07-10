{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN EDIT STOK MASUK INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah formulir untuk mengoreksi atau memperbarui data penerimaan barang masuk (misalnya
mengganti nomor surat, pengirim, atau mengoreksi jumlah barang dan tanggal kedaluwarsa yang salah ketik).
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Edit Transaksi Masuk')

@section('content')

<div class="mb-3">
    <a href="{{ route('stok-masuk.index') }}"
       class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali ke Stok Masuk
    </a>
</div>

<div class="card-panel" style="max-width:600px">
    <div class="card-panel-header">
        <h6>✏️ Edit Transaksi — {{ $stokMasuk->no_masuk }}</h6>
    </div>
    <div class="card-panel-body">

        <div style="background:#fff8e1;border-left:3px solid #f9a825;
                    padding:10px 14px;border-radius:0 8px 8px 0;
                    margin-bottom:20px;font-size:12px;color:#5d4037">
            <strong>ℹ️ Catatan:</strong> Hanya supplier dan tanggal transaksi
            yang bisa diubah. Detail barang dan batch tidak bisa diedit
            karena berpengaruh pada perhitungan FIFO.
        </div>

        <form action="{{ route('stok-masuk.update', $stokMasuk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    No. Transaksi
                </label>
                <input type="text" class="form-control form-control-sm"
                       value="{{ $stokMasuk->no_masuk }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Nama Supplier <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_supplier"
                       class="form-control form-control-sm @error('nama_supplier') is-invalid @enderror"
                       value="{{ old('nama_supplier', $stokMasuk->nama_supplier) }}" required>
                @error('nama_supplier')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Tanggal Masuk <span class="text-danger">*</span>
                </label>
                <input type="date" name="tanggal_masuk"
                       class="form-control form-control-sm @error('tanggal_masuk') is-invalid @enderror"
                       value="{{ old('tanggal_masuk', $stokMasuk->tanggal_masuk->format('Y-m-d')) }}">
                @error('tanggal_masuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:13px">
                    Upload/Ganti Kwitansi (Opsional)
                </label>
                <input type="file" name="file_kwitansi" id="file_kwitansi"
                       class="form-control form-control-sm @error('file_kwitansi') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.pdf">
                @error('file_kwitansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" style="font-size:11px">Biarkan kosong jika tidak ingin mengganti file. Format: JPG, PNG, PDF (Maks. 5MB)</small>
            </div>

            {{-- Preview Kwitansi --}}
            <div id="previewKwitansiBox" class="mb-4 p-3 border rounded text-center shadow-sm" style="{{ $stokMasuk->file_kwitansi ? 'display:block;' : 'display:none;' }} background:#fdfdfd;">
                <label class="form-label fw-semibold d-block text-start mb-2" style="font-size:13px; color:#555;">
                    <i class="ti ti-photo"></i> Pratinjau Kwitansi / Bukti Transaksi:
                </label>
                <div id="previewContent">
                    @if($stokMasuk->file_kwitansi)
                        @if(\Illuminate\Support\Str::endsWith(strtolower($stokMasuk->file_kwitansi), '.pdf'))
                            <div class="p-4 border rounded bg-light d-inline-block">
                                <i class="ti ti-file-text text-danger" style="font-size: 48px;"></i>
                                <div class="fw-semibold mt-2">Dokumen PDF Kwitansi</div>
                                <a href="{{ asset('storage/' . $stokMasuk->file_kwitansi) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="ti ti-download"></i> Lihat/Unduh PDF
                                </a>
                            </div>
                        @else
                            <img src="{{ asset('storage/' . $stokMasuk->file_kwitansi) }}" class="img-fluid rounded border shadow-sm" style="max-height: 380px; object-fit: contain;">
                        @endif
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
                <a href="{{ route('stok-masuk.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('file_kwitansi').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewBox = document.getElementById('previewKwitansiBox');
    const previewContent = document.getElementById('previewContent');

    if (!file) {
        @if(!$stokMasuk->file_kwitansi)
            previewBox.style.display = 'none';
            previewContent.innerHTML = '';
        @endif
        return;
    }

    previewBox.style.display = 'block';
    const fileType = file.type;

    if (fileType.includes('image')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContent.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded border shadow-sm" style="max-height: 380px; object-fit: contain;">`;
        }
        reader.readAsDataURL(file);
    } else if (fileType === 'application/pdf') {
        previewContent.innerHTML = `
            <div class="p-4 border rounded bg-light d-inline-block">
                <i class="ti ti-file-text text-danger" style="font-size: 48px;"></i>
                <div class="fw-semibold mt-2">${file.name}</div>
                <small class="text-muted">Dokumen PDF terpilih (${(file.size/1024).toFixed(1)} KB)</small>
            </div>`;
    } else {
        previewContent.innerHTML = `<div class="text-muted">File terpilih: ${file.name}</div>`;
    }
});
</script>
@endpush
