@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <h3 class="fw-bold mb-4">Persetujuan Peminjaman Aset</h3>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Peminjam</th>
                            <th>Aset</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loans as $loan)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $loan->user->name }}</div>
                                <small class="text-muted">{{ $loan->loan_date }}</small>
                            </td>
                            <td>{{ $loan->asset->name }}</td>
                            <td>{{ $loan->loan_quantity }} Unit</td>
                            <td>
                                @if($loan->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning px-3">Menunggu</span>
                                @elseif($loan->status == 'approved')
                                    <span class="badge bg-success-subtle text-success px-3">Dipinjam</span>
                                @elseif($loan->status == 'rejected')
                                    <span class="badge bg-danger-subtle text-danger px-3">Ditolak</span>
                                    @if($loan->note)
                                        <div class="small text-muted mt-1 italic" style="font-size: 0.75rem;">
                                            "{{ $loan->note }}"
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($loan->status == 'pending')
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Setuju -->
                                        <form action="/loans/{{ $loan->id }}/approve" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-primary rounded-pill px-3">Setujui</button>
                                        </form>
                                        
                                        <!-- Tombol Tolak (Pemicu Modal) -->
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-reject" 
                                                data-id="{{ $loan->id }}" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal">
                                            Tolak
                                        </button>
                                    </div>
                                @elseif($loan->status == 'approved')
                                    <form action="/loans/{{ $loan->id }}/return" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success rounded-pill px-3">Konfirmasi Kembali</button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-light disabled rounded-pill px-3">Selesai</button>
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

<!-- Modal Input Alasan Penolakan -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="rejectForm" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf @method('PATCH')
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Alasan Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">Berikan alasan kenapa permintaan peminjaman ini ditolak biar mahasiswa nggak baper.</p>
                <textarea name="reason" class="form-control border-0 bg-light" rows="4" placeholder="Contoh: Barang sedang diservis atau stok tidak mencukupi..." required></textarea>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Kirim Penolakan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Logika untuk mengirim ID ke form dalam modal
        const rejectButtons = document.querySelectorAll('.btn-reject');
        const rejectForm = document.getElementById('rejectForm');

        rejectButtons.forEach(button => {
            button.addEventListener('click', function() {
                const loanId = this.getAttribute('data-id');
                // Sesuaikan action form dengan route reject lo
                rejectForm.action = `/loans/${loanId}/reject`;
            });
        });
    });
</script>
@endpush

@endsection