@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-left">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-white border-0 py-4 text-center">
                    <h4 class="fw-bold mb-0 text-primary">Perbarui Data Aset</h4>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="{{ route('assets.update', $asset->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="asset_code" class="form-control bg-light" id="fCode" value="{{ $asset->asset_code }}" readonly>
                                    <label for="fCode">Kode Aset (Tidak dapat diubah)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="name" class="form-control" id="fName" value="{{ $asset->name }}" required>
                                    <label for="fName">Nama Barang</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="category_id" class="form-select" id="fCat">
                                        @foreach($categories as $cat) 
                                            <option value="{{ $cat->id }}" {{ $asset->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option> 
                                        @endforeach
                                    </select>
                                    <label for="fCat">Kategori</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="room_id" class="form-select" id="fRoom">
                                        @foreach($rooms as $room) 
                                            <option value="{{ $room->id }}" {{ $asset->room_id == $room->id ? 'selected' : '' }}>{{ $room->room_name }}</option> 
                                        @endforeach
                                    </select>
                                    <label for="fRoom">Ruangan</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" name="quantity" class="form-control" id="fQty" value="{{ $asset->quantity }}" min="1" required>
                                    <label for="fQty">Jumlah Unit</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select" id="fStat">
                                        <option value="baik" {{ $asset->status == 'baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="rusak" {{ $asset->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                        <option value="hilang" {{ $asset->status == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                    </select>
                                    <label for="fStat">Kondisi</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-4 border border-dashed rounded-4 bg-light">
                                    <label class="form-label d-block fw-bold mb-3"><i class="fas fa-image me-2 text-primary"></i> Foto Aset</label>
                                    <div class="row align-items-center">
                                        <div class="col-md-4 text-center mb-3 mb-md-0">
                                            @if($asset->image)
                                                <img src="{{ asset('uploads/assets/' . $asset->image) }}" id="imgPre" class="img-fluid rounded-3 shadow" style="max-height: 120px;">
                                                <p class="small text-muted mt-2">Foto Saat Ini</p>
                                            @else
                                                <div class="bg-white rounded-3 py-4 border"><i class="fas fa-box fa-2x text-muted"></i></div>
                                            @endif
                                        </div>
                                        <div class="col-md-8">
                                            <input type="file" name="image" class="form-control" id="imgInp" accept="image/*">
                                            <small class="text-muted mt-2 d-block">Pilih file baru jika ingin mengganti foto.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-sm w-100">Simpan Perubahan</button>
                            <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary px-4 py-3 rounded-pill w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    imgInp.onchange = evt => {
        const [file] = imgInp.files;
        if (file) { imgPre.src = URL.createObjectURL(file); }
    }
</script>
@endsection