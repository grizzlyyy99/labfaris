<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INV-LAB | Premium Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top left, #e0f2fe 0%, transparent 40%),
                        radial-gradient(circle at bottom right, #ede9fe 0%, transparent 40%);
            background-color: #f8fafc; background-attachment: fixed; color: #334155; overflow-x: hidden; 
        }
        .sidebar { background: #0f172a; min-height: 100vh; box-shadow: 4px 0 25px rgba(0,0,0,0.1); }
        .nav-link { color: #94a3b8; padding: 14px 20px; border-radius: 12px; margin: 4px 0; transition: 0.3s; }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #38bdf8; }
        .nav-link.active { background: rgba(56, 189, 248, 0.1); color: #38bdf8; border-left: 4px solid #38bdf8; font-weight: 600; }
        .card-pro { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.7); border-radius: 20px; transition: 0.4s; }
        .main-content-area { padding: 40px; }
        .menu-header { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #475569; margin: 25px 0 10px 15px; }
        .navbar-custom { background: rgba(248, 250, 252, 0.8); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar p-4 sticky-top">
            <div class="text-center mb-5">
                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex p-3 mb-2 shadow-sm">
                    <i class="fas fa-microscope text-info fa-2x"></i>
                </div>
                <h5 class="fw-bold text-white tracking-wide">INV-LAB</h5>
            </div>
            
            <ul class="nav flex-column">
                <<ul class="nav flex-column">
    <!-- MENU UMUM: Dashboard & Data Aset -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="fas fa-chart-pie me-2"></i> Dashboard
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->is('assets*') ? 'active' : '' }}" href="{{ route('assets.index') }}">
            <i class="fas fa-boxes-stacked me-2"></i> Data Aset
        </a>
    </li>

                <!-- MENU KHUSUS USER BIASA -->
                @if(Auth::user()->role == 'user')
        <div class="menu-header text-success">Aktivitas Saya</div>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('loans.my_loans') ? 'active' : '' }}" href="{{ route('loans.my_loans') }}">
                <i class="fas fa-history me-2"></i> Riwayat Pinjam
            </a>
        </li>
    @endif

                @if(Auth::user()->role == 'admin')
        <div class="menu-header text-info">Manajemen Lab</div>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('loans*') ? 'active' : '' }}" href="{{ route('loans.index') }}">
                <i class="fas fa-clipboard-check me-2"></i> Approval Pinjam
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <i class="fas fa-tags me-2"></i> Kategori Aset
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('rooms*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
                <i class="fas fa-door-open me-2"></i> Ruangan Lab
            </a>
        </li>
        <li class="nav-item mt-2">
            <a class="nav-link text-danger fw-bold" href="{{ route('assets.pdf') }}">
                <i class="fas fa-file-pdf me-2"></i> Cetak Laporan
            </a>
        </li>

        <div class="menu-header text-danger">Sistem Admin</div>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <i class="fas fa-user-shield me-2"></i> Manajemen User
            </a>
        </li>
    @endif
            </ul>
        </nav>

        <main class="col-md-10 ms-sm-auto px-0">
            <nav class="navbar navbar-expand-lg px-4 py-3 navbar-custom sticky-top">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <div class="small fw-bold text-muted">{{ date('l, d F Y') }}</div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="text-end">
                            <span class="fw-bold d-block text-dark small">{{ Auth::user()->name }}</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2" style="font-size: 9px;">{{ strtoupper(Auth::user()->role) }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light rounded-circle shadow-sm" style="width: 40px; height: 40px;"><i class="fas fa-power-off text-danger"></i></button>
                        </form>
                    </div>
                </div>
            </nav>

            <div class="main-content-area">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>AOS.init({ once: true });</script>

@if(session('success'))
<script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 3000, showConfirmButton: false, customClass: { popup: 'rounded-4' } });</script>
@endif

@stack('scripts')
</body>
</html>