{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN TEMPLATE PDF LAPORAN INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini bukan halaman web biasa yang dibuka dengan menu, melainkan cetakan atau rancangan kertas PDF resmi.
Ketika tombol "Cetak PDF" diklik di halaman Laporan, sistem akan mengambil rancangan dari file ini untuk
mencetak rekapitulasi lengkap barang masuk, barang keluar, dan sisa stok akhir yang rapi dan siap ditandatangani.
====================================================================================================
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }

        .header { text-align: center; padding: 16px 0; border-bottom: 2px solid #1a2942; margin-bottom: 16px; }
        .header h2 { font-size: 15px; color: #1a2942; font-weight: 700; }
        .header p { font-size: 11px; color: #666; margin-top: 3px; }

        .section { margin-bottom: 20px; }
        .section-title {
            background: #1a2942; color: #fff;
            padding: 5px 10px; font-size: 11px;
            font-weight: 700; margin-bottom: 8px;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { background: #f0f4f8; padding: 5px 8px; text-align: left;
             font-size: 10px; border: 1px solid #ddd; }
        td { padding: 5px 8px; border: 1px solid #eee; font-size: 10px; vertical-align: top; }
        tr:nth-child(even) td { background: #fafafa; }

        .badge-aman   { color: #2e7d32; font-weight: 700; }
        .badge-min    { color: #e65100; font-weight: 700; }
        .badge-habis  { color: #c62828; font-weight: 700; }

        .footer {
            margin-top: 30px; border-top: 1px solid #ddd;
            padding-top: 10px; text-align: right;
            font-size: 10px; color: #999;
        }

        .kpi-row { display: flex; gap: 10px; margin-bottom: 16px; }
        .kpi-box {
            flex: 1; border: 1px solid #e0e0e0;
            border-radius: 6px; padding: 10px;
            text-align: center;
        }
        .kpi-box .num { font-size: 20px; font-weight: 700; color: #1a2942; }
        .kpi-box .lbl { font-size: 10px; color: #888; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="header">
    <h2>LAPORAN LOGISTIK BANTUAN SOSIAL</h2>
    <p>Dinas Sosial dan Pemberdayaan Masyarakat Kota Dumai</p>
    <p>Periode: {{ $namaBulan }} {{ $tahun }}</p>
    <p>Dicetak: {{ now()->isoFormat('dddd, D MMMM YYYY HH:mm') }}</p>
</div>

{{-- Rekap Stok --}}
<div class="section">
    <div class="section-title">REKAP STOK BARANG SAAT INI</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Stok Saat Ini</th>
                <th>Min. Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapStok as $i => $b)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $b->kode_barang }}</td>
                <td><strong>{{ $b->nama_barang }}</strong></td>
                <td>{{ $b->satuan }}</td>
                <td>{{ number_format($b->stok_saat_ini) }}</td>
                <td>{{ $b->stok_minimum }}</td>
                <td>
                    @if($b->stok_saat_ini == 0)
                        <span class="badge-habis">HABIS</span>
                    @elseif($b->stok_saat_ini <= $b->stok_minimum)
                        <span class="badge-min">MINIMUM</span>
                    @else
                        <span class="badge-aman">AMAN</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Laporan Barang Masuk --}}
<div class="section">
    <div class="section-title">LAPORAN BARANG MASUK — {{ strtoupper($namaBulan) }} {{ $tahun }}</div>
    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th>Barang & Qty</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stokMasuks as $sm)
            <tr>
                <td><strong>{{ $sm->no_masuk }}</strong></td>
                <td>{{ $sm->nama_supplier }}</td>
                <td>{{ $sm->tanggal_masuk->format('d/m/Y') }}</td>
                <td>
                    @foreach($sm->details as $d)
                        {{ $d->barang->nama_barang }}: {{ number_format($d->qty) }} {{ $d->barang->satuan }}<br>
                    @endforeach
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#999">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Laporan Distribusi --}}
<div class="section">
    <div class="section-title">LAPORAN DISTRIBUSI BANTUAN — {{ strtoupper($namaBulan) }} {{ $tahun }}</div>
    <table>
        <thead>
            <tr>
                <th>No. Distribusi</th>
                <th>Penerima</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Barang (Batch FIFO)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distribusi as $d)
            <tr>
                <td><strong>{{ $d->no_keluar }}</strong></td>
                <td>{{ $d->penerima->nama }}<br><small>{{ $d->penerima->alamat }}</small></td>
                <td>{{ $d->penerima->kategori_penerima }}</td>
                <td>{{ $d->tanggal_keluar->format('d/m/Y') }}</td>
                <td>
                    @foreach($d->details as $item)
                        {{ $item->barang->nama_barang }}: {{ number_format($item->qty) }} [{{ $item->batch }}]<br>
                    @endforeach
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#999">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    Laporan ini digenerate otomatis oleh Sistem SiLogBansos — Dinas Sosial Kota Dumai
</div>

</body>
</html>
