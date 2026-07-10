<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\Notifikasi;
use App\Models\Penerima;
use App\Models\StokMasukDetail;
use App\Models\Kategori;

/**
 * ====================================================================================================
 * APA KEGUNAAN DASHBOARD CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini ibarat "Koki Peramu Ringkasan" yang bekerja di belakang layar sebelum halaman utama muncul.
 *
 * Apa yang dikerjakan oleh koki ini?
 * 1. Mengecek siapa yang sedang login: Apakah Admin/Petugas biasa, ataukah Pimpinan (Kepala Dinas)?
 *    - Kalau yang login adalah Pimpinan, koki akan meracik data dan mengirimkannya ke tampilan khusus
 *      `dashboard.pimpinan` (tampilan eksekutif dengan tautan langsung ke visualisasi Power BI).
 *    - Kalau yang login adalah Admin/Petugas, koki akan mengirim ke tampilan `dashboard.index`.
 * 2. Menghitung Total Angka (Statistik Ringkas) : Menjumlahkan seluruh barang, menghitung total nilai uang
 *    dari seluruh batch stok yang ada, dan menghitung berapa kali truk bantuan keluar bulan ini.
 * 3. Menyiapkan Data untuk Grafik (`Chart.js`) : Koki ini menghitung berapa barang masuk dan keluar
 *    dalam 8 minggu terakhir, lalu mengubahnya menjadi format label array supaya grafik bisa langsung bergoyang/muntah!
 * 4. Mengecek Status Keamanan Stok : Koki mencek apakah ada barang yang stoknya di bawah batas minimum
 *    supaya bisa diberi label warna merah (Habis) atau kuning (Menipis) di tabel dashboard.
 * ====================================================================================================
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dasbor utama (Dashboard) sesuai role pengguna (Admin/Petugas atau Pimpinan).
     * Mengumpulkan dan menghitung data statistik, grafik/chart (stok per jenis, komposisi kategori, tren masuk/keluar 6 bulan),
     * status keamanan stok, serta notifikasi untuk disajikan di antarmuka pengguna.
     */
    public function index()
    {
        $role = auth()->user()->role;

        // Data umum untuk semua role
        $barangs = Barang::all()->map(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();
            return $b;
        });

        // ====== DATA CHART & RINGKASAN — DIBUTUHKAN SEMUA ROLE ======
        // (dashboard.blade.php milik Admin/Petugas maupun dashboard_pimpinan.blade.php
        //  sama-sama memakai variabel ini, jadi dihitung sekali di sini)

        // Bar chart: stok per jenis barang, ditandai "low" kalau <= stok_minimum
        $stokPerJenis = $barangs->map(function ($b) {
            return [
                'nama'  => $b->nama,
                'total' => $b->stok_saat_ini,
                'low'   => $b->stok_saat_ini <= $b->stok_minimum,
            ];
        })->values();

        // Donut chart: total stok dikelompokkan per kategori
        $kategoriNama = Kategori::pluck('nama_kategori', 'id');
        $komposisiKategori = $barangs->groupBy('kategori_id')->map(function ($items, $kategoriId) use ($kategoriNama) {
            return [
                'nama'  => $kategoriNama[$kategoriId] ?? 'Tanpa kategori',
                'total' => $items->sum('stok_saat_ini'),
            ];
        })->values();

        // Line chart: distribusi (keluar) 6 bulan terakhir
        $distribusiPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $distribusiPerBulan[] = [
                'bulan'  => $bulan->isoFormat('MMM YY'),
                'jumlah' => StokKeluar::whereMonth('tanggal_keluar', $bulan->month)
                                      ->whereYear('tanggal_keluar', $bulan->year)
                                      ->count(),
            ];
        }

        // Line chart: stok masuk 6 bulan terakhir
        $masukPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $masukPerBulan[] = [
                'bulan'  => $bulan->isoFormat('MMM YY'),
                'jumlah' => StokMasuk::whereMonth('tanggal_masuk', $bulan->month)
                                      ->whereYear('tanggal_masuk', $bulan->year)
                                      ->count(),
            ];
        }

        // Nilai total stok (Rp)
        $nilaiStok = StokMasukDetail::selectRaw('SUM(qty_sisa * harga) as total')
                                     ->value('total') ?? 0;

        // Persentase stok aman vs bermasalah
        $stokAman    = $barangs->where('stok_saat_ini', '>', 0)
                               ->filter(fn($b) => $b->stok_saat_ini > $b->stok_minimum)->count();
        $stokMasalah = $barangs->count() - $stokAman;

        $totalPenerima = Penerima::count();

        // ====== AKHIR DATA UMUM ======

        $data = [
            'totalBarang'         => $barangs->count(),
            'totalStokUnit'       => $barangs->sum('stok_saat_ini'),
            'totalMasuk'          => StokMasuk::count(),
            'distribusiBulanIni'  => StokKeluar::whereMonth('tanggal_keluar', now()->month)->count(),
            'totalNotif'          => Notifikasi::where('status', 'unread')->count(),
            'barangs'             => $barangs,
            'notifikasis'         => Notifikasi::where('status', 'unread')->latest()->take(5)->get(),

            // Data chart — dipakai dashboard Admin/Petugas maupun Pimpinan
            'stokPerJenis'        => $stokPerJenis,
            'komposisiKategori'   => $komposisiKategori,
            'distribusiPerBulan'  => $distribusiPerBulan,
            'masukPerBulan'       => $masukPerBulan,

            // Ringkasan — dipakai dashboard Admin/Petugas maupun Pimpinan
            'nilaiStok'           => $nilaiStok,
            'stokAman'            => $stokAman,
            'stokMasalah'         => $stokMasalah,
            'totalPenerima'       => $totalPenerima,
        ];

        // Data tambahan khusus pimpinan (analisis lebih dalam — tidak dipakai di dashboard biasa)
        if ($role === 'pimpinan') {

            // Total penerima per kategori
            $penerimaPerKategori = Penerima::selectRaw('kategori_penerima, count(*) as total')
                                            ->groupBy('kategori_penerima')
                                            ->get();

            $data = array_merge($data, [
                'penerimaPerKategori' => $penerimaPerKategori,
                'totalDistribusi'     => StokKeluar::count(),
            ]);

            return view('dashboard_pimpinan', $data);
        }

        return view('dashboard', $data);
    }
}