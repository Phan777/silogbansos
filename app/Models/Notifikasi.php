<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan entitas Notifikasi/Peringatan sistem logistik.
 * Menyimpan pesan peringatan terkait stok minimum, batch lama, atau kedaluwarsa beserta status pembacaan (`unread`/`read`).
 */
class Notifikasi extends Model
{
    protected $fillable = ['tipe', 'judul', 'pesan', 'status'];
}
