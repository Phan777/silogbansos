{{-- 
====================================================================================================
APA KEGUNAAN FORM DISTRIBUSI (FIFO) INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah inti dari skripsi Anda! Ini adalah tempat di mana Petugas menyalurkan atau
mengeluarkan barang bantuan sosial kepada warga/penerima manfaat yang membutuhkan.

Mengapa halaman ini sangat spesial dan berbeda dari form pengeluaran barang biasa?
1. Pilihan Barang & Stok Real-time : Petugas memilih barang yang akan disalurkan dan memasukkan kuantitas (jumlahnya).
2. Fitur "Cek Alokasi FIFO" (Simulasi / Preview) : Sebelum transaksi disimpan, begitu petugas mengklik atau
   mengubah angka kuantitas, sistem langsung menghubungi `FifoService` di belakang layar via AJAX!
3. Kotak Pratinjau FIFO (Di sebelah kanan) : Sistem akan langsung menampilkan simulasi:
   "Halo Petugas! Jika kamu mengeluarkan 50 kg beras sekarang, sistem akan otomatis mengambil 30 kg dari
   Batch Tertua pertama (tanggal masuk 1 Juni) dan sisanya 20 kg dari Batch kedua (tanggal masuk 5 Juni)!"
   
   Dengan cara ini, petugas tidak perlu lagi menghitung atau memotong catatan batch secara manual pakai kalkulator/kertas!
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Distribusi Bantuan Baru')

@section('content')

<div class="mb-3">
    <a href="{{ route('distribusi.index') }}" class="text-muted text-decoration-none" style="font-size:13px">
        <i class="ti ti-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-3">
    {{-- Form kiri --}}
    <div class="col-md-7">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>📤 Form Distribusi Bantuan</h6>
                <code>{{ $noKeluar }}</code>
            </div>
            <div class="card-panel-body">
                <form action="{{ route('distribusi.store') }}" method="POST" id="formDistribusi">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            Penerima Bantuan <span class="text-danger">*</span>
                        </label>
                        <select name="penerima_id" class="form-select form-select-sm @error('penerima_id') is-invalid @enderror">
                            <option value="">-- Pilih Penerima --</option>
                            @foreach($penerimas as $p)
                                <option value="{{ $p->id }}" {{ old('penerima_id') == $p->id ? 'selected' : '' }}>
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
                               class="form-control form-control-sm"
                               value="{{ old('tanggal_keluar', date('Y-m-d')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            Barang <span class="text-danger">*</span>
                        </label>
                        <select name="barang_id" id="pilihBarang"
                                class="form-select form-select-sm @error('barang_id') is-invalid @enderror"
                                onchange="updatePreview()">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}"
                                    data-stok="{{ $b->stok_saat_ini }}"
                                    data-satuan="{{ $b->satuan }}"
                                    {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }}
                                    (Stok: {{ number_format($b->stok_saat_ini) }} {{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            Jumlah Distribusi <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="qty" id="inputQty"
                                   class="form-control @error('qty') is-invalid @enderror"
                                   min="1" value="{{ old('qty', 1) }}"
                                   oninput="updatePreview()">
                            <span class="input-group-text" id="satuanLabel">unit</span>
                        </div>
                        @error('qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px">Keterangan</label>
                        <input type="text" name="keterangan"
                               class="form-control form-control-sm"
                               value="{{ old('keterangan') }}"
                               placeholder="cth: Bantuan rutin lansia / Tanggap darurat banjir">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4"
                                id="btnSimpan" disabled>
                            <i class="ti ti-send"></i> Proses Distribusi
                        </button>
                        <a href="{{ route('distribusi.index') }}"
                           class="btn btn-outline-secondary btn-sm">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Preview FIFO kanan --}}
    <div class="col-md-5">
        <div class="card-panel">
            <div class="card-panel-header">
                <h6>🔄 Simulasi Pengambilan FIFO</h6>
            </div>
            <div class="card-panel-body" id="fifoPreview">
                <div class="text-center text-muted py-3" style="font-size:13px">
                    <i class="ti ti-arrows-sort" style="font-size:32px;display:block;margin-bottom:8px;opacity:.3"></i>
                    Pilih barang dan masukkan jumlah untuk melihat simulasi FIFO
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let previewTimeout = null;

function updatePreview() {
    const barangId = document.getElementById('pilihBarang').value;
    const qty      = document.getElementById('inputQty').value;
    const satuan   = document.getElementById('pilihBarang')
                              .options[document.getElementById('pilihBarang').selectedIndex]
                              ?.dataset?.satuan || 'unit';

    // Update label satuan
    document.getElementById('satuanLabel').textContent = satuan;

    if (!barangId || !qty || qty < 1) {
        document.getElementById('btnSimpan').disabled = true;
        return;
    }

    // Debounce: tunggu 400ms setelah user berhenti ketik
    clearTimeout(previewTimeout);
    previewTimeout = setTimeout(() => hitungFifo(barangId, qty), 400);
}

function hitungFifo(barangId, qty) {
    document.getElementById('fifoPreview').innerHTML = `
        <div class="text-center py-3 text-muted" style="font-size:13px">
            <div class="spinner-border spinner-border-sm me-2"></div>
            Menghitung FIFO...
        </div>`;

    fetch('{{ route("distribusi.preview-fifo") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ barang_id: barangId, qty: qty })
    })
    .then(r => r.json())
    .then(data => tampilkanPreview(data))
    .catch(() => {
        document.getElementById('fifoPreview').innerHTML =
            `<div class="text-danger" style="font-size:13px">Gagal menghitung FIFO.</div>`;
    });
}

function tampilkanPreview(data) {
    let html = `
        <div style="font-size:12px;color:#888;margin-bottom:10px">
            Stok tersedia: <strong>${data.total_stok.toLocaleString()} ${data.satuan}</strong>
        </div>`;

    if (data.preview.length === 0) {
        html += `<div class="text-danger" style="font-size:13px">
                    ❌ Tidak ada stok tersedia untuk barang ini.
                 </div>`;
        document.getElementById('btnSimpan').disabled = true;
    } else {
        // Tabel batch FIFO
        html += `<table class="table table-sm table-bordered" style="font-size:12px">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th>Batch</th>
                            <th>Tgl Masuk</th>
                            <th>Sisa</th>
                            <th>Diambil</th>
                        </tr>
                    </thead>
                    <tbody>`;

        data.preview.forEach(p => {
            html += `<tr>
                        <td><code style="font-size:11px">${p.batch}</code></td>
                        <td>${p.tanggal_masuk}</td>
                        <td>${p.qty_sisa.toLocaleString()}</td>
                        <td><strong style="color:#1565c0">${p.diambil.toLocaleString()}</strong></td>
                     </tr>`;
        });

        html += `</tbody></table>`;

        if (data.cukup) {
            html += `<div style="background:#e8f5e9;color:#2e7d32;padding:8px 12px;border-radius:8px;font-size:12px;font-weight:600">
                        ✅ Stok mencukupi — distribusi dapat diproses
                     </div>`;
            document.getElementById('btnSimpan').disabled = false;
        } else {
            html += `<div style="background:#fdecea;color:#c62828;padding:8px 12px;border-radius:8px;font-size:12px;font-weight:600">
                        ❌ Stok kurang ${data.kurang.toLocaleString()} ${data.satuan}
                     </div>`;
            document.getElementById('btnSimpan').disabled = true;
        }
    }

    document.getElementById('fifoPreview').innerHTML = html;
}
</script>
@endpush
