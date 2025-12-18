@extends('layout')

@section('title', 'Edit Distribusi')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-0">Edit Status Distribusi</h3>
        <small class="text-muted">Perbarui status pengiriman untuk distribusi ini</small>
    </div>
    <div>
        <a href="{{ route('distribution.show', $distribution) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('distribution.update', $distribution) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 p-3 border rounded bg-light">
                        <strong>{{ $distribution->harvest->product_type }}</strong>
                        <div class="small text-muted">{{ $distribution->quantity_distributed }} {{ $distribution->harvest->unit }} • Dari: {{ $distribution->location_pickup }} → Ke: {{ $distribution->location_delivery }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Distribusi <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="pending" {{ $distribution->status === 'pending' ? 'selected' : '' }}>⏳ Menunggu Pengambilan</option>
                            <option value="in_transit" {{ $distribution->status === 'in_transit' ? 'selected' : '' }}>🚚 Dalam Perjalanan</option>
                            <option value="delivered" {{ $distribution->status === 'delivered' ? 'selected' : '' }}>✓ Terkirim</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4">{{ old('notes', $distribution->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('distribution.show', $distribution) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
