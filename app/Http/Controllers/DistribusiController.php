<?php
namespace App\Http\Controllers;

use App\Models\StokKeluar;
use App\Models\StokKeluarDetail;
use App\Models\StokMasukDetail;
use App\Models\Barang;
use App\Models\Penerima;
use App\Services\FifoService;
use Illuminate\Http\Request;

/**
 * ====================================================================================================
 * APA KEGUNAAN DISTRIBUSI CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Manajer Penyaluran / Expedisi Gudang" yang bertugas mengelola proses pengeluaran
 * dan penyaluran barang bantuan sosial dari gudang Dinas Sosial kepada masyarakat/penerima manfaat.
 *
 * Apa saja tugas utama controller ini?
 * 1. `index()`   : Menampilkan daftar riwayat surat jalan / penyaluran barang keluar yang pernah dilakukan.
 * 2. `create()`  : Membuka formulir untuk mencatat penyaluran barang baru ke daerah bencana/penerima.
 * 3. `store()`   : Menyimpan data penyaluran baru dengan menerapkan sistem FIFO (First-In First-Out, barang
 *                  yang pertama masuk gudang akan dikeluarkan terlebih dahulu supaya tidak keburu kedaluwarsa).
 * 4. `show()`    : Melihat rincian surat jalan tertentu beserta daftar barang apa saja yang dikirimkan.
 * 5. `edit()` & `update()` : Mengubah data penyaluran jika ada salah ketik jumlah barang atau tujuan pengiriman.
 * 6. `destroy()` : Membatalkan/menghapus catatan distribusi dan otomatis mengembalikan stok barang ke gudang.
 * ====================================================================================================
 */
class DistribusiController extends Controller
{
    /**
     * Konstruktor untuk menyuntikkan layanan FifoService ke dalam controller.
     */
    public function __construct(private FifoService $fifo) {}

    /**
     * Menampilkan daftar riwayat transaksi distribusi barang keluar.
     * Dilengkapi fitur pencarian berdasarkan nomor transaksi atau nama penerima dan pengurutan data.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort   = $request->get('sort', 'tanggal_keluar');
        $dir    = $request->get('dir', 'desc');

        $allowedSorts = ['no_keluar', 'penerima', 'tanggal_keluar', 'jumlah_item'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal_keluar';
        }

        $query = StokKeluar::with(['penerima', 'details.barang', 'createdBy'])
            ->withCount('details');

        // Pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_keluar', 'like', "%{$search}%")
                  ->orWhereHas('penerima', function ($qp) use ($search) {
                      $qp->where('nama', 'like', "%{$search}%")
                         ->orWhere('kategori_penerima', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        if ($sort === 'penerima') {
            $query->join('penerimas', 'stok_keluars.penerima_id', '=', 'penerimas.id')
                  ->orderBy('penerimas.nama', $dir)
                  ->select('stok_keluars.*');
        } elseif ($sort === 'jumlah_item') {
            $query->orderBy('details_count', $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        $distribusi = $query->paginate(10)->withQueryString();

        return view('distribusi.index', compact('distribusi', 'search', 'sort', 'dir'));
    }

    /**
     * Menampilkan halaman form pembuatan transaksi distribusi (stok keluar) baru.
     * Mengambil daftar barang beserta stok real-time saat ini dan daftar penerima.
     */
    public function create()
    {
        $barangs = Barang::all()->map(function ($b) {
            $b->stok_saat_ini = $b->stokSaatIni();
            return $b;
        });
        $penerimas = Penerima::all();
        $noKeluar  = 'SK-' . date('Y') . '-' .
                     str_pad(StokKeluar::count() + 1, 3, '0', STR_PAD_LEFT);

        return view('distribusi.form', compact('barangs', 'penerimas', 'noKeluar'));
    }

    /**
     * Mensimulasikan (preview) pengambilan stok berdasarkan metode FIFO sebelum transaksi disimpan.
     * Mengembalikan respon JSON berisi rincian batch mana saja yang akan diambil dan kuantitasnya.
     */
    public function previewFifo(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'qty'       => 'required|integer|min:1',
        ]);

        $hasil  = $this->fifo->previewFifo($request->barang_id, $request->qty);
        $barang = Barang::find($request->barang_id);

        return response()->json([
            'barang'     => $barang->nama_barang,
            'satuan'     => $barang->satuan,
            'total_stok' => $hasil['total_stok'],
            'cukup'      => $hasil['cukup'],
            'kurang'     => $hasil['kurang'],
            'preview'    => $hasil['preview'],
        ]);
    }

    /**
     * Menyimpan transaksi distribusi (stok keluar) ke database menggunakan metode FIFO.
     * 
     * Efek kode terhadap sistem & database:
     * 1. Memvalidasi input penerima, tanggal, barang yang dipilih, serta jumlah yang diminta.
     * 2. Memanggil $this->fifo->keluarkanBarang() yang secara langsung MEMOTONG sisa kuantitas (qty_sisa) dari batch tertua di tabel `stok_masuk_details`.
     * 3. Membuat record baru sebagai header transaksi di tabel `stok_keluars` (nomor bukti otomatis SK-YYYY-XXX).
     * 4. Melakukan perulangan hasil pemotongan batch untuk dicatat satu per satu ke dalam tabel `stok_keluar_details` sebagai jejak audit FIFO.
     */
    public function store(Request $request)
    {
        // [Langkah 1: Validasi Input Form]
        $request->validate([
            'penerima_id'    => 'required|exists:penerimas,id',
            'tanggal_keluar' => 'required|date',
            'barang_id'      => 'required|exists:barangs,id',
            'qty'            => 'required|integer|min:1',
            'keterangan'     => 'nullable|string',
        ]);

        // [Langkah 2: Eksekusi Pemotongan Stok dari Batch Tertua (FIFO)]
        // Efek: Mengurangi kuantitas sisa batch di database secara otomatis dan mengembalikan daftar batch yang terpotong.
        $hasilFifo = $this->fifo->keluarkanBarang(
            $request->barang_id,
            $request->qty
        );

        // [Langkah 3: Pembuatan Bukti Header Transaksi Keluar]
        $keluar = StokKeluar::create([
            'no_keluar'      => 'SK-' . date('Y') . '-' .
                                str_pad(StokKeluar::count() + 1, 3, '0', STR_PAD_LEFT),
            'penerima_id'    => $request->penerima_id,
            'tanggal_keluar' => $request->tanggal_keluar,
            'keterangan'     => $request->keterangan,
            'created_by'     => auth()->id(),
        ]);

        // [Langkah 4: Pencatatan Detail Rincian Batch yang Disalurkan]
        // Efek: Mencatat kode batch asal yang barangnya diambil agar bisa dilacak saat audit atau pengembalian stok.
        foreach ($hasilFifo as $item) {
            StokKeluarDetail::create([
                'stok_keluar_id' => $keluar->id,
                'barang_id'      => $item['barang_id'],
                'qty'            => $item['qty'],
                'batch'          => $item['batch'],
            ]);
        }

        return redirect()->route('distribusi.index')
                         ->with('success', "Distribusi {$keluar->no_keluar} berhasil dicatat dengan metode FIFO!");
    }

    /**
     * Menampilkan rincian lengkap dari suatu transaksi distribusi barang keluar.
     * Termasuk informasi penerima, pencatat, serta rincian batch FIFO yang terpotong.
     */
    public function show(StokKeluar $distribusi)
    {
        $distribusi->load(['penerima', 'details.barang', 'createdBy']);
        return view('distribusi.show', compact('distribusi'));
    }

    /**
     * Menampilkan form edit informasi transaksi distribusi (khusus role admin).
     * Admin hanya boleh mengubah penerima, tanggal, dan keterangan, tidak boleh mengubah item/qty karena terikat alur FIFO.
     */
    public function edit(StokKeluar $distribusi)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengedit data ini.');
        }

        $penerimas = Penerima::all();
        return view('distribusi.edit', compact('distribusi', 'penerimas'));
    }

    /**
     * Memperbarui data informasi transaksi distribusi di database (khusus role admin).
     */
    public function update(Request $request, StokKeluar $distribusi)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'penerima_id'    => 'required|exists:penerimas,id',
            'tanggal_keluar' => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        $distribusi->update($request->only(
            'penerima_id', 'tanggal_keluar', 'keterangan'
        ));

        return redirect()->route('distribusi.index')
                         ->with('success', "Distribusi {$distribusi->no_keluar} berhasil diperbarui.");
    }

    /**
     * Menghapus transaksi distribusi dan mengembalikan seluruh kuantitas stok yang keluar ke batch asalnya (khusus role admin).
     * 
     * Efek kode terhadap sistem & database:
     * 1. Memeriksa peran pengguna (harus admin).
     * 2. Menelusuri seluruh rincian barang yang pernah dikelompokkan dalam nomor bukti transaksi ini (`$distribusi->details`).
     * 3. MENGEMBALIKAN (menambahkan kembali) kuantitas barang ke kolom `qty_sisa` pada tabel `stok_masuk_details` berdasarkan kode `batch` asalnya.
     * 4. Menghapus rincian dan header transaksi distribusi dari database, menjaga konsistensi alur FIFO tetap akurat 100%.
     */
    public function destroy(StokKeluar $distribusi)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $noKeluar = $distribusi->no_keluar;

        // [Langkah 1: Pengembalian Stok ke Batch Asal (Rollback FIFO)]
        // Efek: Mencari batch asal di tabel stok_masuk_details berdasarkan nomor batch, lalu menambahkan kembali qty yang sempat keluar.
        foreach ($distribusi->details as $detail) {
            $batchAsal = StokMasukDetail::where('batch', $detail->batch)->first();
            if ($batchAsal) {
                $batchAsal->qty_sisa += $detail->qty;
                $batchAsal->save();
            }
        }

        // [Langkah 2: Penghapusan Catatan Transaksi dari Database]
        $distribusi->details()->delete();
        $distribusi->delete();

        return redirect()->route('distribusi.index')
                         ->with('success', "Distribusi {$noKeluar} berhasil dihapus. Stok telah dikembalikan ke batch asal secara akurat.");
    }
}
