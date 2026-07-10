{{-- 
====================================================================================================
APA KEGUNAAN HALAMAN MANAJEMEN PENGGUNA INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
Halaman ini adalah "Pusat Pengaturan Staf / Satpam Hak Akses" yang hanya bisa dibuka oleh Admin.
Admin bisa mendaftarkan akun untuk staf baru, menentukan apakah dia sebagai Admin Gudang, Petugas Lapangan,
atau Kepala Dinas/Pimpinan, serta mengubah password atau menonaktifkan akun staf yang sudah pindah tugas.
====================================================================================================
--}}
@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card-panel">
            <div class="card-panel-header"><h6>➕ Tambah Pengguna</h6></div>
            <div class="card-panel-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:13px">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:13px">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:13px">Password</label>
                        <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">Role</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="petugas"  {{ old('role') == 'petugas'  ? 'selected' : '' }}>
                                Petugas Logistik
                            </option>
                            <option value="pimpinan" {{ old('role') == 'pimpinan' ? 'selected' : '' }}>
                                Pimpinan
                            </option>
                            <option value="admin"    {{ old('role') == 'admin'    ? 'selected' : '' }}>
                                Administrator
                            </option>
                        </select>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">
                        <i class="ti ti-user-plus"></i> Tambah Pengguna
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-panel">
            <div class="card-panel-header"><h6>👥 Daftar Pengguna Sistem</h6></div>
            <div class="card-panel-body p-0">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td class="ps-3">
                                <div style="display:flex;align-items:center;gap:8px">
                                    <div style="width:30px;height:30px;border-radius:50%;background:#4e9af1;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex-shrink:0">
                                        {{ strtoupper(substr($u->name,0,1)) }}
                                    </div>
                                    <strong>{{ $u->name }}</strong>
                                    @if($u->id === auth()->id())
                                        <span style="background:#e8f5e9;color:#2e7d32;padding:1px 7px;border-radius:20px;font-size:10px">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @php
                                    $warna = match($u->role) {
                                        'admin'    => 'background:#fdecea;color:#c62828',
                                        'petugas'  => 'background:#e3f2fd;color:#1565c0',
                                        'pimpinan' => 'background:#f3e5f5;color:#6a1b9a',
                                        default    => 'background:#f5f5f5;color:#555'
                                    };
                                @endphp
                                <span style="{{ $warna }};padding:2px 10px;border-radius:20px;font-size:12px;font-weight:500">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td style="font-size:12px">{{ $u->created_at->format('d M Y') }}</td>
                            <td>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-muted" style="font-size:11px">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
