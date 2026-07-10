<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Penerima extends Model
{
    protected $fillable = [
        'nik', 'nama', 'alamat', 'no_telp',
        'kategori_penerima', 'lat', 'lng', 'lokasi_ket'
    ];

    /**
     * Relasi ke model StokKeluar (one-to-many).
     * Mengambil riwayat seluruh transaksi distribusi barang yang pernah disalurkan kepada penerima ini.
     */
    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class, 'penerima_id');
    }
}
