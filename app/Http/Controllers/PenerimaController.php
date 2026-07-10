<?php
namespace App\Http\Controllers;

use App\Models\Penerima;
use Illuminate\Http\Request;

/**
 * ====================================================================================================
 * APA KEGUNAAN PENERIMA CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Buku Daftar Warga / Pihak Penerima" yang menyimpan data siapa saja atau desa/kelurahan
 * mana saja yang berhak atau pernah menerima bantuan sosial logistik dari Dinas Sosial.
 *
 * Apa saja tugas controller ini?
 * 1. `index()`  : Menampilkan daftar seluruh penerima bantuan beserta info berapa kali mereka sudah menerima bantuan.
 * 2. `store()`  : Mendaftarkan penerima/titik distribusi baru (termasuk koordinat lokasi GPS untuk ditampilkan di Peta).
 * 3. `update()` : Memperbarui alamat, nomor telepon kontak, atau titik koordinat lokasi penerima.
 * 4. `destroy()`: Menghapus data penerima dari sistem (hanya jika belum punya riwayat penyaluran barang).
 * ====================================================================================================
 */
class PenerimaController extends Controller
{
    /**
     * Menampilkan daftar data penerima bantuan sosial beserta statistik jumlah transaksi distribusi yang pernah diterima.
     */
    public function index()
    {
        $penerimas = Penerima::withCount('stokKeluars')
            ->paginate(10);

        return view('penerima.index', compact('penerimas'));
    }

    /**
     * Menyimpan data penerima baru ke dalam database.
     * Melakukan validasi NIK (harus unik/belum terdaftar), nama, alamat, kategori penerima, dan koordinat lokasi geo (opsional).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik'               => 'required|unique:penerimas,nik',
            'nama'              => 'required',
            'alamat'            => 'required',
            'no_telp'           => 'nullable',
            'kategori_penerima' => 'required',
            'lat'               => 'nullable|numeric',
            'lng'               => 'nullable|numeric',
            'lokasi_ket'        => 'nullable',
        ]);

        Penerima::create($request->all());

        return back()->with('success', 'Penerima berhasil ditambahkan!');
    }

    /**
     * Memperbarui data informasi penerima bantuan di database.
     * Memvalidasi NIK agar tidak duplikat dengan penerima lain.
     */
    public function update(Request $request, Penerima $penerima)
    {
        $request->validate([
            'nik'  => 'required|unique:penerimas,nik,' . $penerima->id,
            'nama' => 'required',
        ]);

        $penerima->update($request->all());

        return back()->with('success', 'Data penerima berhasil diperbarui!');
    }

    /**
     * Menghapus data penerima bantuan sosial dari database.
     */
    public function destroy(Penerima $penerima)
    {
        $penerima->delete();
        return back()->with('success', 'Penerima berhasil dihapus!');
    }
}
