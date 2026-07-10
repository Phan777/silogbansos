<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kategori_id', 'kode_barang', 'nama_barang',
        'satuan', 'stok_minimum', 'deskripsi'
    ];

    /**
     * Relasi ke model Kategori.
     * Mengambil informasi kategori/kelompok dari barang ini.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi ke model StokMasukDetail (batch masuk).
     * Mengambil seluruh rincian riwayat batch stok masuk yang berelasi dengan barang ini.
     */
    public function stokMasukDetails()
    {
        return $this->hasMany(StokMasukDetail::class, 'barang_id');
    }

    /**
     * Menghitung total stok barang saat ini yang tersedia secara real-time.
     * Dijumlahkan dari seluruh kuantitas sisa (`qty_sisa`) dari setiap batch masuk yang masih ada.
     */
    public function stokSaatIni(): int
    {
        return $this->stokMasukDetails()->sum('qty_sisa');
    }
}
