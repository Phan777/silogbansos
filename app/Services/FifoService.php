<?php
namespace App\Services;

use App\Models\StokMasukDetail;

/**
 * Service FifoService — Otak dan mesin logika utama perhitungan metode First In First Out (FIFO) pada sistem SILOGBANSOS.
 * Sesuai dengan spesifikasi BAB IV Skripsi (Gambar 4.13 Flowchart Proses Distribusi FIFO).
 * Efek class: Menjamin bahwa barang bantuan sosial yang masuk ke gudang paling awal (tanggal_masuk tertua)
 * selalu dikeluarkan atau disalurkan terlebih dahulu untuk mencegah kadaluarsa dan penumpukan stok lama.
 */
class FifoService
{
    /**
     * Menjalankan eksekusi pengurangan stok secara nyata dari database mengikuti algoritma FIFO.
     * 
     * Efek kode terhadap sistem & database:
     * 1. Mengambil seluruh batch barang yang memiliki sisa > 0, diurutkan dari tanggal_masuk paling lama (ASC).
     * 2. Memvalidasi ketersediaan total stok di gudang. Jika kurang dari yang diminta, membatalkan transaksi dan melempar Exception.
     * 3. Melakukan perulangan (looping) pemotongan stok pada tiap batch terlama secara berurutan.
     * 4. Memperbarui kolom `qty_sisa` pada tabel `stok_masuk_details` secara persisten.
     * 5. Mengembalikan array berisi rincian batch mana saja dan berapa kuantitas yang diambil dari tiap batch tersebut.
     *
     * @param int $barangId ID dari barang yang ingin didistribusikan.
     * @param int $qtyDiminta Kuantitas (jumlah) total barang yang disalurkan kepada penerima.
     * @return array Daftar rincian pemotongan batch yang akan disimpan ke tabel `distribusi_details`.
     * @throws \Exception Jika stok tidak mencukupi permintaan.
     */
    public function keluarkanBarang(int $barangId, int $qtyDiminta): array
    {
        // [Langkah 1: Pengambilan & Pengurutan Batch Tertua (First In)]
        // Efek: Mengaitkan tabel detail dengan header stok_masuks untuk mengurutkan berdasarkan tanggal_masuk terkecil (ASC).
        $batches = StokMasukDetail::where('barang_id', $barangId)
            ->where('qty_sisa', '>', 0)
            ->join('stok_masuks', 'stok_masuk_details.stok_masuk_id', '=', 'stok_masuks.id')
            ->orderBy('stok_masuks.tanggal_masuk', 'asc')
            ->select('stok_masuk_details.*')
            ->get();

        // [Langkah 2: Validasi Total Ketersediaan Stok]
        // Efek: Menghitung total seluruh sisa stok dari seluruh batch aktif. Jika tidak cukup, hentikan proses.
        $totalStok = $batches->sum('qty_sisa');
        if ($totalStok < $qtyDiminta) {
            throw new \Exception(
                "Stok tidak mencukupi. Tersedia: {$totalStok}, dibutuhkan: {$qtyDiminta}."
            );
        }

        $sisaHarusDiambil = $qtyDiminta;
        $hasilPengambilan = [];

        // [Langkah 3: Iterasi Pemotongan FIFO (First Out)]
        // Efek: Memotong batch tertua terlebih dahulu. Jika kuantitas batch tertua habis namun permintaan belum terpenuhi,
        // sistem otomatis melanjutkan pemotongan ke batch tertua berikutnya hingga kuantitas terpenuhi 100%.
        foreach ($batches as $batch) {
            if ($sisaHarusDiambil <= 0) break;

            // Tentukan berapa yang bisa diambil dari batch ini (ambil sisa batch jika lebih kecil dari kebutuhan)
            $diambil = min($batch->qty_sisa, $sisaHarusDiambil);

            // Update kuantitas sisa pada database
            $batch->qty_sisa -= $diambil;
            $batch->save();

            // Catat alokasi batch untuk disimpan di tabel transaksi pengeluaran (distribusi_details)
            $hasilPengambilan[] = [
                'batch'      => $batch->batch,
                'barang_id'  => $barangId,
                'qty'        => $diambil,
            ];

            // Kurangi sisa kebutuhan yang harus diambil dari batch berikutnya
            $sisaHarusDiambil -= $diambil;
        }

        return $hasilPengambilan;
    }

    /**
     * Melakukan simulasi (pratinjau) perhitungan FIFO tanpa melakukan perubahan/pemotongan data di database.
     * 
     * Efek kode:
     * Digunakan oleh fitur "FIFO Preview" pada antarmuka pengguna agar Petugas/Admin dapat melihat
     * secara persis batch mana saja yang akan terpotong sebelum menekan tombol konfirmasi simpan.
     *
     * @param int $barangId ID barang yang ingin dipratinjau.
     * @param int $qtyDiminta Kuantitas yang direncanakan untuk dikeluarkan.
     * @return array Data informasi status kecukupan stok beserta rincian alokasi batch yang akan terpotong.
     */
    public function previewFifo(int $barangId, int $qtyDiminta): array
    {
        $batches = StokMasukDetail::where('barang_id', $barangId)
            ->where('qty_sisa', '>', 0)
            ->join('stok_masuks', 'stok_masuk_details.stok_masuk_id', '=', 'stok_masuks.id')
            ->orderBy('stok_masuks.tanggal_masuk', 'asc')
            ->select('stok_masuk_details.*', 'stok_masuks.tanggal_masuk', 'stok_masuks.no_masuk')
            ->get();

        $totalStok        = $batches->sum('qty_sisa');
        $sisaHarusDiambil = $qtyDiminta;
        $preview          = [];

        foreach ($batches as $batch) {
            if ($sisaHarusDiambil <= 0) break;
            $diambil = min($batch->qty_sisa, $sisaHarusDiambil);
            $preview[] = [
                'batch'        => $batch->batch,
                'no_masuk'     => $batch->no_masuk,
                'tanggal_masuk'=> $batch->tanggal_masuk,
                'qty_sisa'     => $batch->qty_sisa,
                'diambil'      => $diambil,
            ];
            $sisaHarusDiambil -= $diambil;
        }

        return [
            'preview'     => $preview,
            'total_stok'  => $totalStok,
            'cukup'       => $totalStok >= $qtyDiminta,
            'kurang'      => max(0, $qtyDiminta - $totalStok),
        ];
    }
}
