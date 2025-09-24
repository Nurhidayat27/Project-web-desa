<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Desa')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8fafc;
        }
        .sidebar {
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding-top: 70px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            color: #374151;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s, color 0.3s;
        }
        .sidebar a:hover {
            background-color: #f3f4f6;
            color: #111827;
        }
        .sidebar i {
            width: 20px;
            margin-right: 10px;
            font-size: 16px;
        }
        .navbar-custom {
            margin-left: 240px;
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 20px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-left img {
            height: 40px;
            border-radius: 8px;
        }
        .navbar-title {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        .navbar-title span:first-child {
            font-weight: bold;
            color: #1f2937;
        }
        .navbar-title small {
            font-size: 12px;
            color: #6b7280;
        }
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .nav-icons i {
            font-size: 18px;
            color: #374151;
            cursor: pointer;
        }
        .admin-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .admin-info img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
        }
        .admin-info span {
            font-size: 14px;
            color: #374151;
            font-weight: 500;
        }
        .content {
            margin-left: 240px;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <a href="{{ url('/#') }}"><i class="fas fa-home" style="color:#3b82f6;"></i> Dashboard</a>
    <a href="{{ url('/penduduk') }}"><i class="fas fa-users" style="color:#10b981;"></i> Data Penduduk</a>
    <a href="{{ url('/surat_menyurat') }}"><i class="fas fa-envelope" style="color:#f59e0b;"></i> Surat Menyurat</a>
    <a href="{{ url('/keuangan') }}"><i class="fas fa-coins" style="color:#eab308;"></i> Keuangan Desa</a>
    <a href="{{ url('/berita') }}"><i class="fas fa-newspaper" style="color:#ef4444;"></i> Berita & Pengumuman</a>
    <a href="{{ url('/program_desa') }}"><i class="fas fa-tasks" style="color:#3b82f6;"></i> Program Desa</a>
    <a href="{{ url('/pengaturan') }}"><i class="fas fa-cog" style="color:#6b7280;"></i> Pengaturan</a>
</div>

<!-- Navbar -->
<div class="navbar-custom">
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/4205/4205906.png" alt="Logo Desa">
        <div class="navbar-title">
            <span>Dashboard Desa Maju Sejahtera</span>
            <small>Sistem Informasi Desa</small>
        </div>
    </div>
    <div class="nav-icons">
    @auth
        <!-- Ikon lonceng biasa saja, bukan tombol -->
        <i class="fas fa-bell"></i>

        <!-- Admin info dengan dropdown logout -->
        <div class="admin-info-dropdown" style="display: inline-block; position: relative;">
            <button class="admin-btn" type="button" onclick="toggleDropdown()" style="background:none; border:none; cursor:pointer; display:flex; align-items:center; gap:8px; font-weight:600; color:#333; padding:0;">
                <img src="/images/user.jpg" alt="Admin Avatar" width="40" height="40" style="border-radius:50%; object-fit:cover;" />
                <span>{{ auth()->user()->name }}</span>
                <i class="fas fa-caret-down"></i>
            </button>

            <div id="dropdown-menu" class="dropdown-menu" style="display:none; position:absolute; right:0; margin-top:8px; background:#fff; border:1px solid #ddd; border-radius:4px; min-width:120px; box-shadow:0 2px 5px rgba(0,0,0,0.15); z-index:100;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item" style="width:100%; padding:8px 12px; border:none; background:none; cursor:pointer; text-align:left; font-size:14px; color:#333;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
    @endauth
</div>

<script>
function toggleDropdown() {
    const menu = document.getElementById('dropdown-menu');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
}

// Klik di luar dropdown akan menutup dropdown
window.onclick = function(event) {
    if (!event.target.closest('.admin-info-dropdown')) {
        document.getElementById('dropdown-menu').style.display = 'none';
    }
}
</script>

</div>

<!-- Content -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
