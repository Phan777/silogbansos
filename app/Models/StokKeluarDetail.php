<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StokKeluarDetail extends Model
{
    protected $fillable = [
        'stok_keluar_id', 'barang_id', 'qty', 'batch'
    ];

    /**
     * Relasi ke model StokKeluar (induk transaksi keluar).
     * Mengambil informasi header dari transaksi distribusi yang memuat item/detail ini.
     */
    public function stokKeluar()
    {
        return $this->belongsTo(StokKeluar::class, 'stok_keluar_id');
    }

    /**
     * Relasi ke model Barang.
     * Mengambil informasi barang yang didistribusikan pada item ini.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
