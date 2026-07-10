<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokMasukDetail;

/**
 * ====================================================================================================
 * APA KEGUNAAN MONITORING CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pengawas Kesehatan Stok / Radar Gudang" yang terus memantau kondisi setiap barang
 * secara real-time agar Dinas Sosial tidak pernah kehabisan barang saat situasi darurat bencana terjadi.
 *
 * Apa saja tugas controller ini?
 * 1. `index()` : Menampilkan dasbor monitoring yang mengelompokkan barang menjadi:
 *                - Stok Aman (Hijau) : Jumlah barang masih banyak dan mencukupi.
 *                - Stok Menipis (Kuning) : Jumlah barang sudah mendekati atau di bawah batas minimum peringatan.
 *                - Stok Habis (Merah) : Barang sudah 0 / kosong di gudang dan harus segera diadakan kembali!
 *                Juga menampilkan rincian batch kedaluwarsa mana yang harus diutamakan keluar terlebih dahulu (FIFO).
 * ====================================================================================================
 */
class MonitoringController extends Controller
{
    /**
     * Menampilkan halaman pemantauan (monitoring) stok barang real-time dan daftar batch FIFO yang tersisa per barang.
     * Mendukung pemfilteran berdasarkan kata kunci pencarian, kategori barang, dan status stok (Aman, Minimum, atau Habis).
     */
    public function index()
    {
        $cari       = request('cari');
        $kategoriId = request('kategori');
        $status     = request('status');

        $query = Barang::with(['kategori']);

        // Pencarian: cocok di nama_barang ATAU kode_barang
        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_barang', 'like', "%{$cari}%")
                  ->orWhere('kode_barang', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        // Filter status — pakai subquery SUM(qty_sisa) supaya bisa difilter di level SQL,
        // logikanya sama persis seperti perhitungan $ringkasan di bawah
        $subStok = '(SELECT COALESCE(SUM(qty_sisa), 0) FROM stok_masuk_details '
                 . 'WHERE stok_masuk_details.barang_id = barangs.id)';

        if ($status === 'habis') {
            $query->whereRaw("{$subStok} = 0");
        } elseif ($status === 'minimum') {
            $query->whereRaw("{$subStok} > 0 AND {$subStok} <= barangs.stok_minimum");
        } elseif ($status === 'aman') {
            $query->whereRaw("{$subStok} > barangs.stok_minimum");
        }

        $barangs = $query->paginate(10)->withQueryString();

        $barangs->getCollection()->transform(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();

            $b->batches = StokMasukDetail::where('barang_id', $b->id)
                ->where('qty_sisa', '>', 0)
                ->join('stok_masuks',
                    'stok_masuk_details.stok_masuk_id',
                    '=',
                    'stok_masuks.id')
                ->orderBy('stok_masuks.tanggal_masuk', 'asc')
                ->select('stok_masuk_details.*',
                         'stok_masuks.tanggal_masuk',
                         'stok_masuks.no_masuk')
                ->get();

            return $b;
        });

        // Ringkasan KPI selalu total keseluruhan (tidak terpengaruh filter)
        $ringkasan = [
            'total'   => Barang::count(),
            'aman'    => Barang::all()->filter(fn($b) =>
                             $b->stokSaatIni() > $b->stok_minimum)->count(),
            'minimum' => Barang::all()->filter(fn($b) =>
                             $b->stokSaatIni() > 0
                             && $b->stokSaatIni() <= $b->stok_minimum)->count(),
            'habis'   => Barang::all()->filter(fn($b) =>
                             $b->stokSaatIni() == 0)->count(),
        ];

        // Daftar kategori untuk dropdown filter
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('monitoring.index', compact(
            'barangs', 'ringkasan', 'kategoriList', 'cari', 'kategoriId', 'status'
        ));
    }
}