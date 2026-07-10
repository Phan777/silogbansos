<?php
namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Models\StokMasukDetail;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ====================================================================================================
 * APA KEGUNAAN STOK MASUK CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pelayan / Manajer Dapur" yang bertugas mengelola semua urusan penerimaan barang baru
 * dari pengirim/donatur untuk masuk ke gudang Dinas Sosial.
 *
 * Apa saja yang dikerjakan oleh pelayan ini?
 * 1. `index()`   : Menampilkan tabel daftar seluruh nota/bukti barang masuk yang pernah dicatat.
 * 2. `create()`  : Membuka halaman formulir kosong untuk mencatat barang masuk baru + nomor otomatis.
 * 3. `store()`   : Menerima data dari formulir, menyimpan foto/PDF kwitansi ke folder storage server,
 *                  lalu menambahkan kuantitas barang ke dalam batch baru (inilah awal mula stok FIFO!).
 * 4. `show()`    : Menampilkan rincian isi 1 nota barang masuk (barang apa saja yang dibawa truk itu).
 * 5. `edit()`    : Membuka kembali formulir untuk memperbaiki kesalahan ketik pada tanggal atau nama pengirim.
 * 6. `update()`  : Menyimpan hasil perbaikan salah ketik tersebut (sekaligus ganti foto kwitansi kalau file lama salah).
 * 7. `destroy()` : Menghapus nota barang masuk beserta seluruh batch-nya, sekaligus menghapus foto kwitansi
 *                  dari hard disk server supaya memori server tidak penuh (hemat ruang penyimpanan).
 * ====================================================================================================
 */
class StokMasukController extends Controller
{
    /**
     * Menampilkan daftar riwayat transaksi stok masuk.
     * Dilengkapi dengan fitur pencarian berdasarkan nomor transaksi atau nama supplier,
     * serta pengurutan data berdasarkan kolom yang dipilih.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort   = $request->get('sort', 'tanggal_masuk');
        $dir    = $request->get('dir', 'desc');

        $allowedSorts = ['no_masuk', 'tanggal_masuk', 'supplier', 'jumlah_item'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal_masuk';
        }

        $query = StokMasuk::with(['details.barang', 'createdBy'])
            ->withCount('details');

        // Pencarian — berdasarkan no transaksi atau nama supplier
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_masuk', 'like', "%{$search}%")
                  ->orWhere('nama_supplier', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($sort === 'supplier') {
            $query->orderBy('nama_supplier', $dir);
        } elseif ($sort === 'jumlah_item') {
            $query->orderBy('details_count', $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        $stokMasuks = $query->paginate(10)->withQueryString();

        return view('stok_masuk.index', compact('stokMasuks', 'search', 'sort', 'dir'));
    }

    /**
     * Menampilkan halaman form untuk mencatat transaksi barang masuk baru.
     * Mengambil daftar barang yang tersedia dan membuat nomor transaksi otomatis (format SM-YYYY-XXX).
     */
    public function create()
    {
        $barangs   = Barang::all();
        $noMasuk   = 'SM-' . date('Y') . '-' .
                     str_pad(StokMasuk::count() + 1, 3, '0', STR_PAD_LEFT);

        return view('stok_masuk.form', compact('barangs', 'noMasuk'));
    }

    /**
     * Menyimpan data transaksi stok masuk beserta detail barang ke dalam database.
     * Memvalidasi inputan (termasuk nama supplier teks bebas dan detail item) serta menghasilkan kode batch untuk setiap barang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'file_kwitansi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'barang_id'     => 'required|array|min:1',
            'barang_id.*'   => 'required|exists:barangs,id',
            'qty.*'         => 'required|integer|min:1',
            'harga.*'       => 'required|numeric|min:0',
            'expire_date.*' => 'nullable|date',
        ]);

        $filePath = null;
        if ($request->hasFile('file_kwitansi')) {
            $filePath = $request->file('file_kwitansi')->store('kwitansi', 'public');
        }

        $stokMasuk = StokMasuk::create([
            'no_masuk'      => 'SM-' . date('Y') . '-' .
                               str_pad(StokMasuk::count() + 1, 3, '0', STR_PAD_LEFT),
            'nama_supplier' => $request->nama_supplier,
            'tanggal_masuk' => $request->tanggal_masuk,
            'file_kwitansi' => $filePath,
            'created_by'    => auth()->id(),
        ]);

        foreach ($request->barang_id as $i => $barangId) {
            $huruf = chr(65 + $i);
            $batch = 'B-' . substr($stokMasuk->no_masuk, -3) . $huruf;

            StokMasukDetail::create([
                'stok_masuk_id' => $stokMasuk->id,
                'barang_id'     => $barangId,
                'qty'           => $request->qty[$i],
                'qty_sisa'      => $request->qty[$i],
                'harga'         => $request->harga[$i],
                'expire_date'   => $request->expire_date[$i] ?? null,
                'batch'         => $batch,
                'status'        => 'aktif',
            ]);
        }

        return redirect()->route('stok-masuk.index')
                         ->with('success', "Stok masuk {$stokMasuk->no_masuk} berhasil dicatat!");
    }

    /**
     * Menampilkan detail informasi dari suatu transaksi stok masuk.
     * Termasuk informasi supplier, pencatat, serta daftar barang dan kode batch FIFO yang masuk.
     */
    public function show(StokMasuk $stokMasuk)
    {
        $stokMasuk->load(['details.barang', 'createdBy']);
        return view('stok_masuk.show', compact('stokMasuk'));
    }

    /**
     * Menampilkan form edit transaksi stok masuk (khusus untuk role admin).
     * Admin hanya diperbolehkan mengubah nama supplier dan tanggal transaksi agar tidak merusak perhitungan FIFO.
     */
    public function edit(StokMasuk $stokMasuk)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengedit data ini.');
        }

        return view('stok_masuk.edit', compact('stokMasuk'));
    }

    /**
     * Memperbarui data transaksi stok masuk di database (khusus role admin).
     * Memvalidasi dan memperbarui kolom nama_supplier, tanggal_masuk, serta mengganti file_kwitansi jika ada.
     */
    public function update(Request $request, StokMasuk $stokMasuk)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'file_kwitansi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $data = $request->only('nama_supplier', 'tanggal_masuk');

        if ($request->hasFile('file_kwitansi')) {
            if ($stokMasuk->file_kwitansi && Storage::disk('public')->exists($stokMasuk->file_kwitansi)) {
                Storage::disk('public')->delete($stokMasuk->file_kwitansi);
            }
            $data['file_kwitansi'] = $request->file('file_kwitansi')->store('kwitansi', 'public');
        }

        $stokMasuk->update($data);

        return redirect()->route('stok-masuk.index')
                         ->with('success', "Transaksi {$stokMasuk->no_masuk} berhasil diperbarui.");
    }

    /**
     * Menghapus transaksi stok masuk beserta detail barangnya (khusus role admin).
     * Transaksi hanya dapat dihapus apabila seluruh barang di dalamnya belum ada yang terdistribusi (qty_sisa == qty).
     */
    public function destroy(StokMasuk $stokMasuk)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $sudahDipakai = $stokMasuk->details->contains(function ($d) {
            return $d->qty_sisa < $d->qty;
        });

        if ($sudahDipakai) {
            return back()->with('error',
                "Transaksi {$stokMasuk->no_masuk} tidak bisa dihapus karena sebagian stoknya sudah didistribusikan."
            );
        }

        if ($stokMasuk->file_kwitansi && Storage::disk('public')->exists($stokMasuk->file_kwitansi)) {
            Storage::disk('public')->delete($stokMasuk->file_kwitansi);
        }

        $noMasuk = $stokMasuk->no_masuk;
        $stokMasuk->details()->delete();
        $stokMasuk->delete();

        return redirect()->route('stok-masuk.index')
                         ->with('success', "Transaksi {$noMasuk} berhasil dihapus.");
    }
}
