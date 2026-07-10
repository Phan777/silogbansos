<?php
namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\Barang;
use App\Models\Penerima;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * ====================================================================================================
 * APA KEGUNAAN LAPORAN CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Akuntan / Pencatat Rekap Resmi" yang bertugas membuat rekapitulasi data logistik
 * bulanan atau tahunan untuk dilaporkan kepada Kepala Dinas atau Pimpinan Daerah.
 *
 * Apa saja tugas controller ini?
 * 1. `index()`      : Menampilkan rekap lengkap bulan/tahun terpilih (berapa total barang masuk, berapa keluar,
 *                     serta berapa sisa akhir stok di gudang saat ini).
 * 2. `exportPdf()`  : Mencetak rekapitulasi logistik tersebut menjadi dokumen PDF resmi yang siap ditandatangani.
 * 3. `exportExcel()`: Mengunduh data logistik dalam bentuk tabel Microsoft Excel (.xlsx) untuk analisis lanjut.
 * ====================================================================================================
 */
class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan bulanan (stok masuk, distribusi barang keluar, rekap sisa stok, dan ringkasan).
     * Dapat difilter berdasarkan pilihan bulan dan tahun tertentu.
     */
    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        $stokMasuks = StokMasuk::with(['details.barang'])
            ->whereMonth('tanggal_masuk', $bulan)
            ->whereYear('tanggal_masuk', $tahun)
            ->latest()
            ->get();

        $distribusi = StokKeluar::with(['penerima', 'details.barang'])
            ->whereMonth('tanggal_keluar', $bulan)
            ->whereYear('tanggal_keluar', $tahun)
            ->latest()
            ->get();

        $rekapStok = Barang::all()->map(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();
            return $b;
        });

        $ringkasan = [
            'total_masuk'      => $stokMasuks->count(),
            'total_distribusi' => $distribusi->count(),
            'total_penerima'   => $distribusi->pluck('penerima_id')->unique()->count(),
            'stok_habis'       => $rekapStok->where('stok_saat_ini', 0)->count(),
        ];

        return view('laporan.index', compact(
            'stokMasuks', 'distribusi', 'rekapStok', 'ringkasan', 'bulan', 'tahun'
        ));
    }

    /**
     * Mengunduh (export) laporan bulanan dalam format file PDF.
     * Mengumpulkan data sesuai filter bulan/tahun dan menghasilkan tampilan dokumen rapi menggunakan DomPDF.
     */
    public function exportPdf(Request $request)
    {
        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        $stokMasuks = StokMasuk::with(['details.barang'])
            ->whereMonth('tanggal_masuk', $bulan)
            ->whereYear('tanggal_masuk', $tahun)
            ->latest()->get();

        $distribusi = StokKeluar::with(['penerima', 'details.barang'])
            ->whereMonth('tanggal_keluar', $bulan)
            ->whereYear('tanggal_keluar', $tahun)
            ->latest()->get();

        $rekapStok = Barang::all()->map(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();
            return $b;
        });

        $namaBulan = \Carbon\Carbon::createFromDate(null, $bulan, 1)->isoFormat('MMMM');

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'stokMasuks', 'distribusi', 'rekapStok', 'namaBulan', 'tahun'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan-Logistik-{$namaBulan}-{$tahun}.pdf");
    }

    /**
     * Mengunduh data lengkap logistik dalam format CSV yang kompatibel untuk analisis di Microsoft Power BI.
     * Mencakup data stok barang, distribusi, stok masuk, dan daftar penerima.
     */
    public function exportPowerBI()
    {
        $namaFile = 'data-silogbansos-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['=== DATA STOK BARANG ===']);
            fputcsv($file, ['Kode Barang', 'Nama Barang', 'Kategori', 'Satuan', 'Stok Saat Ini', 'Stok Minimum', 'Status']);

            $barangs = Barang::with('kategori')->get();
            foreach ($barangs as $b) {
                $stok = $b->stokSaatIni();
                $status = $stok == 0 ? 'Habis' : ($stok <= $b->stok_minimum ? 'Minimum' : 'Aman');
                fputcsv($file, [
                    $b->kode_barang,
                    $b->nama_barang,
                    $b->kategori->nama_kategori,
                    $b->satuan,
                    $stok,
                    $b->stok_minimum,
                    $status,
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['=== DATA DISTRIBUSI ===']);
            fputcsv($file, ['No Keluar', 'Penerima', 'Kategori Penerima', 'Tanggal', 'Nama Barang', 'Qty', 'Batch']);

            $distribusi = StokKeluar::with(['penerima', 'details.barang'])->get();
            foreach ($distribusi as $d) {
                foreach ($d->details as $item) {
                    fputcsv($file, [
                        $d->no_keluar,
                        $d->penerima->nama,
                        $d->penerima->kategori_penerima,
                        $d->tanggal_keluar->format('Y-m-d'),
                        $item->barang->nama_barang,
                        $item->qty,
                        $item->batch,
                    ]);
                }
            }

            fputcsv($file, []);
            fputcsv($file, ['=== DATA STOK MASUK ===']);
            fputcsv($file, ['No Masuk', 'Supplier', 'Tanggal', 'Nama Barang', 'Qty Masuk', 'Qty Sisa', 'Batch', 'Harga']);

            $stokMasuks = StokMasuk::with(['details.barang'])->get();
            foreach ($stokMasuks as $sm) {
                foreach ($sm->details as $d) {
                    fputcsv($file, [
                        $sm->no_masuk,
                        $sm->nama_supplier,
                        $sm->tanggal_masuk->format('Y-m-d'),
                        $d->barang->nama_barang,
                        $d->qty,
                        $d->qty_sisa,
                        $d->batch,
                        $d->harga,
                    ]);
                }
            }

            fputcsv($file, []);
            fputcsv($file, ['=== DATA PENERIMA ===']);
            fputcsv($file, ['NIK', 'Nama', 'Alamat', 'Kategori', 'Total Distribusi']);

            $penerimas = Penerima::withCount('stokKeluars')->get();
            foreach ($penerimas as $p) {
                fputcsv($file, [
                    $p->nik,
                    $p->nama,
                    $p->alamat,
                    $p->kategori_penerima,
                    $p->stok_keluars_count,
                ]);
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv',
        ]);
    }
}