@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="fas fa-boxes-stacked me-2 text-primary"></i> Daftar Aset Lab</h3>
            <p class="text-muted small">Total aset yang terdaftar: {{ $assets->count() }} item.</p>
        </div>
        
        <!-- Logika Tombol Tambah -->
        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'laboran')
        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addAssetModal">
            <i class="fas fa-plus me-2"></i> Tambah Aset
        </button>
        @endif
    </div>

    <!-- Alert Error -->
    @if ($errors->any())
    <div class="alert alert-danger rounded-4 shadow-sm mb-4">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <!-- Grid Aset -->
    <div class="row">
        @forelse($assets as $asset)
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 p-2">
                <div class="rounded-4 overflow-hidden position-relative" style="height: 160px; background: #f1f5f9;">
                    @if($asset->image)
                        <img src="{{ asset('uploads/assets/'.$asset->image) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                            <i class="fas fa-box-open fa-3x opacity-25"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge bg-white text-dark shadow-sm border">{{ $asset->asset_code }}</span>
                    </div>
                </div>
                
                <div class="card-body px-2 pb-2">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary small">{{ $asset->category->name }}</span>
                        <span class="badge {{ $asset->status == 'Tersedia' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} small">
                            {{ $asset->status }}
                        </span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">{{ $asset->name }}</h6>
                    <p class="small text-muted mb-3"><i class="fas fa-door-open me-1"></i> {{ $asset->room->room_name }} | Stok: <b>{{ $asset->quantity }}</b></p>
                    
                    <div class="d-flex gap-2">
                        <!-- Logika Tombol Aksi di Card -->
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'laboran')
                            <!-- Tombol Edit -->
                            <button class="btn btn-sm btn-light border flex-grow-1 edit-btn" 
                                    data-id="{{ $asset->id }}" 
                                    data-code="{{ $asset->asset_code }}"
                                    data-name="{{ $asset->name }}"
                                    data-category="{{ $asset->category_id }}"
                                    data-room="{{ $asset->room_id }}"
                                    data-quantity="{{ $asset->quantity }}"
                                    data-status="{{ $asset->status }}"
                                    data-bs-toggle="modal" data-bs-target="#editAssetModal">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>

                            <!-- Tombol Hapus (Hanya Admin) -->
                            @if(auth()->user()->role == 'admin')
                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border text-danger btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif

                        @else
                            <!-- Tombol Pinjam untuk User Biasa -->
                            <a href="{{ route('loans.create', ['asset_id' => $asset->id]) }}" class="btn btn-primary btn-sm flex-grow-1 rounded-pill">
                                <i class="fas fa-hand-holding me-1"></i> Pinjam Aset
                            </a>
                        @endif
                    </div> <!-- Penutup div.d-flex gap-2 -->
                </div> <!-- Penutup div.card-body -->
            </div> <!-- Penutup div.card -->
        </div> <!-- Penutup div.col-md-3 -->
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-3 opacity-25"></i>
            <p class="text-muted">Belum ada aset yang terdaftar</p>
        </div>
        @endforelse
    </div> <!-- Penutup div.row -->
</div> <!-- Penutup div.container-fluid -->

<!-- Modal Tambah & Edit biarkan di bawah sini -->
@if(auth()->user()->role == 'admin' || auth()->user()->role == 'laboran')
    <!-- Modal Tambah Aset -->
    <div class="modal fade" id="addAssetModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold">Input Aset Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4 row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kode Aset</label>
                        <input type="text" name="asset_code" class="form-control bg-light" value="{{ $newCode }}" readonly required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Nama Barang</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Router Cisco X" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ruangan</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $room) <option value="{{ $room->id }}">{{ $room->room_name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Jumlah (Quantity)</label>
                        <input type="number" name="quantity" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Foto Barang</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Aset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Aset -->
    <div class="modal fade" id="editAssetModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form id="editAssetForm" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
                @csrf @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold">Ubah Data Aset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4 row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kode Aset</label>
                        <input type="text" id="edit_asset_code" class="form-control bg-light" readonly disabled>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Nama Barang</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="category_id" id="edit_category_id" class="form-select" required>
                            @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ruangan</label>
                        <select name="room_id" id="edit_room_id" class="form-select" required>
                            @foreach($rooms as $room) <option value="{{ $room->id }}">{{ $room->room_name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" id="edit_status" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Jumlah</label>
                        <input type="number" name="quantity" id="edit_quantity" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Perbarui Aset</button>
                </div>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Logika Hapus (SweetAlert)
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.onclick = function() {
                Swal.fire({
                    title: 'Hapus Aset?',
                    text: "Data aset dan riwayat pinjamannya bakal ilang!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) this.closest('form').submit();
                });
            }
        });
        
        // Logika Edit - Populasikan data ke Modal Edit
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const form = document.getElementById('editAssetForm');
                
                // Set form action
                form.action = `/assets/${id}`;
                
                // Set input values
                document.getElementById('edit_asset_code').value = this.dataset.code;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_category_id').value = this.dataset.category;
                document.getElementById('edit_room_id').value = this.dataset.room;
                document.getElementById('edit_quantity').value = this.dataset.quantity;
                document.getElementById('edit_status').value = this.dataset.status;
            });
        });
    });
</script>
@endpush
@endsection