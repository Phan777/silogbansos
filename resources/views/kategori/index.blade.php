{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN KATEGORI BARANG INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah tempat untuk mengatur dan mengelompokkan jenis-jenis barang logistik agar rapi dan mudah dicari.
Misalnya mengelompokkan barang ke dalam kategori "Sembako", "Pakaian", atau "Obat-obatan".
Di kiri ada formulir cepat untuk menambah kategori baru, dan di kanan ada tabel daftar kategori beserta
info berapa jenis barang yang terdaftar di dalamnya.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Kategori Barang')

@section('content')
<div class="row g-3">

    {{-- Form Tambah --}}
    <div class="col-md-4">
        <div class="card-panel">
            <div class="card-panel-header"><h6>➕ Tambah Kategori</h6></div>
            <div class="card-panel-body">
                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">Nama Kategori</label>
                        <input type="text" name="nama_kategori"
                               class="form-control form-control-sm @error('nama_kategori') is-invalid @enderror"
                               value="{{ old('nama_kategori') }}"
                               placeholder="cth: Bahan Pangan">
                        @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control form-control-sm" rows="2"
                                  placeholder="Keterangan (opsional)">{{ old('deskripsi') }}</textarea>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">
                        <i class="ti ti-plus"></i> Tambah
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Daftar Kategori --}}
    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header"><h6>🏷️ Daftar Kategori</h6></div>
            <div class="card-panel-body p-0">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $i => $k)
                        <tr>
                            <td class="ps-3 text-muted">{{ $i+1 }}</td>
                            <td><strong>{{ $k->nama_kategori }}</strong></td>
                            <td>{{ $k->deskripsi ?? '-' }}</td>
                            <td>
                                <span style="background:#e3f2fd;color:#1565c0;padding:2px 10px;border-radius:20px;font-size:12px">
                                    {{ $k->barangs_count }} barang
                                </span>
                            </td>
                            <td>
                                {{-- Tombol Edit (Modal) --}}
                                <button class="btn btn-sm btn-outline-primary py-0 px-2"
                                        onclick="editKategori({{ $k->id }}, '{{ $k->nama_kategori }}', '{{ $k->deskripsi }}')">
                                    <i class="ti ti-edit"></i>
                                </button>
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('kategori.destroy', $k->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Edit Kategori</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEdit">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label" style="font-size:12px">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="editNama" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size:12px">Deskripsi</label>
                        <textarea name="deskripsi" id="editDeskripsi" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editKategori(id, nama, deskripsi) {
    document.getElementById('editNama').value = nama;
    document.getElementById('editDeskripsi').value = deskripsi ?? '';
    document.getElementById('formEdit').action = '/kategori/' + id;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
@endpush
