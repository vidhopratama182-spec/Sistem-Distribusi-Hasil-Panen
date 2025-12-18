@extends('layout')

@section('title', 'Tambah Hasil Panen')

@section('content')
<div class="mb-4">
    <h3>Tambah Hasil Panen</h3>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('harvest.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="product_type" class="form-label">Jenis Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('product_type') is-invalid @enderror" 
                               id="product_type" name="product_type" value="{{ old('product_type') }}" 
                               placeholder="Contoh: Padi, Jagung, Cabai" required>
                        @error('product_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity') }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                       id="unit" name="unit" value="{{ old('unit') }}" 
                                       placeholder="Contoh: Kg, Ton, Ikat" required>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="harvest_date" class="form-label">Tanggal Panen <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('harvest_date') is-invalid @enderror" 
                                       id="harvest_date" name="harvest_date" value="{{ old('harvest_date') }}" required>
                                @error('harvest_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price_per_unit" class="form-label">Harga per Unit (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('price_per_unit') is-invalid @enderror" 
                                       id="price_per_unit" name="price_per_unit" value="{{ old('price_per_unit') }}" required>
                                @error('price_per_unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi Panen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" 
                               id="location" name="location" value="{{ old('location') }}" 
                               placeholder="Contoh: Desa Sukamaju, Kecamatan Cipenduk" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Keterangan tambahan tentang hasil panen...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('harvest.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Hasil Panen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
