<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

/**
 * ====================================================================================================
 * APA KEGUNAAN KATEGORI CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pengatur Kelompok / Rak Gudang" yang mengelompokkan berbagai jenis barang bantuan.
 * Misalnya: Kategori "Sembako & Pangan", Kategori "Pakaian & Selimut", Kategori "Obat-obatan & Medis".
 *
 * Apa saja tugas controller ini?
 * 1. `index()`  : Menampilkan semua kategori yang ada beserta total berapa jenis barang di setiap kategori.
 * 2. `store()`  : Menambahkan nama kategori baru (contoh: menambahkan kategori "Peralatan Mandi").
 * 3. `update()` : Mengubah atau memperbaiki nama/deskripsi kategori yang sudah ada.
 * 4. `destroy()`: Menghapus kategori (hanya diperbolehkan jika belum ada barang yang memakai kategori tersebut).
 * ====================================================================================================
 */
class KategoriController extends Controller
{
    /**
     * Menampilkan daftar semua kategori barang beserta jumlah barang yang terdaftar di dalam setiap kategori.
     */
    public function index()
    {
        $kategoris = Kategori::withCount('barangs')->get();
        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menyimpan kategori barang baru ke dalam database.
     * Memastikan nama kategori unik dan tidak duplikat.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori',
            'deskripsi'     => 'nullable',
        ]);
        Kategori::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Memperbarui data informasi kategori barang di database.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $kategori->id,
        ]);
        $kategori->update($request->all());
        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus kategori barang dari database.
     * Mencegah penghapusan jika kategori tersebut masih digunakan oleh satu atau lebih data barang.
     */
    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada barang!');
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
