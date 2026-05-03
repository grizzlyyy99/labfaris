@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Riwayat Peminjaman</h3>
            <p class="text-muted small mb-0">Pantau status pengajuan aset kamu di sini.</p>
        </div>
        <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill fw-bold">
            <i class="fas fa-clipboard-list me-1"></i> {{ $my_loans->count() }} Pengajuan
        </span>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Aset / Barang</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal Pinjam</th>
                            <th class="pe-4">Tanggal Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($my_loans as $loan)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $loan->asset->name }}</div>
                                <small class="text-muted">{{ $loan->asset->asset_code }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill">
                                    {{ $loan->loan_quantity }} Unit
                                </span>
                            </td>
                            <td>
                                @if($loan->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Menunggu Persetujuan
                                    </span>
                                @elseif($loan->status == 'approved')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-hand-holding me-1"></i> Sedang Dipinjam
                                    </span>
                                @elseif($loan->status == 'rejected')
                                    <div class="d-flex flex-column">
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-1" style="width: fit-content;">
                                            <i class="fas fa-times-circle me-1"></i> Ditolak
                                        </span>
                                        @if($loan->note)
                                            <small class="text-danger italic" style="font-size: 0.75rem;">
                                                <b>Alasan:</b> "{{ $loan->note }}"
                                            </small>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Selesai / Kembali
                                    </span>
                                @endif
                            </td>
                            <td>{{ $loan->loan_date ?? $loan->created_at->format('d M Y') }}</td>
                            <td class="pe-4">
                                @if($loan->return_date)
                                    <span class="text-success small fw-bold">{{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="opacity-25 mb-2">
                                    <i class="fas fa-history fa-3x"></i>
                                </div>
                                <p class="text-muted">Belum ada riwayat peminjaman aset.</p>
                                <a href="{{ route('assets.index') }}" class="btn btn-primary btn-sm rounded-pill px-3">Pinjam Sekarang</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection