<?php
namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Services\NotifikasiService;

/**
 * ====================================================================================================
 * APA KEGUNAAN NOTIFIKASI CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Lonceng Peringatan / Alarm Sistem" yang bertugas memberi tahu admin dan petugas
 * apabila ada situasi kritis terkait barang logistik yang memerlukan tindakan segera.
 *
 * Apa saja tugas controller ini?
 * 1. `index()`      : Menampilkan seluruh daftar pesan notifikasi/alarm di satu halaman khusus.
 * 2. `markRead()`   : Menandai 1 notifikasi bahwa pesan tersebut sudah dibaca dan sedang ditangani oleh petugas.
 * 3. `markAllRead()`: Menandai semua notifikasi yang ada sekaligus sebagai "Sudah Dibaca" dengan 1 kali klik.
 * ====================================================================================================
 */
class NotifikasiController extends Controller
{
    /**
     * Konstruktor untuk menyuntikkan layanan NotifikasiService ke dalam controller.
     */
    public function __construct(private NotifikasiService $service) {}

    /**
     * Menampilkan daftar semua peringatan dan notifikasi sistem (stok minimum, batch lama menumpuk, dan barang mendekati kedaluwarsa).
     * Secara otomatis memanggil pembuatan (generate) notifikasi terbaru setiap kali halaman ini diakses.
     */
    public function index()
    {
        // Setiap buka halaman notifikasi, generate ulang
        $this->service->generate();

        $notifikasis = Notifikasi::latest()->get();
        $grouped     = $notifikasis->groupBy('tipe');

        return view('notifikasi.index', [
            'notifikasis'   => $notifikasis,
            'grouped'       => $grouped,
            'totalUnread'   => $notifikasis->where('status', 'unread')->count(),
            'totalMinimum'  => ($grouped['minimum'] ?? collect())->count(),
            'totalLama'     => ($grouped['lama'] ?? collect())->count(),
            'totalKadaluarsa' => ($grouped['kadaluarsa'] ?? collect())->count(),
        ]);
    }

    /**
     * Menandai satu item notifikasi tertentu sebagai sudah dibaca (`read`).
     */
    public function markRead(Notifikasi $notifikasi)
    {
        $notifikasi->update(['status' => 'read']);
        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Menandai seluruh item notifikasi yang belum dibaca (`unread`) menjadi sudah dibaca sekaligus.
     */
    public function markAllRead()
    {
        Notifikasi::where('status', 'unread')->update(['status' => 'read']);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
