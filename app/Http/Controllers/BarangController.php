<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokMasukDetail;
use App\Models\StokKeluarDetail;
use Illuminate\Http\Request;

/**
 * ====================================================================================================
 * APA KEGUNAAN BARANG CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini bertugas sebagai "Pengelola Katalog Induk" untuk semua jenis barang bantuan sosial
 * yang dimiliki oleh Dinas Sosial (misalnya: Beras Premium 10 Kg, Minyak Goreng, Gula Pasir, Selimut).
 *
 * Apa saja tugas controller ini?
 * 1. `index()`   : Menampilkan daftar seluruh katalog barang di tabel, lengkap dengan informasi sisa stoknya.
 * 2. `create()`  : Membuka formulir untuk mendaftarkan jenis barang bantuan baru yang belum pernah ada sebelumnya.
 * 3. `store()`   : Menyimpan barang baru tersebut ke database (termasuk menyimpan kode barang, misal BRG-001).
 * 4. `show()`    : Menampilkan kartu riwayat lengkap 1 barang (kapan saja masuk dan kapan saja keluar/disalurkan).
 * 5. `edit()`    : Membuka formulir edit kalau misal ingin mengubah batas minimum stok peringatan.
 * 6. `update()`  : Menyimpan perubahan nama barang atau batas minimum tersebut ke database.
 * 7. `destroy()` : Menghapus jenis barang dari katalog (dengan catatan: kalau barangnya sudah punya riwayat
 *                  masuk atau keluar, sistem akan menolak hapus supaya riwayat audit logistik tidak rusak!).
 * ====================================================================================================
 */
class BarangController extends Controller
{
    /**
     * Menampilkan daftar semua barang yang tersedia beserta kategori dan informasi stok saat ini.
     * Melakukan paginasi untuk tampilan tabel data barang.
     */
    public function index()
    {
        $barangs = Barang::with(['kategori', 'stokMasukDetails'])
            ->paginate(10);

        $barangs->getCollection()->transform(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();
            return $b;
        });

        return view('barang.index', compact('barangs'));
    }

    /**
     * Menampilkan halaman form untuk menambah data barang baru.
     * Mengambil daftar kategori sebagai pilihan pada form input.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.form', compact('kategoris'));
    }

    /**
     * Menyimpan data barang baru ke dalam database.
     * Memvalidasi kode barang (harus unik), nama, kategori, satuan, dan stok minimum.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'kode_barang'  => 'required|unique:barangs,kode_barang',
            'nama_barang'  => 'required|string|max:100',
            'satuan'       => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:1',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman form edit untuk mengubah data barang yang sudah ada.
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.form', compact('barang', 'kategoris'));
    }

    /**
     * Memperbarui informasi data barang di database.
     * Memvalidasi input dan memastikan kode barang tidak duplikat dengan barang lain.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'kode_barang'  => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang'  => 'required|string|max:100',
            'satuan'       => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:1',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Menghapus data barang beserta seluruh riwayat detail stok masuk (batch) yang terkait dari database.
     */
    public function destroy(Barang $barang)
    {
        StokMasukDetail::where('barang_id', $barang->id)->delete();
        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Barang dan semua batch berhasil dihapus!');
    }

    /**
     * Mengambil daftar batch stok masuk dari suatu barang tertentu dalam format JSON.
     * Digunakan oleh modal di antarmuka (AJAX) untuk memeriksa status atau menghapus batch tertentu.
     */
    public function getBatches(Barang $barang)
    {
        $batches = StokMasukDetail::where('barang_id', $barang->id)
            ->join('stok_masuks',
                'stok_masuk_details.stok_masuk_id', '=', 'stok_masuks.id')
            ->orderBy('stok_masuks.tanggal_masuk', 'asc')
            ->select('stok_masuk_details.*',
                     'stok_masuks.tanggal_masuk as tgl_masuk')
            ->get()
            ->map(function ($d) {
                return [
                    'id'               => $d->id,
                    'batch'            => $d->batch,
                    'qty'              => number_format($d->qty),
                    'qty_sisa'         => number_format($d->qty_sisa),
                    'tgl_masuk'        => \Carbon\Carbon::parse($d->tgl_masuk)
                                                        ->format('d M Y'),
                    'sudah_distribusi' => StokKeluarDetail::where('batch', $d->batch)
                                                           ->exists(),
                ];
            });

        return response()->json(['batches' => $batches]);
    }
}
