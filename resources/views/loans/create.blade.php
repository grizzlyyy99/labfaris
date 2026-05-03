@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="zoom-in">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-white border-0 py-4 text-center">
                    <h4 class="fw-bold mb-0">Form Peminjaman Aset</h4>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                        
                        <div class="p-3 bg-light rounded-3 mb-4 border-start border-primary border-4">
                            <small class="text-muted d-block">Barang yang akan dipinjam:</small>
                            <span class="fw-bold fs-5">{{ $asset->name }}</span>
                            <small class="d-block text-primary">Tersedia: {{ $asset->quantity }} Unit</small>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" name="loan_quantity" class="form-control" id="fQty" max="{{ $asset->quantity }}" min="1" required>
                            <label for="fQty">Jumlah yang Dipinjam</label>
                        </div>

                        <div class="form-floating mb-4">
                            <textarea name="note" class="form-control" placeholder="Keperluan peminjaman" id="fNote" style="height: 100px"></textarea>
                            <label for="fNote">Alasan / Keperluan</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 py-3 rounded-pill fw-bold w-100 shadow-sm">Kirim Permintaan</button>
                            <a href="{{ route('assets.index') }}" class="btn btn-light px-4 py-3 rounded-pill w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection