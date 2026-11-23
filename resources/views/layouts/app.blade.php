<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Arsip Kementerian Perhubungan Laut</title>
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
            --sidebar-bg: #172536;
            --sidebar-border: rgba(170, 183, 199, .14);
            --primary-color: #0284C7;
            --primary-hover: #0369A1;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --card-bg: #FFFFFF;
            --border-color: #E2E8F0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar Styling */
        .sidebar { flex: 0 0 260px; width: 260px; min-width: 260px; height: 100vh; background-color: var(--sidebar-bg); display: flex; flex-direction: column; border-right: 1px solid var(--sidebar-border); transition: transform 0.3s ease; z-index: 100; }
        .sidebar-brand { min-height: 88px; padding: 20px 22px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--sidebar-border); }
        .brand-icon { width: 46px; height: 46px; flex: 0 0 46px; background: #203c59; border: 1px solid rgba(96,165,250,.18); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .brand-icon img { display: block; width: 34px; height: 34px; object-fit: contain; }
        .brand-text h1 { color: #F8FAFC; font-size: 15px; font-weight: 600; letter-spacing: .35px; }
        .brand-text span { display: block; margin-top: 3px; color: #AAB7C7; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.05px; }

        .sidebar-menu { padding: 17px 13px; flex: 1; display: flex; flex-direction: column; gap: 6px; overflow-y: auto; }
        .menu-label { font-size: 10px; font-weight: 700; color: #8293A8; text-transform: uppercase; letter-spacing: 1.1px; margin: 13px 10px 5px; }
        .nav-link { position: relative; display: flex; align-items: center; gap: 12px; min-height: 42px; padding: 10px 12px; color: #C1CBD7; text-decoration: none; border-radius: 8px; font-weight: 500; font-size: 13.5px; transition: color .22s ease, background-color .22s ease; }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #FFFFFF; }
        .nav-link.active { background: #243C57; color: #FFFFFF; font-weight: 600; }
        .nav-link.active::before { position: absolute; content: ''; left: 0; top: 9px; bottom: 9px; width: 3px; border-radius: 0 3px 3px 0; background: #60A5FA; }
        .nav-link .icon { display: inline-flex; flex: 0 0 20px; width: 20px; height: 20px; align-items: center; justify-content: center; color: #AAB7C7; transition: color .22s ease; }
        .nav-link .icon svg, .btn-logout .icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-link:hover .icon, .nav-link.active .icon { color: #FFFFFF; }

        .sidebar-footer { padding: 13px; border-top: 1px solid var(--sidebar-border); background: transparent; }
        .btn-logout { width: 100%; background: transparent; color: #C1CBD7; border: 1px solid transparent; padding: 10px 12px; border-radius: 8px; font-weight: 500; font-size: 13.5px; cursor: pointer; display: flex; align-items: center; justify-content: flex-start; gap: 12px; transition: background-color .2s ease, color .2s ease; text-decoration: none; }
        .btn-logout .icon { display: inline-flex; flex: 0 0 20px; width: 20px; height: 20px; align-items: center; justify-content: center; color: #AAB7C7; }
        .btn-logout:hover { background: #243C57; color: #FFFFFF; }
        .btn-logout:hover .icon { color: #FFFFFF; }

        /* Main Content Wrapper */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; height: 100vh; overflow: hidden; width: 100%; }
        
        /* Top Navbar */
        .top-navbar { height: 70px; background: #FFFFFF; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; padding: 0 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.01); z-index: 10; gap: 15px; }
        .navbar-left { display: flex; align-items: center; gap: 15px; }
        .navbar-title { font-size: 13.5px; font-weight: 600; color: var(--text-muted); display: flex; align-items: center; gap: 8px; }
        
        /* Hamburger Menu Button */
        .hamburger-btn { display: none; background: #F1F5F9; color: var(--primary-color); border: 1px solid var(--border-color); width: 38px; height: 38px; border-radius: 8px; align-items: center; justify-content: center; font-size: 18px; cursor: pointer; transition: 0.2s; }
        .hamburger-btn:hover { background: #E0F2FE; }

        /* Tombol Logout Cepat di Navbar Mobile */
        .mobile-logout-btn { display: none; background: #FEF2F2; color: #DC2626; border: 1px solid #FEE2E2; width: 38px; height: 38px; border-radius: 8px; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; transition: 0.2s; }
        .mobile-logout-btn:hover { background: #DC2626; color: #FFFFFF; }

        .user-profile { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 36px; height: 36px; background: #E0F2FE; color: #0369A1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; border: 2px solid #BAE6FD; }
        .user-meta h4 { font-size: 13.5px; font-weight: 700; color: var(--text-main); white-space: nowrap; }
        .user-meta p { font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; white-space: nowrap; }

        /* Content Area */
        .content-area { flex: 1; overflow-y: auto; padding: 30px; }

        /* Backdrop untuk HP saat sidebar terbuka */
        .sidebar-backdrop { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: 90; backdrop-filter: blur(2px); }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 992px) {
            .sidebar { position: fixed; top: 0; left: 0; height: 100vh; transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .hamburger-btn { display: flex; }
            .mobile-logout-btn { display: flex; }
            .top-navbar { padding: 0 15px; height: 60px; }
            .content-area { padding: 12px !important; }
            .navbar-title span { display: none; } 
            .user-meta { display: none; }
            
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

    <!-- Backdrop khusus mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo Kementerian Perhubungan"></div>
            <div class="brand-text">
                <h1>SIM ARSIP</h1>
                <span>KEMENHUB LAUT</span>
            </div>
        </div>

       <div class="sidebar-menu">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'super_admin', 'admin_divisi', 'verifikator'], true))
                <div class="menu-label">Menu Utama</div>
                @if(in_array(auth()->user()->role, ['admin', 'super_admin', 'admin_divisi'], true))
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span> Dasbor Admin</a>
                    <a href="{{ route('admin.arsip.index') }}" class="nav-link {{ request()->routeIs('admin.arsip.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7h7l2 2h9v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/><path d="M3 7V5a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v2M9 14h6"/></svg></span> Kelola Arsip</a>
                    <a href="{{ route('admin.aktivitas') }}" class="nav-link {{ request()->routeIs('admin.aktivitas') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5m4-1v5l3 2"/></svg></span> Riwayat Aktivitas</a>
                @endif
                <a href="{{ route('admin.permohonan.index') }}" class="nav-link {{ request()->routeIs('admin.permohonan.*') ? 'active' : '' }}">
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/><path d="M9 3h6v4H9zM8 14l2.5 2.5L16 11"/></svg></span> Persetujuan Arsip
                </a>

                @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
                    <div class="menu-label">Sistem</div>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-3a4 4 0 0 1 0 7m6 6v-2a4 4 0 0 0-3-3.87"/></svg></span> Manajemen Pengguna</a>
                    <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m20.6 13.4-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1"/></svg></span> Kategori & Klasifikasi</a>
                @endif
            @else
                <div class="menu-label">Portal Pegawai</div>
                <a href="{{ route('pegawai.dashboard') }}" class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span> Dasbor Pegawai
                </a>
                <a href="{{ route('pegawai.arsip.index') }}" class="nav-link {{ request()->routeIs('pegawai.arsip.*') ? 'active' : '' }}">
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4m-5-8v6m-3-3h6"/></svg></span> Cari & Unduh Arsip
                </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></span> Keluar Sistem
                </button>
            </form>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="navbar-left">
                <button class="hamburger-btn" id="sidebarToggle" title="Menu Navigasi" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
                    ☰
                </button>
                <div class="navbar-title">
                    <span>📍 Direktorat Jenderal Perhubungan Laut</span>
                </div>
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

        function toggleSidebar() {
            appSidebar.classList.toggle('show');
            sidebarBackdrop.classList.toggle('show');
            sidebarToggle?.setAttribute('aria-expanded', String(appSidebar.classList.contains('show')));
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', toggleSidebar);
        }
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && appSidebar?.classList.contains('show')) toggleSidebar();
        });
    </script>
</body>
</html>
