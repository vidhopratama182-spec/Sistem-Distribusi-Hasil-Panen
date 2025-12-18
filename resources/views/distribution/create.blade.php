@extends('layout')

@section('title', 'Buat Distribusi')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">Buat Distribusi Baru</h3>
    <small class="text-muted">Isi detail pengiriman dan harga. Informasi stok akan muncul saat memilih hasil panen.</small>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('distribution.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="harvest_id" class="form-label">Pilih Hasil Panen <span class="text-danger">*</span></label>
                        <select class="form-select @error('harvest_id') is-invalid @enderror" id="harvest_id" name="harvest_id" required onchange="updateHarvestInfo()">
                            <option value="">-- Pilih Hasil Panen --</option>
                            @foreach($harvests as $harvest)
                                <option value="{{ $harvest->id }}" data-price="{{ $harvest->price_per_unit }}" data-quantity="{{ $harvest->quantity }}" data-unit="{{ $harvest->unit }}">
                                    {{ $harvest->product_type }} — {{ $harvest->farmer->name }} ({{ $harvest->quantity }} {{ $harvest->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('harvest_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="harvest-info" class="p-3 mb-3 border rounded" style="display: none; background:#fbfbfb;">
                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted">Stok Tersedia</small>
                                <div id="stock-qty" class="fw-bold">0</div>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Harga / Unit</small>
                                <div id="stock-price" class="fw-bold">Rp 0</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="quantity_distributed" class="form-label">Jumlah Distribusi <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('quantity_distributed') is-invalid @enderror" id="quantity_distributed" name="quantity_distributed" value="{{ old('quantity_distributed') }}" required>
                            @error('quantity_distributed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="distribution_date" class="form-label">Tanggal Distribusi <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('distribution_date') is-invalid @enderror" id="distribution_date" name="distribution_date" value="{{ old('distribution_date', date('Y-m-d')) }}" required>
                            @error('distribution_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="location_pickup" class="form-label">Lokasi Pengambilan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location_pickup') is-invalid @enderror" id="location_pickup" name="location_pickup" value="{{ old('location_pickup') }}" placeholder="Lokasi pengambilan" required>
                            @error('location_pickup')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="location_delivery" class="form-label">Lokasi Pengiriman <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location_delivery') is-invalid @enderror" id="location_delivery" name="location_delivery" value="{{ old('location_delivery') }}" placeholder="Lokasi tujuan" required>
                            @error('location_delivery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="price_per_unit" class="form-label">Harga per Unit (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('price_per_unit') is-invalid @enderror" id="price_per_unit" name="price_per_unit" value="{{ old('price_per_unit') }}" required>
                            @error('price_per_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="notes" class="form-label">Catatan (opsional)</label>
                            <input type="text" class="form-control" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Catatan singkat">
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <a href="{{ route('distribution.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Buat Distribusi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mt-3 mt-lg-0">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-2">Panduan Singkat</h6>
                <ul class="small text-muted mb-0">
                    <li>Pilih hasil panen untuk mengisi informasi stok dan harga otomatis.</li>
                    <li>Pastikan jumlah distribusi tidak melebihi stok yang tersedia.</li>
                    <li>Harga dapat disesuaikan sebelum menyimpan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function updateHarvestInfo() {
    const select = document.getElementById('harvest_id');
    const option = select.options[select.selectedIndex];
    const infoDiv = document.getElementById('harvest-info');
    
    if (option && option.value) {
        document.getElementById('stock-qty').textContent = option.dataset.quantity;
        document.getElementById('stock-price').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(option.dataset.price);
        document.getElementById('price_per_unit').value = option.dataset.price;
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
    }
}
</script>

@endsection
