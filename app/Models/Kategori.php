<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori', 'deskripsi'];

    /**
     * Relasi ke model Barang (one-to-many).
     * Mengambil daftar seluruh barang yang terdaftar di bawah kategori ini.
     */
    public function barangs()
    {
        return $this->hasMany(Barang::class, 'kategori_id');
    }
}
