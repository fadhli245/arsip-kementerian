<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ARUNA — Arsip Unggulan Nasional')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(request()->routeIs('pegawai.dashboard'))
        <script>
            (() => {
                try {
                    if (localStorage.getItem('arsip-theme') === 'dark') document.documentElement.classList.add('dark');
                } catch (_) {}
            })();
        </script>
    @endif
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #F4F7FE;
            --sidebar-bg: #FFFFFF;
            --sidebar-border: #E5E7EB;
            --primary-color: #3274CE;
            --primary-hover: #245EA9;
            --text-main: #263445;
            --text-muted: #84909E;
            --card-bg: #FFFFFF;
            --border-color: #E5E7EB;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar Styling */
        .sidebar { flex: 0 0 250px; width: 250px; min-width: 250px; height: 100vh; background: var(--sidebar-bg); display: flex; flex-direction: column; border-right: 1px solid var(--sidebar-border); transition: width .24s ease, flex-basis .24s ease, transform .3s ease; z-index: 100; }
        .sidebar-brand { min-height: 82px; padding: 16px 17px; display: flex; align-items: center; gap: 11px; border-bottom: 1px solid var(--sidebar-border); }
        .brand-icon { width: 42px; height: 42px; flex: 0 0 42px; background: #F7F9FC; border: 1px solid #E8EDF3; border-radius: 11px; display: flex; align-items: center; justify-content: center; }
        .brand-icon img { display: block; width: 32px; height: 32px; object-fit: contain; }
        .brand-text { min-width: 0; flex: 1; }
        .brand-text h1 { color: #102B49; font-size: 17px; font-weight: 800; letter-spacing: 1.4px; }
        .brand-text span { display: block; margin-top: 3px; color: #84909E; font-size: 9px; font-weight: 600; letter-spacing: .2px; white-space: nowrap; }
        .sidebar-collapse { display: grid; flex: 0 0 30px; width: 30px; height: 30px; place-items: center; color: #84909E; background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 8px; cursor: pointer; transition: .2s ease; }
        .sidebar-collapse:hover { color: #3274CE; background: #F4F6F8; }
        .sidebar-collapse svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        .sidebar-menu { padding: 15px 12px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .menu-label { padding: 0 10px; font-size: 9px; font-weight: 700; color: #98A2AE; text-transform: uppercase; letter-spacing: 1.05px; margin: 13px 0 5px; }
        .nav-link, .nav-group-toggle { position: relative; width: 100%; min-height: 40px; display: flex; align-items: center; gap: 11px; padding: 9px 11px; color: #263445; background: transparent; border: 0; border-radius: 7px; text-decoration: none; text-align: left; font: 500 12.5px 'Plus Jakarta Sans', sans-serif; cursor: pointer; transition: color .2s ease, background-color .2s ease; }
        .nav-link:hover, .nav-group-toggle:hover { color: #102B49; background: #F4F6F8; }
        .nav-link.active, .nav-group-toggle.active { color: #245EA9; background: #EAF1FC; font-weight: 600; }
        .nav-link.active::before, .nav-group-toggle.active::before { position: absolute; content: ''; left: 0; top: 9px; bottom: 9px; width: 2px; border-radius: 0 2px 2px 0; background: #3274CE; }
        .nav-link .icon, .nav-group-toggle .icon, .btn-logout .icon { display: inline-flex; flex: 0 0 19px; width: 19px; height: 19px; align-items: center; justify-content: center; color: #84909E; transition: color .2s ease; }
        .nav-link .icon svg, .nav-group-toggle .icon svg, .btn-logout .icon svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .nav-link:hover .icon, .nav-group-toggle:hover .icon { color: #526273; }
        .nav-link.active .icon, .nav-group-toggle.active .icon { color: #3274CE; }
        .nav-label { min-width: 0; flex: 1; }
        .nav-chevron { width: 14px; height: 14px; color: #98A2AE; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; transition: transform .22s ease; }
        .nav-group-toggle[aria-expanded="true"] .nav-chevron { transform: rotate(180deg); }
        .nav-submenu { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .24s ease, opacity .2s ease; }
        .nav-submenu.is-open { grid-template-rows: 1fr; opacity: 1; }
        .nav-submenu-inner { min-height: 0; overflow: hidden; padding: 2px 0 3px 30px; }
        .nav-submenu .nav-link { min-height: 35px; padding: 8px 10px; color: #647184; font-size: 11.5px; }
        .nav-submenu .nav-link.active { color: #245EA9; background: #EAF1FC; }
        .nav-submenu .nav-link::before { display: none; }
        .nav-submenu .nav-link .icon { flex-basis: 14px; width: 14px; height: 14px; }
        .nav-submenu .nav-link .icon svg { width: 14px; height: 14px; }

        .sidebar-footer { padding: 12px; border-top: 1px solid var(--sidebar-border); background: #FFFFFF; }
        .btn-logout { width: 100%; min-height: 40px; background: transparent; color: #526273; border: 0; padding: 9px 11px; border-radius: 7px; font: 500 12.5px 'Plus Jakarta Sans', sans-serif; cursor: pointer; display: flex; align-items: center; justify-content: flex-start; gap: 11px; transition: background-color .2s ease, color .2s ease; text-decoration: none; }
        .btn-logout:hover { background: #F4F6F8; color: #102B49; }
        .btn-logout:hover .icon { color: #526273; }

        /* Main Content Wrapper */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; height: 100vh; overflow: hidden; width: 100%; }
        
        /* Top Navbar */
        .top-navbar { height: 70px; background: #FFFFFF; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; padding: 0 28px; box-shadow: 0 2px 4px rgba(16,43,73,.025); z-index: 10; gap: 15px; }
        .navbar-left { display: flex; align-items: center; gap: 15px; }
        .navbar-title { font-size: 12px; font-weight: 600; color: var(--text-muted); display: flex; align-items: center; gap: 8px; }
        
        /* Hamburger Menu Button */
        .hamburger-btn { display: flex; background: #FFFFFF; color: #647184; border: 1px solid var(--border-color); width: 36px; height: 36px; border-radius: 8px; align-items: center; justify-content: center; cursor: pointer; transition: .2s ease; }
        .hamburger-btn:hover { color: #3274CE; background: #F4F6F8; }
        .hamburger-btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .breadcrumb { display: flex; align-items: center; gap: 8px; color: #84909E; font-size: 11px; }
        .breadcrumb strong { color: #263445; font-weight: 600; }

        /* Tombol Logout Cepat di Navbar Mobile */
        .mobile-logout-btn { display: none; background: #FEF2F2; color: #DC2626; border: 1px solid #FEE2E2; width: 38px; height: 38px; border-radius: 8px; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; transition: 0.2s; }
        .mobile-logout-btn:hover { background: #DC2626; color: #FFFFFF; }

        .user-profile { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 36px; height: 36px; background: #EAF1FC; color: #245EA9; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; border: 1px solid #D4E2F7; }
        .user-meta h4 { font-size: 13.5px; font-weight: 700; color: var(--text-main); white-space: nowrap; }
        .user-meta p { font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; white-space: nowrap; }

        /* Content Area */
        .content-area { flex: 1; overflow-y: auto; padding: 30px; }

        /* Backdrop untuk HP saat sidebar terbuka */
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(16, 31, 52, .36); z-index: 90; backdrop-filter: blur(2px); }

        body.sidebar-collapsed .sidebar { flex-basis: 72px; width: 72px; min-width: 72px; }
        body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 14px 8px; flex-wrap: wrap; }
        body.sidebar-collapsed .brand-text { display: none; }
        body.sidebar-collapsed .sidebar-collapse { display: none; }
        body.sidebar-collapsed .sidebar-menu { padding-right: 9px; padding-left: 9px; }
        body.sidebar-collapsed .menu-label, body.sidebar-collapsed .nav-label, body.sidebar-collapsed .nav-chevron { display: none; }
        body.sidebar-collapsed .nav-link, body.sidebar-collapsed .nav-group-toggle, body.sidebar-collapsed .btn-logout { justify-content: center; padding-right: 8px; padding-left: 8px; }
        body.sidebar-collapsed .nav-link .icon, body.sidebar-collapsed .nav-group-toggle .icon, body.sidebar-collapsed .btn-logout .icon { flex-basis: 20px; width: 20px; }
        body.sidebar-collapsed .nav-submenu { display: none; }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 992px) {
            .sidebar { position: fixed; top: 0; left: 0; height: 100vh; transform: translateX(-100%); transition: transform .3s ease; box-shadow: 16px 0 40px rgba(16,43,73,.08); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            body.sidebar-collapsed .sidebar { flex-basis: 250px; width: 250px; min-width: 250px; }
            body.sidebar-collapsed .sidebar-brand { justify-content: flex-start; padding: 16px 17px; flex-wrap: nowrap; }
            body.sidebar-collapsed .brand-text, body.sidebar-collapsed .menu-label, body.sidebar-collapsed .nav-label, body.sidebar-collapsed .nav-chevron { display: block; }
            body.sidebar-collapsed .sidebar-collapse { display: grid; }
            body.sidebar-collapsed .nav-link, body.sidebar-collapsed .nav-group-toggle, body.sidebar-collapsed .btn-logout { justify-content: flex-start; padding: 9px 11px; }
            body.sidebar-collapsed .nav-submenu { display: grid; }
            .mobile-logout-btn { display: flex; }
            .top-navbar { padding: 0 15px; height: 60px; }
            .content-area { padding: 12px !important; }
            .breadcrumb span { display: none; }
            .user-meta { display: none; }
            .hamburger-btn, .sidebar-collapse { width: 38px !important; min-width: 38px; height: 38px !important; padding: 0 !important; }
            .sidebar-collapse { display: grid !important; }
            .nav-group-toggle { width: 100% !important; }
            
            .content-area div[style*="grid"], .content-area .grid, form .grid, .form-grid, .row {
                display: flex !important;
                flex-direction: column !important;
                gap: 12px !important;
                width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .content-area > div, .card, .stat-card {
                width: 100% !important;
                padding: 14px !important;
                margin-bottom: 10px !important;
                border-radius: 10px !important;
            }

            .stat-number, .number, h2, h3 { font-size: 22px !important; }

            input, select, textarea, .form-control {
                font-size: 13px !important;
                padding: 9px 12px !important;
                width: 100% !important;
            }

            .btn, button, a.btn, .btn-kembali {
                width: 100% !important;
                font-size: 13px !important;
                padding: 10px 14px !important;
                justify-content: center !important;
                text-align: center !important;
                display: flex !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('pegawai.dashboard') ? 'pegawai-dashboard-page' : '' }}">

    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <aside class="sidebar" id="appSidebar" aria-label="Navigasi utama ARUNA">
        <div class="sidebar-brand">
            <div class="brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo jangkar ARUNA"></div>
            <div class="brand-text"><h1>ARUNA</h1><span>Arsip Unggulan Nasional</span></div>
            <button class="sidebar-collapse" type="button" data-sidebar-collapse title="Kecilkan sidebar" aria-label="Kecilkan sidebar">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16m6-10-2 2 2 2"/></svg>
            </button>
        </div>

        <nav class="sidebar-menu">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'super_admin', 'admin_divisi', 'verifikator'], true))
                <div class="menu-label">Menu Utama</div>
                @if(in_array(auth()->user()->role, ['admin', 'super_admin', 'admin_divisi'], true))
                    <a href="{{ route('admin.dashboard') }}" title="Dasbor Admin" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span><span class="nav-label">Dasbor Admin</span></a>

                    <div class="menu-label">Manajemen Arsip</div>
                    @php($arsipMenuAktif = request()->routeIs('admin.arsip.*'))
                    <button type="button" class="nav-group-toggle {{ $arsipMenuAktif ? 'active' : '' }}" data-submenu-toggle="arsip" data-open-default="{{ $arsipMenuAktif ? 'true' : 'false' }}" aria-expanded="{{ $arsipMenuAktif ? 'true' : 'false' }}" aria-controls="submenu-arsip" title="Data Arsip">
                        <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7h7l2 2h9v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/><path d="M3 7V5a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v2"/></svg></span><span class="nav-label">Data Arsip</span><svg class="nav-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="nav-submenu {{ $arsipMenuAktif ? 'is-open' : '' }}" id="submenu-arsip" data-submenu="arsip"><div class="nav-submenu-inner">
                        <a href="{{ route('admin.arsip.index') }}" title="Daftar Arsip" class="nav-link {{ request()->routeIs('admin.arsip.index') || request()->routeIs('admin.arsip.show') || request()->routeIs('admin.arsip.edit') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span><span class="nav-label">Daftar Arsip</span></a>
                        <a href="{{ route('admin.arsip.create') }}" title="Tambah Arsip" class="nav-link {{ request()->routeIs('admin.arsip.create') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14m-7-7h14"/></svg></span><span class="nav-label">Tambah Arsip</span></a>
                        <a href="{{ route('admin.arsip.import') }}" title="Impor Arsip" class="nav-link {{ request()->routeIs('admin.arsip.import*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 16V4m-4 4 4-4 4 4M4 16v4h16v-4"/></svg></span><span class="nav-label">Impor Arsip</span></a>
                    </div></div>
                    @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
                        <a href="{{ route('admin.kategori.index') }}" title="Kategori dan Klasifikasi" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h6v6H4zM14 5h6v6h-6zM9 14h6v6H9zM7 11v2h5m5-2v2h-2"/></svg></span><span class="nav-label">Kategori Arsip</span></a>
                    @endif
                    <a href="{{ route('admin.aktivitas') }}" title="Riwayat Aktivitas" class="nav-link {{ request()->routeIs('admin.aktivitas') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5m4-1v5l3 2"/></svg></span><span class="nav-label">Riwayat Aktivitas</span></a>
                @endif
                <a href="{{ route('admin.permohonan.index') }}" title="Persetujuan Arsip" class="nav-link {{ request()->routeIs('admin.permohonan.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/><path d="M9 3h6v4H9zM8 14l2.5 2.5L16 11"/></svg></span><span class="nav-label">Persetujuan Arsip</span></a>
                @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
                    <div class="menu-label">Manajemen Pengguna</div>
                    <a href="{{ route('admin.users.index') }}" title="Manajemen Pengguna" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-3a4 4 0 0 1 0 7m6 6v-2a4 4 0 0 0-3-3.87"/></svg></span><span class="nav-label">Data Pengguna</span></a>
                @endif
            @else
                <div class="menu-label">Portal Pegawai</div>
                <a href="{{ route('pegawai.dashboard') }}" title="Dasbor Pegawai" class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span><span class="nav-label">Dasbor Pegawai</span></a>
                <a href="{{ route('pegawai.arsip.index') }}" title="Cari dan Unduh Arsip" class="nav-link {{ request()->routeIs('pegawai.arsip.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4m-5-8v6m-3-3h6"/></svg></span><span class="nav-label">Cari &amp; Unduh Arsip</span></a>
            @endif
        </nav>

        <div class="sidebar-footer"><form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-logout" title="Keluar Sistem"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></span><span class="nav-label">Keluar Sistem</span></button>
        </form></div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="navbar-left">
                <button class="hamburger-btn" id="sidebarToggle" type="button" title="Ciutkan sidebar" aria-label="Ciutkan atau buka navigasi" aria-controls="appSidebar" aria-expanded="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                <div class="breadcrumb" aria-label="Breadcrumb"><span>ARUNA</span><span aria-hidden="true">/</span><strong>@yield('title', 'Beranda')</strong></div>
            </div>
            @if(request()->routeIs('pegawai.dashboard') && auth()->user() && in_array(auth()->user()->role, ['user', 'pegawai'], true))
                <div class="pegawai-topbar-actions">
                    <button class="topbar-icon-button theme-switch" type="button" aria-label="Aktifkan mode gelap" title="Ganti tema" onclick="window.togglePegawaiTheme()">
                        <svg class="theme-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.1A8.6 8.6 0 0 1 8.9 3.8 8.7 8.7 0 1 0 20.2 15.1Z"/></svg>
                        <svg class="theme-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    </button>
                    <div class="topbar-dropdown" x-data="notificationMenu()" data-unread="{{ (int) $notifikasiBelumDibaca }}">
                        <button class="topbar-icon-button notification-trigger" type="button" aria-label="Notifikasi" x-on:click="open = !open" x-bind:aria-expanded="open">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                            <span class="notification-count" x-show="unread > 0" x-cloak x-text="unread > 9 ? '9+' : unread"></span>
                        </button>
                        <div class="topbar-menu notification-menu" x-show="open" x-transition x-cloak x-on:click.outside="open = false" x-on:keydown.escape.window="open = false">
                            <div class="dropdown-heading"><strong>Notifikasi</strong><span x-text="unread + ' belum dibaca'"></span></div>
                            @forelse($daftarNotifikasi as $notification)
                                <a class="notification-item {{ $notification->read_at ? 'is-read' : '' }}" href="{{ $notification->url ?: route('pegawai.dashboard') }}">
                                    <span class="notification-type notification-type--{{ $notification->type }}">{{ $notification->type === 'success' ? '✓' : ($notification->type === 'danger' ? '!' : '•') }}</span>
                                    <span class="notification-copy"><strong>{{ $notification->title }}</strong><small>{{ $notification->message }}</small><time>{{ $notification->created_at->locale('id')->diffForHumans() }}</time></span>
                                    @if(!$notification->read_at)<i class="unread-dot" aria-label="Belum dibaca"></i>@endif
                                </a>
                            @empty
                                <div class="notification-empty">Belum ada notifikasi.</div>
                            @endforelse
                            <div class="notification-footer">
                                <button type="button" x-on:click="markAllRead()" x-bind:disabled="unread === 0">Tandai semua dibaca</button>
                                <a href="{{ route('pegawai.notifications.index') }}">Lihat semua</a>
                            </div>
                        </div>
                    </div>
                    <div class="topbar-dropdown profile-dropdown" x-data="{ open: false }">
                        <button class="profile-trigger" type="button" x-on:click="open = !open" x-bind:aria-expanded="open">
                            <span class="user-avatar">{{ strtoupper(mb_substr(Auth::user()->nama ?? Auth::user()->name ?? 'P', 0, 1)) }}</span>
                            <span class="user-meta"><strong>{{ Auth::user()->nama ?? Auth::user()->name ?? 'Pegawai' }}</strong><small>{{ Auth::user()->division ?: 'Pegawai Kementerian' }}</small></span>
                            <span class="profile-chevron" aria-hidden="true">⌄</span>
                        </button>
                        <div class="topbar-menu profile-menu" x-show="open" x-transition x-cloak x-on:click.outside="open = false" x-on:keydown.escape.window="open = false">
                            <a href="{{ route('pegawai.profile') }}">Profil Saya</a>
                            <a href="{{ route('pegawai.profile') }}#ubah-kata-sandi">Ubah Kata Sandi</a>
                            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="profile-logout">Keluar</button></form>
                        </div>
                    </div>
                </div>
            @else
            <div class="user-profile">
                <!-- Tombol Logout Cepat khusus Tampilan Mobile (Menggunakan Form POST yang aman) -->
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="mobile-logout-btn" title="Keluar Sistem">
                        🚪
                    </button>
                </form>

                <div class="user-avatar">
                    {{ substr(Auth::user()->nama ?? Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="user-meta">
                    <h4>{{ Auth::user()->nama ?? Auth::user()->name ?? 'Administrator' }}</h4>
                    <p>Divisi Pengelolaan Sistem Data</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="content-area">
            @if (session('success'))
                <div role="status" style="margin-bottom: 18px; padding: 12px 16px; color: #166534; background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 8px;">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" style="margin-bottom: 18px; padding: 12px 16px; color: #991B1B; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px;">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" style="margin-bottom: 18px; padding: 12px 16px; color: #991B1B; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <!-- Skrip Interaktif untuk Sidebar Mobile -->
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const appSidebar = document.getElementById('appSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const sidebarCollapse = document.querySelector('[data-sidebar-collapse]');
        const mobileSidebarQuery = window.matchMedia('(max-width: 992px)');

        function setSidebarCollapsed(collapsed) {
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            try { localStorage.setItem('aruna-sidebar-collapsed', String(collapsed)); } catch (_) {}
            sidebarToggle?.setAttribute('aria-expanded', String(!collapsed));
            sidebarToggle?.setAttribute('title', collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
            sidebarCollapse?.setAttribute('aria-label', collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
            sidebarCollapse?.setAttribute('title', collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
        }

        try {
            if (!mobileSidebarQuery.matches && localStorage.getItem('aruna-sidebar-collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarToggle?.setAttribute('title', 'Lebarkan sidebar');
            }
        } catch (_) {}

        function toggleSidebar() {
            if (mobileSidebarQuery.matches) {
                appSidebar.classList.toggle('show');
                sidebarBackdrop.classList.toggle('show');
                sidebarToggle?.setAttribute('aria-expanded', String(appSidebar.classList.contains('show')));
                sidebarToggle?.setAttribute('title', appSidebar.classList.contains('show') ? 'Tutup navigasi' : 'Buka navigasi');
                return;
            }
            setSidebarCollapsed(!document.body.classList.contains('sidebar-collapsed'));
        }

        sidebarToggle?.addEventListener('click', toggleSidebar);
        sidebarCollapse?.addEventListener('click', toggleSidebar);
        mobileSidebarQuery.addEventListener('change', (event) => {
            appSidebar.classList.remove('show');
            sidebarBackdrop.classList.remove('show');
            if (event.matches) document.body.classList.remove('sidebar-collapsed');
            else {
                try { document.body.classList.toggle('sidebar-collapsed', localStorage.getItem('aruna-sidebar-collapsed') === 'true'); } catch (_) {}
                sidebarToggle?.setAttribute('aria-expanded', String(!document.body.classList.contains('sidebar-collapsed')));
            }
        });
        sidebarBackdrop?.addEventListener('click', toggleSidebar);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && appSidebar?.classList.contains('show')) toggleSidebar();
        });

        document.querySelectorAll('[data-submenu-toggle]').forEach((button) => {
            const key = button.dataset.submenuToggle;
            const submenu = document.querySelector(`[data-submenu="${key}"]`);
            if (!submenu) return;
            let open = button.dataset.openDefault === 'true';
            try {
                const saved = localStorage.getItem(`aruna-sidebar-group-${key}`);
                if (saved !== null && !open) open = saved === 'true';
            } catch (_) {}
            button.setAttribute('aria-expanded', String(open));
            submenu.classList.toggle('is-open', open);
            button.addEventListener('click', () => {
                const nextOpen = button.getAttribute('aria-expanded') !== 'true';
                button.setAttribute('aria-expanded', String(nextOpen));
                submenu.classList.toggle('is-open', nextOpen);
                try { localStorage.setItem(`aruna-sidebar-group-${key}`, String(nextOpen)); } catch (_) {}
            });
        });
    </script>
</body>
</html>
