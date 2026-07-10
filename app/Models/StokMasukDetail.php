<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StokMasukDetail extends Model
{
    protected $fillable = [
        'stok_masuk_id',
        'barang_id',
        'qty',
        'qty_sisa',
        'harga',
        'expire_date',
        'batch',
        'status',
    ];

    protected $casts = [
        'expire_date' => 'date',
    ];

    // ===== RELASI =====

    /**
     * Relasi ke model StokMasuk (induk transaksi masuk).
     * Mengambil informasi header dan nama supplier dari transaksi masuk yang memuat item batch ini.
     */
    public function stokMasuk()
    {
        return $this->belongsTo(StokMasuk::class, 'stok_masuk_id');
    }

    /**
     * Relasi ke model Barang.
     * Mengambil data barang yang masuk pada batch ini.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    // ===== HELPER STATUS MANUAL =====

    /**
     * Menyediakan daftar lengkap konfigurasi status batch barang (aktif, kadaluarsa, rusak, karantina, ditarik)
     * beserta label, warna teks, warna background, dan ikon untuk tampilan antarmuka.
     */
    public static function daftarStatus(): array
    {
        return [
            'aktif'      => ['label' => 'Aktif',      'warna' => '#2e7d32', 'bg' => '#e8f5e9', 'icon' => '✅'],
            'kadaluarsa' => ['label' => 'Kadaluarsa', 'warna' => '#c62828', 'bg' => '#fdecea', 'icon' => '💀'],
            'rusak'      => ['label' => 'Rusak',      'warna' => '#6d4c41', 'bg' => '#efebe9', 'icon' => '🔴'],
            'karantina'  => ['label' => 'Karantina',  'warna' => '#f57f17', 'bg' => '#fff8e1', 'icon' => '⚠️'],
            'ditarik'    => ['label' => 'Ditarik',    'warna' => '#1565c0', 'bg' => '#e3f2fd', 'icon' => '↩️'],
        ];
    }

    /**
     * Mengambil konfigurasi tampilan status untuk batch saat ini dari `daftarStatus()`.
     */
    public function infoStatus(): array
    {
        return self::daftarStatus()[$this->status]
            ?? ['label' => $this->status, 'warna' => '#888', 'bg' => '#f5f5f5', 'icon' => '❓'];
    }

    // ===== HELPER KADALUARSA =====

    /**
     * Mengecek dan menentukan status kedaluwarsa berdasarkan selisih hari dengan tanggal kedaluwarsa (`expire_date`).
     * Mengembalikan status: `kadaluarsa` (<0 hari), `kritis` (<=7 hari), `mendekat` (<=30 hari), atau `aman`.
     */
    public function statusKadaluarsa(): string
    {
        if (!$this->expire_date) return 'tidak_ada';

        $sisaHari = now()->diffInDays($this->expire_date, false);

        if ($sisaHari < 0)   return 'kadaluarsa';
        if ($sisaHari <= 7)  return 'kritis';
        if ($sisaHari <= 30) return 'mendekat';
        return 'aman';
    }

    /**
     * Menghitung sisa waktu (dalam hari integer) hingga tanggal kedaluwarsa tiba.
     * Mengembalikan nilai negatif jika sudah melewati tanggal kedaluwarsa.
     */
    public function sisaHariKadaluarsa(): ?int
    {
        if (!$this->expire_date) return null;
        return (int) now()->diffInDays($this->expire_date, false);
    }

    /**
     * Mengecek apakah batch ini memerlukan perhatian khusus atau tindak lanjut (kritis, mendekati kedaluwarsa, atau sudah kedaluwarsa).
     */
    public function isPerluPerhatian(): bool
    {
        return in_array($this->statusKadaluarsa(), ['kadaluarsa', 'kritis', 'mendekat']);
    }
}
