<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StokKeluar extends Model
{
    protected $fillable = [
        'no_keluar', 'penerima_id', 'tanggal_keluar',
        'keterangan', 'created_by'
    ];

    protected $casts = ['tanggal_keluar' => 'date'];

    /**
     * Relasi ke model Penerima.
     * Mengambil data penerima yang menerima distribusi barang pada transaksi ini.
     */
    public function penerima()
    {
        return $this->belongsTo(Penerima::class, 'penerima_id');
    }

    /**
     * Relasi ke model StokKeluarDetail (one-to-many).
     * Mengambil daftar item/rincian barang yang keluar beserta alokasi batch FIFO pada transaksi ini.
     */
    public function details()
    {
        return $this->hasMany(StokKeluarDetail::class, 'stok_keluar_id');
    }

    /**
     * Relasi ke model User.
     * Mengambil data akun petugas/admin yang mencatat atau membuat transaksi distribusi ini.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
