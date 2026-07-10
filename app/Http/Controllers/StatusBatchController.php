<?php
namespace App\Http\Controllers;

use App\Models\StokMasukDetail;
use App\Models\StokKeluarDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * ====================================================================================================
 * APA KEGUNAAN STATUS BATCH CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pelacak Riwayat Kelompok Pengiriman (Batch)" yang memantau setiap kali barang
 * dikirim ke gudang, dari batch berapa barang tersebut berasal dan bagaimana status kelayakan konsumsinya.
 *
 * Apa saja tugas controller ini?
 * 1. `index()`  : Menampilkan tabel seluruh batch barang, lengkap dengan informasi tanggal kadaluwarsa,
 *                 stok awal masuk, sisa stok batch saat ini, dan status kelayakannya (Layak/Hampir Kadaluwarsa/Kadaluwarsa).
 * 2. `update()` : Mengubah status kelayakan suatu batch secara manual oleh petugas audit gudang.
 * ====================================================================================================
 */
class StatusBatchController extends Controller
{
    /**
     * Menampilkan halaman pengolaan dan pemantauan daftar seluruh batch barang masuk.
     * Mengambil informasi barang beserta data stok masuk terkait dan menghitung rekapitulasi status tiap batch.
     */
    public function index()
    {
        $batches = StokMasukDetail::with(['barang', 'stokMasuk'])
            ->join('stok_masuks',
                'stok_masuk_details.stok_masuk_id',
                '=',
                'stok_masuks.id')
            ->orderBy('stok_masuks.tanggal_masuk', 'desc')
            ->select('stok_masuk_details.*')
            ->get();

        $ringkasan = $batches->groupBy('status')->map->count();

        return view('status_batch.index', compact('batches', 'ringkasan'));
    }

    /**
     * Memperbarui status dari suatu batch barang tertentu (misal: aktif, kadaluarsa, rusak, karantina, ditarik).
     * Khusus untuk role admin dan mengembalikan respon dalam format JSON (AJAX).
     */
    public function update(Request $request, StokMasukDetail $detail)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah status.',
            ], 403);
        }

        $validated = $request->validate([
            'status'     => 'required|in:aktif,kadaluarsa,rusak,karantina,ditarik',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            $statusLama     = $detail->status ?? 'aktif';
            $detail->status = $validated['status'];
            $detail->save();

            return response()->json([
                'success'     => true,
                'message'     => "Status batch {$detail->batch} berhasil diubah dari {$statusLama} ke {$validated['status']}.",
                'status_baru' => $validated['status'],
                'batch'       => $detail->batch,
                'info'        => StokMasukDetail::daftarStatus()[$validated['status']],
            ]);

        } catch (\Exception $e) {
            Log::error('Error update status batch: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghapus satu batch barang dari database (khusus role admin).
     * Melakukan validasi proteksi jika batch tersebut sudah pernah disalurkan/dikeluarkan ke penerima.
     */
    public function destroy(StokMasukDetail $detail)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus batch.',
            ], 403);
        }

        try {
            $sudahDisalurkan = StokKeluarDetail::where('batch', $detail->batch)
                                               ->exists();

            if ($sudahDisalurkan) {
                return response()->json([
                    'success' => false,
                    'message' => "Batch {$detail->batch} tidak bisa dihapus karena sudah pernah digunakan dalam distribusi.",
                ], 422);
            }

            $namaBatch = $detail->batch;
            $detail->delete();

            return response()->json([
                'success' => true,
                'message' => "Batch {$namaBatch} berhasil dihapus.",
            ]);

        } catch (\Exception $e) {
            Log::error('Error hapus batch: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage(),
            ], 500);
        }
    }
}
