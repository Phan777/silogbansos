{{-- 
====================================================================================================
APA KEGUNAAN FORM STOK MASUK INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini dipakai oleh Petugas Logistik atau Admin setiap kali ada truk pengirim atau donatur
yang mengantarkan barang bantuan sosial baru ke gudang Dinas Sosial Kota Dumai.

Fungsi utama dari form di bawah ini:
1. Menghasilkan Nomor Transaksi Otomatis (`$noMasuk`) : Misalnya SM-2026-001 supaya tidak tertukar dengan transaksi lain.
2. Input Nama Supplier Teks Bebas (`nama_supplier`) : Sesuai permintaan Anda, petugas tidak perlu lagi pusing
   mencari atau mendaftarkan supplier di menu terpisah! Cukup ketik langsung nama pengirimnya (misal: Bulog Dumai).
3. Tabel Item Barang Dinamis : Petugas bisa memasukkan banyak jenis barang sekaligus dalam 1 nota penerimaan.
   Setiap item yang diinput di sini akan membuat KELOMPOK BATCH BARU (`stok_masuk_details`).
   Batch baru inilah yang nantinya menjadi bahan perhitungan untuk metode FIFO kita!
4. Upload & Pratinjau Kwitansi : Di bagian paling bawah ada kolom pilih file gambar (.jpg/.png) atau .pdf.
   Begitu file foto dipilih, Javascript akan langsung menampilkan gambar kwitansinya di layar sebelum disimpan!
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Catat Barang Masuk')

@section('content')

<div class="mb-3">
    <a href="{{ route('stok-masuk.index') }}" class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali
    </a>
</div>

<div class="card-panel">
    <div class="card-panel-header">
        <h6>📥 Form Pencatatan Barang Masuk</h6>
        <code>{{ $noMasuk }}</code>
    </div>
    <div class="card-panel-body">
        <form action="{{ route('stok-masuk.store') }}" method="POST" id="formMasuk" enctype="multipart/form-data">
            @csrf

            {{-- Info Transaksi --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Nama Supplier <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama_supplier"
                           class="form-control form-control-sm @error('nama_supplier') is-invalid @enderror"
                           value="{{ old('nama_supplier') }}"
                           placeholder="Ketik nama supplier..." required>
                    @error('nama_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Tanggal Masuk <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tanggal_masuk"
                           class="form-control form-control-sm @error('tanggal_masuk') is-invalid @enderror"
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}">
                    @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Upload Kwitansi (Opsional)
                    </label>
                    <input type="file" name="file_kwitansi" id="file_kwitansi"
                           class="form-control form-control-sm @error('file_kwitansi') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.pdf">
                    @error('file_kwitansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted" style="font-size:11px">Format: JPG, PNG, PDF (Maks. 5MB)</small>
                </div>
            </div>

            {{-- Tabel Detail Barang --}}
            <div class="mb-2 d-flex justify-content-between align-items-center">
                <label class="fw-semibold" style="font-size:13px">
                    Detail Barang <span class="text-danger">*</span>
                </label>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="tambahBaris()">
                    <i class="ti ti-plus"></i> Tambah Baris
                </button>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-bordered table-sm" id="tabelDetail">
                    <thead style="background:#f8f9fa;font-size:12px">
                        <tr>
                            <th width="30">#</th>
                            <th>Barang</th>
                            <th width="100">Jumlah</th>
                            <th width="150">Harga Satuan (Rp)</th>
                            <th width="140">Expired Date</th>
                            <th width="40"></th>
                        </tr>
                    </thead>
                    <tbody id="barisBayang">
                        {{-- Baris pertama (tidak bisa dihapus) --}}
                        <tr id="baris-1">
                            <td class="text-center text-muted" style="font-size:12px">1</td>
                            <td>
                                <select name="barang_id[]" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->id }}">{{ $b->nama_barang }} ({{ $b->satuan }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="qty[]" class="form-control form-control-sm"
                                       min="1" value="1" required>
                            </td>
                            <td>
                                <input type="number" name="harga[]" class="form-control form-control-sm"
                                       min="0" value="0" required>
                            </td>
                            <td>
                                <input type="date" name="expire_date[]" class="form-control form-control-sm">
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Info FIFO --}}
            <div style="background:#fff8e1;border-left:3px solid #f9a825;padding:10px 14px;border-radius:0 8px 8px 0;margin-bottom:20px;font-size:12px;color:#5d4037">
                <strong>ℹ️ Info FIFO:</strong> Setiap baris barang akan dicatat sebagai batch terpisah.
                Saat distribusi, sistem otomatis mengambil dari batch yang paling lama masuk terlebih dahulu.
            </div>

            {{-- Preview Kwitansi --}}
            <div id="previewKwitansiBox" class="mb-3 p-3 border rounded text-center shadow-sm" style="display:none; background:#fdfdfd;">
                <label class="form-label fw-semibold d-block text-start mb-2" style="font-size:13px; color:#555;">
                    <i class="ti ti-photo"></i> Pratinjau Kwitansi / Bukti Transaksi:
                </label>
                <div id="previewContent"></div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="ti ti-device-floppy"></i> Simpan Transaksi
                </button>
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-outline-secondary btn-sm">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
let jumlahBaris = 1;

function tambahBaris() {
    jumlahBaris++;
    const barangsOptions = `{!! $barangs->map(fn($b) => "<option value='{$b->id}'>{$b->nama_barang} ({$b->satuan})</option>")->implode('') !!}`;

    const baris = `
    <tr id="baris-${jumlahBaris}">
        <td class="text-center text-muted" style="font-size:12px">${jumlahBaris}</td>
        <td>
            <select name="barang_id[]" class="form-select form-select-sm" required>
                <option value="">-- Pilih Barang --</option>
                ${barangsOptions}
            </select>
        </td>
        <td><input type="number" name="qty[]" class="form-control form-control-sm" min="1" value="1" required></td>
        <td><input type="number" name="harga[]" class="form-control form-control-sm" min="0" value="0" required></td>
        <td><input type="date" name="expire_date[]" class="form-control form-control-sm"></td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1"
                    onclick="hapusBaris(${jumlahBaris})">
                <i class="ti ti-x"></i>
            </button>
        </td>
    </tr>`;

    document.getElementById('barisBayang').insertAdjacentHTML('beforeend', baris);
}

function hapusBaris(id) {
    document.getElementById('baris-' + id).remove();
}

document.getElementById('file_kwitansi').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewBox = document.getElementById('previewKwitansiBox');
    const previewContent = document.getElementById('previewContent');

    if (!file) {
        previewBox.style.display = 'none';
        previewContent.innerHTML = '';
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
