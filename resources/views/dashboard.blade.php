@extends('layouts.app')

@section('content')
<div data-aos="fade-up">
    <!-- Jarak Judul Diperbaiki -->
    <div class="mb-5">
        <h3 class="fw-bold text-dark mb-1">Dashboard Overview</h3>
        <p class="text-muted small">Pantau pergerakan aset dan status laboratorium secara real-time.</p>
    </div>

    <!-- 4 KARTU STATISTIK -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-pro p-4 border-0 border-start border-primary border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted small fw-bold mb-1">TOTAL ASET</p><h2 class="fw-bold mb-0 text-dark">{{ \App\Models\Asset::count() }}</h2></div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3"><i class="fas fa-cubes fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-pro p-4 border-0 border-start border-success border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted small fw-bold mb-1">DIPINJAM</p><h2 class="fw-bold mb-0 text-dark">{{ \App\Models\Loan::where('status', 'Dipinjam')->count() }}</h2></div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3"><i class="fas fa-handshake fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-pro p-4 border-0 border-start border-warning border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted small fw-bold mb-1">KATEGORI</p><h2 class="fw-bold mb-0 text-dark">{{ \App\Models\Category::count() }}</h2></div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3"><i class="fas fa-tags fa-lg"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-pro p-4 border-0 border-start border-info border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted small fw-bold mb-1">TOTAL USER</p><h2 class="fw-bold mb-0 text-dark">{{ \App\Models\User::count() }}</h2></div>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-3"><i class="fas fa-users fa-lg"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Grafik Utama -->
        <div class="col-lg-8">
            <div class="card card-pro p-4 h-100 border-0 shadow-sm">
                <h6 class="fw-bold mb-4">Distribusi Aset Per Kategori</h6>
                <div style="height: 350px;"><canvas id="myChart"></canvas></div>
            </div>
        </div>

        <!-- Widget Aksi Cepat (Khusus Admin/Laboran) -->
        <div class="col-lg-4">
            <div class="card card-pro p-4 border-0 shadow-sm">
                <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h6>
                <div class="d-grid gap-3">
                    @if(Auth::user()->role == 'admin')
                <a href="{{ route('assets.index') }}" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Aset Baru
                </a>
                <a href="{{ route('assets.pdf') }}" class="btn btn-danger rounded-pill py-3 fw-bold shadow-sm">
                    <i class="fas fa-file-pdf me-2"></i> Unduh Laporan PDF
                </a>
            @else
                        <div class="p-4 rounded-4 bg-light text-center border">
                    <p class="small text-muted mb-0">
                        Halo <strong>{{ Auth::user()->name }}</strong>, silakan akses <strong>Data Aset</strong> untuk melihat inventaris database.
                    </p>
                </div>
            @endif

                    <hr class="border-secondary opacity-25">
                    
                    <div class="p-3 rounded-4 bg-dark text-white shadow-lg">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success rounded-circle p-1 me-3"></div>
                    <div><p class="mb-0 small opacity-50">Database Status</p><span class="fw-bold small">Connected</span></div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt text-info me-3"></i>
                    <div><p class="mb-0 small opacity-50">Security System</p><span class="fw-bold small">Active (Breeze)</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('myChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels ?? []) !!},
            datasets: [{
                label: 'Jumlah Aset',
                data: {!! json_encode($chartData ?? []) !!},
                backgroundColor: '#38bdf8',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' } }, x: { grid: { display: false } } }
        }
    });
</script>
@endpush
@endsection