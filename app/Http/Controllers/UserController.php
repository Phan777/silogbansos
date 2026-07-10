<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * ====================================================================================================
 * APA KEGUNAAN USER CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Administrator / Satpam Hak Akses" yang bertugas mengatur siapa saja staf atau pejabat
 * yang boleh masuk dan membuka aplikasi SiLogBansos ini.
 *
 * Apa saja tugas controller ini?
 * 1. `index()`   : Menampilkan daftar seluruh staf/pengguna yang memiliki akun di aplikasi ini.
 * 2. `store()`   : Membuatkan akun baru (menentukan alamat email, kata sandi awal, dan jabatannya/role seperti:
 *                  Admin Gudang, Petugas Lapangan, atau Pimpinan/Kepala Dinas).
 * 3. `update()`  : Mengubah data akun staf (misalnya mengganti password atau menaikkan jabatannya).
 * 4. `destroy()` : Menghapus/menonaktifkan akun staf yang sudah keluar atau tidak bekerja lagi.
 * ====================================================================================================
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun pengguna sistem beserta perannya (role: admin, petugas, atau pimpinan).
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('user.index', compact('users'));
    }

    /**
     * Membuat dan menyimpan akun pengguna baru ke database.
     * Melakukan enkripsi (hashing) password serta memvalidasi keunikan alamat email dan keabsahan role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,petugas,pimpinan',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan!');
    }

    /**
     * Memperbarui data informasi dan peran (role) dari akun pengguna.
     * Jika kolom password diisi, maka password akan diperbarui dengan hash baru; jika kosong maka password lama tetap digunakan.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,petugas,pimpinan',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * Menghapus akun pengguna dari database.
     * Mencegah pengguna yang sedang login untuk menghapus akun miliknya sendiri demi mencegah terkunci dari sistem.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus!');
    }
}
