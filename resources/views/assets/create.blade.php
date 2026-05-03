@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="zoom-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 py-4 text-center">
                    <h4 class="fw-bold mb-0">Input Data Aset Baru</h4>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="asset_code" class="form-control" id="fCode" placeholder="LAB001" required>
                                    <label for="fCode">Kode Aset</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="name" class="form-control" id="fName" placeholder="Laptop" required>
                                    <label for="fName">Nama Barang</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="category_id" class="form-select" id="fCat">
                                        @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                                    </select>
                                    <label for="fCat">Kategori</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="room_id" class="form-select" id="fRoom">
                                        @foreach($rooms as $room) <option value="{{ $room->id }}">{{ $room->room_name }}</option> @endforeach
                                    </select>
                                    <label for="fRoom">Ruangan</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" name="quantity" class="form-control" id="fQty" min="1" required>
                                    <label for="fQty">Jumlah Unit</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select" id="fStat">
                                        <option value="baik">Baik</option>
                                        <option value="rusak">Rusak</option>
                                    </select>
                                    <label for="fStat">Kondisi</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 border border-dashed rounded-3 bg-light">
                                    <label class="form-label d-block fw-bold"><i class="fas fa-camera me-2"></i> Foto Aset</label>
                                    <input type="file" name="image" class="form-control" id="imgInp" accept="image/*">
                                    <div class="mt-3 text-center d-none" id="preBox">
                                        <img id="imgPre" src="#" class="img-fluid rounded-3 shadow-sm" style="max-height: 150px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow w-100">Simpan Aset</button>
                            <a href="{{ route('assets.index') }}" class="btn btn-light px-4 py-3 rounded-pill w-100">Batal</a>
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
        if (file) { preBox.classList.remove('d-none'); imgPre.src = URL.createObjectURL(file); }
    }
</script>
@endsection