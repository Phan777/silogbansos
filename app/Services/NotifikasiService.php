<?php
namespace App\Services;

use App\Models\Barang;
use App\Models\StokMasukDetail;
use App\Models\Notifikasi;

class NotifikasiService
{
    const BATAS_STOK_LAMA  = 30; // hari
    const BATAS_KADALUARSA = 30; // hari ke depan

    public function generate(): void
    {
        // Hapus notifikasi lama, buat ulang fresh
        Notifikasi::truncate();

        $this->cekStokMinimum();
        $this->cekStokLama();
        $this->cekKadaluarsa();
    }

    // Kondisi 1: Stok habis atau di bawah minimum
    private function cekStokMinimum(): void
    {
        Barang::all()->each(function ($barang) {
            $totalStok = StokMasukDetail::where('barang_id', $barang->id)
                                        ->sum('qty_sisa');

            if ($totalStok == 0) {
                $this->buat(
                    'minimum',
                    'Stok Habis',
                    "Stok {$barang->nama_barang} telah habis (0 {$barang->satuan}). Distribusi tidak dapat dilakukan."
                );
            } elseif ($totalStok <= $barang->stok_minimum) {
                $this->buat(
                    'minimum',
                    'Stok Minimum',
                    "Stok {$barang->nama_barang} tersisa {$totalStok} {$barang->satuan} (batas minimum: {$barang->stok_minimum}). Segera lakukan pengadaan."
                );
            }
        });
    }

    // Kondisi 2: Batch sudah lama di gudang tapi belum terdistribusi
    private function cekStokLama(): void
    {
        StokMasukDetail::where('qty_sisa', '>', 0)
            ->with(['stokMasuk', 'barang'])
            ->get()
            ->each(function ($detail) {
                $umurHari = now()->diffInDays($detail->stokMasuk->tanggal_masuk);

                if ($umurHari > self::BATAS_STOK_LAMA) {
                    $this->buat(
                        'lama',
                        'Stok Lama Belum Terdistribusi',
                        "{$detail->barang->nama_barang} (batch {$detail->batch}, masuk {$detail->stokMasuk->tanggal_masuk->format('d M Y')}) sudah {$umurHari} hari di gudang. Sisa: {$detail->qty_sisa} {$detail->barang->satuan}. Prioritaskan distribusi."
                    );
                }
            });
    }

    // Kondisi 3: Barang mendekati tanggal kadaluarsa
    private function cekKadaluarsa(): void
    {
        StokMasukDetail::where('qty_sisa', '>', 0)
            ->whereNotNull('expire_date')
            ->whereDate('expire_date', '<=', now()->addDays(self::BATAS_KADALUARSA))
            ->whereDate('expire_date', '>=', now())
            ->with('barang')
            ->get()
            ->each(function ($detail) {
                $sisaHari = now()->diffInDays($detail->expire_date);
                $this->buat(
                    'kadaluarsa',
                    'Mendekati Kadaluarsa',
                    "{$detail->barang->nama_barang} (batch {$detail->batch}) akan kadaluarsa dalam {$sisaHari} hari pada {$detail->expire_date->format('d M Y')}. Segera distribusikan."
                );
            });
    }

    private function buat(string $tipe, string $judul, string $pesan): void
    {
        Notifikasi::create([
            'tipe'   => $tipe,
            'judul'  => $judul,
            'pesan'  => $pesan,
            'status' => 'unread',
        ]);
    }
}
