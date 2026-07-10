<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model StokMasuk — Merepresentasikan entitas/tabel transaksi utama (header) barang masuk ke gudang logistik.
 * Efek kode: Menyimpan nomor bukti transaksi, nama supplier teks bebas, tanggal transaksi, jalur file foto kwitansi, serta identitas pencatat.
 */
class StokMasuk extends Model
{
    /**
     * Kolom-kolom yang diizinkan untuk diisi secara massal (Mass Assignment).
     * - no_masuk: Kode unik transaksi (Contoh: SM-2026-001).
     * - nama_supplier: Nama pihak pengirim/donatur yang diketik langsung oleh petugas.
     * - tanggal_masuk: Waktu fisik penerimaan barang di gudang.
     * - file_kwitansi: Path relatif foto/PDF bukti transaksi di folder storage/app/public/kwitansi.
     * - created_by: ID user (admin/petugas) yang melakukan input data.
     */
    protected $fillable = [
        'no_masuk', 'nama_supplier', 'tanggal_masuk', 'file_kwitansi', 'created_by'
    ];

    /**
     * Tipe casting untuk otomatis mengubah format tanggal database menjadi tipe Carbon Date di PHP.
     */
    protected $casts = ['tanggal_masuk' => 'date'];

    /**
     * Relasi ke model StokMasukDetail (One-to-Many).
     * Efek kode: Memungkinkan pemanggilan $stokMasuk->details untuk mengambil seluruh rincian batch barang yang masuk pada nomor transaksi ini.
     */
    public function details()
    {
        return $this->hasMany(StokMasukDetail::class, 'stok_masuk_id');
    }

    /**
     * Relasi ke model User (Many-to-One).
     * Efek kode: Memungkinkan pemanggilan $stokMasuk->createdBy->name untuk mengetahui siapa petugas yang mencatat transaksi ini.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
