<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model untuk merepresentasikan entitas Pengguna (User) sistem SILOGBANSOS.
 * Menyatukan informasi autentikasi akun beserta peran hak akses (`role`: admin, petugas, atau pimpinan).
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Daftar atribut/kolom yang dapat diisi secara massal (mass assignable).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Daftar atribut/kolom yang disembunyikan saat serialisasi (misal ke JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Menentukan tipe data pengecoran (casting) untuk kolom-kolom tertentu.
     * Mengubah `email_verified_at` menjadi objek Datetime Carbon dan otomatis meng-hash `password`.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
