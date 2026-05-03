@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="fas fa-door-open me-2 text-primary"></i>Data Ruangan</h3>
            <p class="text-muted small">Kelola lokasi penyimpanan aset laboratorium.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i> Ruangan Baru
        </button>
    </div>

    <!-- Table Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-secondary">
                                    <th class="ps-4 py-3" width="10%">No</th>
                                    <th class="py-3">Nama Ruangan / Lokasi</th>
                                    <th class="py-3 text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rooms as $index => $room)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                    {{-- Ganti ke room_name --}}
                                    <td><span class="fw-semibold text-dark">{{ $room->room_name }}</span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-light border text-primary edit-btn" 
                                                    data-id="{{ $room->id }}" 
                                                    {{-- Ganti ke room_name --}}
                                                    data-name="{{ $room->room_name }}" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline ms-1">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-light border text-danger btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="fas fa-door-closed fa-3x mb-3 d-block opacity-25"></i>
                                        Belum ada data ruangan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('rooms.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Ruangan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Nama Ruangan</label>
                    {{-- Ganti name="name" menjadi name="room_name" --}}
                    <input type="text" name="room_name" class="form-control py-3 rounded-3" placeholder="Misal: Lab Dasar" required>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editForm" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf 
            @method('PUT')
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Ubah Data Ruangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Nama Ruangan Baru</label>
                    {{-- Ganti name="name" menjadi name="room_name" --}}
                    <input type="text" name="room_name" id="editName" class="form-control py-3 rounded-3" required>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Perbarui Lokasi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Logika Edit
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Mengambil nilai room_name dari atribut data-name
                document.getElementById('editName').value = this.getAttribute('data-name');
                document.getElementById('editForm').action = `/rooms/${this.getAttribute('data-id')}`;
            });
        });

        // Logika Hapus
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Hapus Ruangan?',
                    text: "Aset yang terdaftar di ruangan ini akan kehilangan lokasinya!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) this.closest('form').submit();
                });
            });
        });
    });
</script>
@endsection