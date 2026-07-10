{{-- 
====================================================================================================
APA KEGUNAAN FOLDER resources/views DAN FILE LAYOUT INI? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
====================================================================================================
1. Apa itu `resources/views`?
   Bayangkan aplikasi web SiLogBansos ini seperti sebuah restoran atau toko yang kita kunjungi.
   - Database & Controller itu seperti dapur dan koki di belakang yang memasak dan menyiapkan data.
   - Nah, `resources/views` adalah "ruang pameran" atau "tampilan depan" (antarmuka / UI) berupa halaman HTML
     yang dilihat langsung oleh mata pengguna (Admin, Petugas, dan Pimpinan) di layar laptop maupun HP mereka!

2. Apa fungsi dari file `layouts/app.blade.php` ini?
   File ini berfungsi sebagai "RUMAH UTAMA" atau "BINGKAI TEMPLATE" untuk seluruh halaman web kita.
   Di dalam bingkai ini sudah tersedia:
   - Menu samping (Sidebar hijau di sebelah kiri) untuk navigasi ke halaman lain.
   - Batas atas (Topbar) yang berisi tombol lonceng notifikasi dan tombol mode gelap/terang.
   - Serta sebuah ruang kosong di tengah yang bertuliskan `@yield('content')`.
   
   Ketika pengguna mengklik menu "Dashboard" atau "Stok Masuk", sistem TIDAK perlu membuat ulang menu sidebar
   atau topbar dari nol lagi! Sistem cukup "menempelkan" isi halaman tersebut tepat di ruang kosong `@yield('content')`
   ini. Cara kerja ini membuat kode web kita super rapi, cepat, dan tidak berulang-ulang!
====================================================================================================
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    {{-- 
    [SCRIPT PENCEGAH KEDIPAN LAYAR TEMA]
    Script kecil di bawah ini langsung dijalankan oleh browser seketika saat halaman baru mulai dimuat.
    Tujuannya: mengecek apakah user sebelumnya memilih mode gelap (dark) atau terang (light).
    Jika tidak ada script ini, layar akan sempat putih terang dulu selama 1 detik baru berubah jadi gelap (kedipan yang mengganggu mata).
    --}}
    <script>
        (function () {
            var t = localStorage.getItem('silogbansos-theme');
            if (t === 'light' || t === 'dark') {
                document.documentElement.setAttribute('data-theme', t);
            }
        })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiLogBansos — @yield('title', 'Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tabler Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
    * { box-sizing: border-box; }

    /* ===== TEMA (CSS VARIABLES) =====
       Default di sini = mode TERANG (tema asli layout ini).
       Blok html[data-theme="dark"] meng-override jadi gelap
       kalau user toggle lewat tombol di topbar. */
    :root {
        --bg-page: #f4f7f5;
        --bg-topbar: #fff;
        --border-card: #e2ede6;
        --bg-card: #fff;
        --body-text: #333;
        --text-heading: #0f3d24;
        --text-muted: #888;
        --topbar-h6-color: #555;
        --thead-bg: #f1f8f4;
        --thead-color: #2e6b4a;
        --td-color: #333;
        --hover-bg: rgba(0,0,0,0.03);
    }
    html[data-theme="dark"] {
        --bg-page: #0f1923;
        --bg-topbar: #0a1219;
        --border-card: rgba(255,255,255,0.08);
        --bg-card: #162030;
        --body-text: rgba(255,255,255,0.85);
        --text-heading: #ffffff;
        --text-muted: rgba(255,255,255,0.45);
        --topbar-h6-color: rgba(255,255,255,0.55);
        --thead-bg: rgba(255,255,255,0.04);
        --thead-color: rgba(255,255,255,0.45);
        --td-color: rgba(255,255,255,0.85);
        --hover-bg: rgba(255,255,255,0.05);
    }

    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: var(--bg-page);
        color: var(--body-text);
        display: flex;
        min-height: 100vh;
        transition: background .2s ease, color .2s ease;
    }

    /* ===== SIDEBAR — TEMA HIJAU (identitas brand, tidak ikut toggle) ===== */
    .sidebar {
        width: 240px;
        height: 100vh;
        overflow-y: auto;
        background: linear-gradient(180deg, #0f3d24, #1b5e3a);
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 100;
        transition: width 0.25s ease;
    }
    .sidebar::-webkit-scrollbar { width: 5px; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

    .sidebar-brand {
        padding: 20px 20px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow: hidden;
        white-space: nowrap;
    }
    .sidebar-brand-text { min-width: 0; overflow: hidden; }
    .sidebar-brand h5 {
        color: #fff;
        font-weight: 700;
        margin: 0;
        font-size: 16px;
        white-space: nowrap;
    }
    .sidebar-brand small {
        color: rgba(255,255,255,0.5);
        font-size: 11px;
        white-space: nowrap;
        display: block;
    }
    .nav-group {
        padding: 16px 16px 4px;
        font-size: 10px;
        font-weight: 600;
        color: rgba(255,255,255,0.35);
        letter-spacing: 1px;
        text-transform: uppercase;
        flex-shrink: 0;
        white-space: nowrap;
        overflow: hidden;
    }
    .nav-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 16px;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 13.5px;
        transition: all .15s;
        border-left: 3px solid transparent;
        margin: 1px 0;
        white-space: nowrap;
        overflow: hidden;
    }
    .nav-item:hover {
        background: rgba(255,255,255,0.08);
        color: #fff;
    }
    .nav-item.active {
        background: rgba(255,255,255,0.12);
        color: #fff;
        border-left-color: #6fd99a;
    }
    .nav-item i {
        font-size: 17px;
        width: 20px;
        flex-shrink: 0;
        text-align: center;
    }
    .nav-label { overflow: hidden; text-overflow: ellipsis; }
    .nav-badge {
        margin-left: auto;
        background: #e74c3c;
        color: #fff;
        border-radius: 10px;
        padding: 1px 7px;
        font-size: 11px;
        flex-shrink: 0;
    }
    .sidebar-user {
        margin-top: auto;
        padding: 14px 16px;
        border-top: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #2e8b57;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        color: #fff;
        flex-shrink: 0;
    }
    .user-info {
        flex: 1;
        min-width: 0;
        overflow: hidden;
    }
    .user-info strong {
        display: block;
        font-size: 12.5px;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .user-info span {
        font-size: 11px;
        color: rgba(255,255,255,0.45);
        text-transform: capitalize;
    }

    /* ===== SIDEBAR COLLAPSED (mode icon-only) ===== */
    body.sidebar-collapsed .sidebar { width: 70px; }
    body.sidebar-collapsed .sidebar-brand-text,
    body.sidebar-collapsed .nav-group,
    body.sidebar-collapsed .nav-label,
    body.sidebar-collapsed .nav-badge,
    body.sidebar-collapsed .user-info {
        display: none;
    }
    body.sidebar-collapsed .nav-item { justify-content: center; padding: 11px 0; }
    body.sidebar-collapsed .nav-item i { width: auto; }
    body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 18px 0; }
    body.sidebar-collapsed .sidebar-user { justify-content: center; padding: 14px 8px; }
    body.sidebar-collapsed .main-wrapper { margin-left: 70px; }

    /* ===== TOMBOL TOGGLE SIDEBAR & TEMA ===== */
    .sidebar-toggle-btn,
    .theme-toggle-btn {
        background: none;
        border: none;
        cursor: pointer;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--topbar-h6-color);
        font-size: 18px;
        flex-shrink: 0;
    }
    .sidebar-toggle-btn { margin-right: 6px; }
    .sidebar-toggle-btn:hover,
    .theme-toggle-btn:hover { background: var(--hover-bg); }

    /* ===== MAIN CONTENT ===== */
    .main-wrapper {
        margin-left: 240px;
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        transition: margin-left 0.25s ease;
    }
    .topbar {
        background: var(--bg-topbar);
        border-bottom: 1px solid var(--border-card);
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 50;
        transition: background .2s ease, border-color .2s ease;
    }
    .topbar-left { display: flex; align-items: center; }
    .topbar-right { display: flex; align-items: center; gap: 8px; }
    .topbar h6 {
        margin: 0;
        font-size: 14px;
        color: var(--topbar-h6-color);
    }
    .topbar h6 strong {
        color: var(--text-heading);
    }
    .topbar .tanggal {
        font-size: 12px;
        color: var(--text-muted);
        margin-right: 6px;
    }
    .page-content {
        padding: 24px;
        flex: 1;
    }

    /* ===== BELL NOTIFIKASI DI TOPBAR ===== */
    .notif-dropdown { position: relative; }
    .topbar-bell-btn {
        position: relative;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid var(--border-card);
        background: var(--bg-card);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: var(--topbar-h6-color);
        cursor: pointer;
    }
    .topbar-bell-btn:hover { background: var(--hover-bg); }
    .topbar-bell-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #e74c3c;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        min-width: 16px;
        height: 16px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 3px;
        border: 2px solid var(--bg-topbar);
    }
    .notif-dropdown-menu {
        width: 330px;
        padding: 0;
        border-radius: 10px;
        background: var(--bg-card);
        border: 1px solid var(--border-card);
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
        overflow: hidden;
    }
    .notif-dropdown-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-card);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: var(--text-heading);
    }
    .notif-dropdown-header span { font-size: 11px; color: var(--text-muted); }
    .notif-dropdown-list { max-height: 320px; overflow-y: auto; }
    .notif-dropdown-item {
        display: flex;
        gap: 10px;
        padding: 10px 16px;
        text-decoration: none;
        color: inherit;
        border-bottom: 1px solid var(--border-card);
    }
    .notif-dropdown-item:hover { background: var(--hover-bg); }
    .notif-dropdown-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        flex-shrink: 0;
        background: #fdf1e0;
        color: #b9750f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .notif-dropdown-title { margin: 0; font-size: 12.5px; font-weight: 700; color: var(--text-heading); }
    .notif-dropdown-desc { margin: 2px 0 0; font-size: 11.5px; color: var(--text-muted); line-height: 1.4; }
    .notif-dropdown-time { margin: 3px 0 0; font-size: 10px; color: var(--text-muted); }
    .notif-dropdown-empty { padding: 24px 16px; text-align: center; color: var(--text-muted); font-size: 12px; }
    .notif-dropdown-empty i { font-size: 26px; display: block; margin-bottom: 6px; opacity: .4; }
    .notif-dropdown-footer {
        display: block;
        text-align: center;
        padding: 10px;
        font-size: 12px;
        color: #1b5e3a;
        font-weight: 600;
        text-decoration: none;
        border-top: 1px solid var(--border-card);
    }
    .notif-dropdown-footer:hover { background: var(--hover-bg); }

    /* ===== KPI CARDS ===== */
    .kpi-card {
        background: var(--bg-card);
        border-radius: 10px;
        padding: 20px;
        border: 1px solid var(--border-card);
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .kpi-label {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }
    .kpi-value {
        font-size: 26px;
        font-weight: 700;
        margin: 0;
        color: var(--text-heading);
        line-height: 1.1;
    }

    /* ===== PANEL / CARD ===== */
    .card-panel {
        background: var(--bg-card);
        border-radius: 10px;
        border: 1px solid var(--border-card);
        overflow: hidden;
    }
    .card-panel-header {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .card-panel-header h6 {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-heading);
    }
    .card-panel-body {
        padding: 20px;
    }

    /* ===== TABLE ===== */
    .table-custom thead th {
        background: var(--thead-bg);
        font-size: 12px;
        font-weight: 600;
        color: var(--thead-color);
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid var(--border-card);
    }
    .table-custom td {
        font-size: 13.5px;
        vertical-align: middle;
        color: var(--td-color);
        border-color: var(--border-card);
    }
    /* FIX: Bootstrap 5 diam-diam set background di level tiap sel (th/td),
       bukan cuma di tabelnya. Tanpa baris ini, sel tetap putih meski sudah
       ganti tema gelap -- bikin teks terang jadi tak terlihat (putih di atas
       putih). Dipaksa transparan supaya tembus ke warna var(--bg-card)
       milik .card-panel di belakangnya. */
    .table-custom > :not(caption) > * > * {
        background-color: transparent;
    }

    /* ===== BADGE STATUS (warna pill tetap sama di semua tema) ===== */
    .badge-aman   { background:#e3f5ea; color:#1b7a43; padding:3px 10px; border-radius:20px; font-size:11.5px; }
    .badge-min    { background:#fff3e0; color:#e65100; padding:3px 10px; border-radius:20px; font-size:11.5px; }
    .badge-habis  { background:#fdecea; color:#c62828; padding:3px 10px; border-radius:20px; font-size:11.5px; }

    /* ===== BUTTON PRIMARY OVERRIDE — HIJAU ===== */
    .btn-primary {
        background-color: #1b5e3a !important;
        border-color: #1b5e3a !important;
    }
    .btn-primary:hover {
        background-color: #144a2e !important;
        border-color: #144a2e !important;
    }
    .btn-outline-primary {
        color: #1b5e3a !important;
        border-color: #1b5e3a !important;
    }
    .btn-outline-primary:hover {
        background-color: #1b5e3a !important;
        color: #fff !important;
    }

    /* ===== PAGINATION — HIJAU ===== */
    .pagination .page-item.active .page-link {
        background: #1b5e3a !important;
        border-color: #1b5e3a !important;
    }

    /* ===== RESPONSIVE MOBILE LAYOUT (HP & TABLET <= 768px) ===== */
    @media (max-width: 768px) {
        .sidebar {
            left: -250px !important;
            width: 240px !important;
            z-index: 1050 !important;
            box-shadow: none;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .main-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
        }
        body.sidebar-mobile-open .sidebar {
            left: 0 !important;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.45) !important;
        }
        body.sidebar-mobile-open .sidebar-brand-text,
        body.sidebar-mobile-open .nav-group,
        body.sidebar-mobile-open .nav-label,
        body.sidebar-mobile-open .nav-badge,
        body.sidebar-mobile-open .user-info {
            display: block !important;
        }
        body.sidebar-mobile-open .sidebar-brand,
        body.sidebar-mobile-open .sidebar-user,
        body.sidebar-mobile-open .nav-item {
            justify-content: flex-start !important;
            padding-left: 20px !important;
        }
        .sidebar-mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1040;
            backdrop-filter: blur(2px);
        }
        body.sidebar-mobile-open .sidebar-mobile-overlay {
            display: block;
        }
        .topbar {
            padding: 10px 14px;
        }
        .content {
            padding: 14px !important;
        }
        .card-panel {
            overflow-x: hidden;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }
    </style>

    @stack('styles')
</head>
<body>
<div class="sidebar-mobile-overlay" id="sidebarMobileOverlay"></div>

{{-- Pulihkan state collapsed sidebar SEBELUM di-render, khusus untuk mode Desktop (>768px) agar tidak ada kedipan --}}
<script>
    if (window.innerWidth > 768 && localStorage.getItem('silogbansos-sidebar-collapsed') === '1') {
        document.body.classList.add('sidebar-collapsed');
    }
</script>

{{-- ===== SIDEBAR ===== --}}
<nav class="sidebar">
    <div class="sidebar-brand">
        <span>📦</span>
        <div class="sidebar-brand-text">
            <h5>SiLogBansos</h5>
            <small>Dinas Sosial Kota Dumai</small>
        </div>
    </div>

    <div class="nav-group">Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
        <i class="ti ti-layout-dashboard"></i> <span class="nav-label">Dashboard</span>
    </a>

    <div class="nav-group">Logistik</div>
    <a href="{{ route('stok-masuk.index') }}" class="nav-item {{ request()->routeIs('stok-masuk*') ? 'active' : '' }}" title="Stok Masuk">
        <i class="ti ti-arrow-bar-to-down"></i> <span class="nav-label">Stok Masuk</span>
    </a>
    <a href="{{ route('distribusi.index') }}" class="nav-item {{ request()->routeIs('distribusi*') ? 'active' : '' }}" title="Distribusi (FIFO)">
        <i class="ti ti-arrow-bar-up"></i> <span class="nav-label">Distribusi (FIFO)</span>
    </a>
    <a href="{{ route('monitoring') }}" class="nav-item {{ request()->routeIs('monitoring*') ? 'active' : '' }}" title="Monitoring Stok">
        <i class="ti ti-activity"></i> <span class="nav-label">Monitoring Stok</span>
    </a>
    <a href="{{ route('peta.index') }}" class="nav-item {{ request()->routeIs('peta*') ? 'active' : '' }}" title="Peta Distribusi">
        <i class="ti ti-map-pin"></i> <span class="nav-label">Peta Distribusi</span>
    </a>

    <div class="nav-group">Data Master</div>
    <a href="{{ route('barang.index') }}" class="nav-item {{ request()->routeIs('barang*') ? 'active' : '' }}" title="Data Barang">
        <i class="ti ti-box"></i> <span class="nav-label">Data Barang</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori*') ? 'active' : '' }}" title="Kategori">
        <i class="ti ti-tag"></i> <span class="nav-label">Kategori</span>
    </a>
    <a href="{{ route('penerima.index') }}" class="nav-item {{ request()->routeIs('penerima*') ? 'active' : '' }}" title="Penerima">
        <i class="ti ti-users"></i> <span class="nav-label">Penerima</span>
    </a>

    @if(auth()->user()->role === 'admin')
    <div class="nav-group">Administrasi</div>
    <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users*') ? 'active' : '' }}" title="Pengguna">
        <i class="ti ti-user-cog"></i> <span class="nav-label">Pengguna</span>
    </a>
    @endif

    <div class="nav-group">Sistem</div>
    @php
        $notifCount   = \App\Models\Notifikasi::where('status', 'unread')->count();
        $latestNotifs = \App\Models\Notifikasi::where('status', 'unread')->latest()->take(5)->get();
    @endphp
    <a href="{{ route('notifikasi.index') }}" class="nav-item" title="Notifikasi">
        <i class="ti ti-bell"></i> <span class="nav-label">Notifikasi</span>
        @if($notifCount > 0)
            <span class="nav-badge">{{ $notifCount }}</span>
        @endif
    </a>
    <a href="{{ route('laporan.index') }}" class="nav-item" title="Laporan">
        <i class="ti ti-file-text"></i> <span class="nav-label">Laporan</span>
    </a>

    {{-- User info + logout --}}
    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->role }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;color:rgba(255,255,255,0.4);" title="Logout">
                <i class="ti ti-logout" style="font-size:17px"></i>
            </button>
        </form>
    </div>
</nav>

{{-- ===== MAIN ===== --}}
<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button type="button" id="sidebarToggleBtn" class="sidebar-toggle-btn" title="Buka/tutup sidebar">
                <i class="ti ti-menu-2"></i>
            </button>
            <h6><strong>@yield('title', 'Dashboard')</strong></h6>
        </div>

        <div class="topbar-right">
            <span class="tanggal">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>

            {{-- ===== TOGGLE MODE TERANG/GELAP ===== --}}
            <button type="button" id="themeToggleBtn" class="theme-toggle-btn" title="Ganti mode terang/gelap">
                <i class="ti ti-moon" id="themeToggleIcon"></i>
            </button>

            {{-- ===== BELL NOTIFIKASI ===== --}}
            <div class="dropdown notif-dropdown">
                <button class="topbar-bell-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                    <i class="ti ti-bell"></i>
                    @if($notifCount > 0)
                        <span class="topbar-bell-badge">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end notif-dropdown-menu">
                    <div class="notif-dropdown-header">
                        <strong>Notifikasi</strong>
                        <span>{{ $notifCount }} belum dibaca</span>
                    </div>
                    <div class="notif-dropdown-list">
                        @forelse($latestNotifs as $n)
                            <a href="{{ route('notifikasi.index') }}" class="notif-dropdown-item">
                                <div class="notif-dropdown-icon">
                                    <i class="ti {{ $n->tipe == 'kadaluarsa' ? 'ti-hourglass-low' : 'ti-alert-triangle' }}"></i>
                                </div>
                                <div>
                                    <p class="notif-dropdown-title">{{ $n->judul }}</p>
                                    <p class="notif-dropdown-desc">{{ \Illuminate\Support\Str::limit($n->pesan, 70) }}</p>
                                    <p class="notif-dropdown-time">{{ $n->created_at?->diffForHumans() }}</p>
                                </div>
                            </a>
                        @empty
                            <div class="notif-dropdown-empty">
                                <i class="ti ti-bell-off"></i>
                                <p>Tidak ada notifikasi baru</p>
                            </div>
                        @endforelse
                    </div>
                    <a href="{{ route('notifikasi.index') }}" class="notif-dropdown-footer">
                        Lihat semua notifikasi
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-circle-check"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    {{-- Footer di bawah setiap halaman --}}
    @include('layouts.partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        // --- Sidebar collapse / mobile drawer toggle ---
        const KEY_SIDEBAR = 'silogbansos-sidebar-collapsed';
        const sidebarBtn  = document.getElementById('sidebarToggleBtn');
        const overlay     = document.getElementById('sidebarMobileOverlay');

        if (sidebarBtn) {
            sidebarBtn.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    document.body.classList.toggle('sidebar-mobile-open');
                } else {
                    document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(KEY_SIDEBAR, document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
                }
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function () {
                document.body.classList.remove('sidebar-mobile-open');
            });
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                document.body.classList.remove('sidebar-mobile-open');
            }
        });

        // --- Theme (terang/gelap) toggle ---
        const KEY_THEME = 'silogbansos-theme';
        const NATIVE_DEFAULT = 'light'; // tema asli layout ini
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeToggleIcon');

        function efektifTema() {
            return document.documentElement.getAttribute('data-theme') || NATIVE_DEFAULT;
        }

        function updateIkon() {
            const aktif = efektifTema();
            themeIcon.className = aktif === 'dark' ? 'ti ti-sun' : 'ti ti-moon';
            themeBtn.title = aktif === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
        }

        if (themeBtn) {
            updateIkon();
            themeBtn.addEventListener('click', function () {
                const tujuan = efektifTema() === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', tujuan);
                localStorage.setItem(KEY_THEME, tujuan);
                updateIkon();
            });
        }
    })();
</script>
@stack('scripts')
</body>
</html>