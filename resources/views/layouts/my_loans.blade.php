@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Peminjaman Saya</h3>
        <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">Total: {{ $my_loans->count() }} Pengajuan</span>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4">Aset</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($my_loans as $loan)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $loan->asset->name }}</div>
                            <small class="text-muted">{{ $loan->note ?? 'Tanpa keterangan' }}</small>
                        </td>
                        <td>{{ $loan->loan_quantity }} Unit</td>
                        <td>
                            @if($loan->status == 'pending')
                                <span class="badge bg-warning text-white">Menunggu Persetujuan</span>
                            @elseif($loan->status == 'approved')
                                <span class="badge bg-success text-white">Sedang Dipinjam</span>
                            @elseif($loan->status == 'rejected')
                                <span class="badge bg-danger text-white">Ditolak</span>
                            @else
                                <span class="badge bg-secondary text-white">Selesai</span>
                            @endif
                        </td>
                        <td>{{ $loan->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Belum ada riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection