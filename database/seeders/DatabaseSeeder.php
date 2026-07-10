<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;  // ← tambah ini
use App\Models\User;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Barang;
use App\Models\Penerima;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== BERSIHKAN DATA LAMA DULU =====
        // Matikan cek foreign key sementara supaya bisa truncate bebas
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Penerima::truncate();   // hapus dulu yang punya FK
        Barang::truncate();
        Supplier::truncate();
        Kategori::truncate();
        User::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // nyalakan lagi
        // ====================================

        // Buat 3 akun user dengan role berbeda
        User::create(['name'=>'Administrator','email'=>'admin@dinsos.go.id',
            'password'=>Hash::make('password123'),'role'=>'admin']);
        User::create(['name'=>'Budi Santoso','email'=>'petugas@dinsos.go.id',
            'password'=>Hash::make('password123'),'role'=>'petugas']);
        User::create(['name'=>'Kepala Dinas','email'=>'pimpinan@dinsos.go.id',
            'password'=>Hash::make('password123'),'role'=>'pimpinan']);

        // Kategori barang
        Kategori::insert([
            ['nama_kategori'=>'Bahan Pangan','deskripsi'=>'Beras, minyak, dll','created_at'=>now(),'updated_at'=>now()],
            ['nama_kategori'=>'Sandang','deskripsi'=>'Pakaian layak pakai','created_at'=>now(),'updated_at'=>now()],
            ['nama_kategori'=>'Peralatan Rumah','deskripsi'=>'Selimut, tikar, dll','created_at'=>now(),'updated_at'=>now()],
        ]);

        // Supplier
        Supplier::insert([
            ['nama_supplier'=>'Bulog Dumai','alamat'=>'Jl. Sudirman No.1','no_telp'=>'0765-123456','email'=>'bulog@dumai.go.id','created_at'=>now(),'updated_at'=>now()],
            ['nama_supplier'=>'Distributor Sejahtera','alamat'=>'Jl. Pattimura No.5','no_telp'=>'0813-1111-2222','email'=>'dist@sejahtera.com','created_at'=>now(),'updated_at'=>now()],
        ]);

        // Barang
        Barang::insert([
            ['kategori_id'=>1,'kode_barang'=>'BRG-001','nama_barang'=>'Beras Premium','satuan'=>'kg','stok_minimum'=>100,'created_at'=>now(),'updated_at'=>now()],
            ['kategori_id'=>1,'kode_barang'=>'BRG-002','nama_barang'=>'Minyak Goreng','satuan'=>'liter','stok_minimum'=>50,'created_at'=>now(),'updated_at'=>now()],
            ['kategori_id'=>1,'kode_barang'=>'BRG-003','nama_barang'=>'Gula Pasir','satuan'=>'kg','stok_minimum'=>50,'created_at'=>now(),'updated_at'=>now()],
            ['kategori_id'=>3,'kode_barang'=>'BRG-004','nama_barang'=>'Selimut','satuan'=>'pcs','stok_minimum'=>30,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // Penerima bantuan
        Penerima::insert([
            ['nik'=>'1471011501800001','nama'=>'Ahmad Fauzi','alamat'=>'Kel. Bukit Batrem, Dumai Timur','no_telp'=>'0813-6677-1020','kategori_penerima'=>'Lansia','lat'=>-1.6512,'lng'=>101.4685,'lokasi_ket'=>'Rumah panggung dekat masjid Al-Ikhlas RT 02','created_at'=>now(),'updated_at'=>now()],
            ['nik'=>'1471024505900002','nama'=>'Wati Ningsih','alamat'=>'Kel. Teluk Binjai, Dumai Timur','no_telp'=>'0852-7100-2030','kategori_penerima'=>'Keluarga Prasejahtera','lat'=>-1.6638,'lng'=>101.4602,'lokasi_ket'=>'Gang Melati No.7, pagar hijau','created_at'=>now(),'updated_at'=>now()],
            ['nik'=>'1471020303750003','nama'=>'Posko Banjir RW 04','alamat'=>'Kel. Pangkalan Sesai, Dumai Barat','no_telp'=>'0765-220011','kategori_penerima'=>'Korban Bencana','lat'=>-1.6789,'lng'=>101.4321,'lokasi_ket'=>'Balai pertemuan warga sebelah lapangan','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
