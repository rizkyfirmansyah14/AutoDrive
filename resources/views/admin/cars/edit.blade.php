@extends('layouts.admin')

@section('title', 'Edit Mobil - AutoDrive')
@section('header_title', 'Edit Data Mobil')

@section('content')
<div class="container-fluid p-0">
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Update Informasi Kendaraan</h6>
                    <a href="{{ route('cars.index') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left me-1"></i> Batal</a>
                </div>
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Merek Mobil</label>
                                <input type="text" class="form-control" name="brand" value="{{ old('brand', $car->brand) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Model / Nama</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $car->name) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="price" value="{{ old('price', $car->price) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Kendaraan (Opsional)</label>
                            @if($car->image_url)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $car->image_url) }}" class="rounded shadow-sm" style="height: 120px; object-fit: cover;" alt="Preview">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea class="form-control" name="description" rows="5" required>{{ old('description', $car->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="bi bi-cloud-arrow-up me-1"></i> Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection