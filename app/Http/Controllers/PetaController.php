<?php
namespace App\Http\Controllers;

use App\Models\Penerima;
use App\Models\StokKeluar;

/**
 * ====================================================================================================
 * APA KEGUNAAN PETA CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pusat Kendali GIS / Peta Interaktif" yang memetakan seluruh titik desa/penerima
 * bantuan sosial di atas peta digital (seperti Google Maps / Leaflet) dengan titik koordinat GPS.
 *
 * Apa saja tugas controller ini?
 * 1. `index()` : Mengumpulkan koordinat (latitude & longitude) dari setiap titik penerima bantuan, lalu
 *                mengirimkannya ke halaman peta interaktif supaya pimpinan bisa melihat daerah mana saja yang
 *                sudah dikirimi bantuan dan daerah mana yang belum terjangkau.
 * ====================================================================================================
 */
class PetaController extends Controller
{
    /**
     * Menampilkan peta pemantauan (GIS/peta interaktif) sebaran lokasi penerima bantuan sosial.
     * Mengumpulkan titik koordinat latitude & longitude penerima beserta riwayat distribusi terakhir untuk ditampilkan pada marker peta.
     */
    public function index()
    {
        // Ambil semua penerima yang punya koordinat
        $penerimas = Penerima::whereNotNull('lat')
                             ->whereNotNull('lng')
                             ->get();

        // Ambil data distribusi terakhir per penerima
        $distribusiTerakhir = StokKeluar::with(['penerima', 'details.barang'])
                                        ->latest()
                                        ->get()
                                        ->groupBy('penerima_id');

        // Gabungkan data penerima dengan riwayat distribusinya
        $markerData = $penerimas->map(function ($p) use ($distribusiTerakhir) {
            $riwayat = $distribusiTerakhir->get($p->id, collect());

            return [
                'id'                => $p->id,
                'nama'              => $p->nama,
                'nik'               => $p->nik,
                'alamat'            => $p->alamat,
                'no_telp'           => $p->no_telp ?? '-',
                'kategori_penerima' => $p->kategori_penerima,
                'lat'               => (float) $p->lat,
                'lng'               => (float) $p->lng,
                'lokasi_ket'        => $p->lokasi_ket ?? '-',
                'total_distribusi'  => $riwayat->count(),
                'distribusi_terakhir' => $riwayat->first()
                    ? $riwayat->first()->tanggal_keluar->format('d M Y')
                    : 'Belum pernah',
            ];
        });

        // Ringkasan per kategori
        $ringkasan = $penerimas->groupBy('kategori_penerima')
                               ->map->count();

        return view('peta.index', [
            'markerData' => $markerData,
            'ringkasan'  => $ringkasan,
            'total'      => $penerimas->count(),
        ]);
    }
}
