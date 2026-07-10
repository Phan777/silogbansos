<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * ====================================================================================================
 * APA KEGUNAAN PROFILE CONTROLLER INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * Controller ini adalah "Pengatur Akun Pribadi" bagi pengguna yang sedang login (baik Admin maupun Petugas).
 *
 * Apa saja tugas controller ini?
 * 1. `edit()`   : Membuka halaman pengaturan akun (untuk melihat nama dan alamat email saat ini).
 * 2. `update()` : Menyimpan perubahan nama pengguna atau email ke database.
 * 3. `destroy()`: Menghapus akun pengguna dari sistem (beserta proses logout otomatis jika akun dihapus).
 * ====================================================================================================
 */
class ProfileController extends Controller
{
    /**
     * Menampilkan halaman form untuk mengubah informasi profil akun pengguna yang sedang login.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui data informasi profil (nama dan email) pengguna di database.
     * Jika email diubah, status verifikasi email akan direset (dikembalikan ke null).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun pengguna saat ini dari sistem secara permanen.
     * Meminta verifikasi password saat ini untuk keamanan sebelum menghapus akun dan mengakhiri sesi login (logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
