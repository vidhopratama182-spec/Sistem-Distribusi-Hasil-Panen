@extends('layout')

@section('title', 'Buat Transaksi')

@section('content')
<div class="mb-4">
    <h3>Buat Transaksi Baru</h3>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('transaction.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="distribution_id" class="form-label">Pilih Distribusi yang Sudah Dikirim <span class="text-danger">*</span></label>
                        <select class="form-select @error('distribution_id') is-invalid @enderror" id="distribution_id" name="distribution_id" required onchange="updateDistributionInfo()">
                            <option value="">-- Pilih Distribusi --</option>
                            @foreach($distributions as $dist)
                                <option value="{{ $dist->id }}" data-farmer="{{ $dist->harvest->farmer->name }}" data-amount="{{ $dist->total_revenue }}">
                                    {{ $dist->harvest->product_type }} ({{ $dist->quantity_distributed }} {{ $dist->harvest->unit }}) - Rp {{ number_format($dist->total_revenue, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('distribution_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="dist-info" class="alert alert-light" style="display: none;">
                        <small>
                            <strong>Petani Penerima:</strong> <span id="farmer-name">-</span><br>
                            <strong>Jumlah Transaksi:</strong> Rp <span id="dist-amount">0</span>
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transaction_type" class="form-label">Tipe Transaksi <span class="text-danger">*</span></label>
                                <select class="form-select @error('transaction_type') is-invalid @enderror" id="transaction_type" name="transaction_type" required>
                                    <option value="payment" {{ old('transaction_type') === 'payment' ? 'selected' : '' }}>💵 Pembayaran</option>
                                    <option value="refund" {{ old('transaction_type') === 'refund' ? 'selected' : '' }}>⟲ Pengembalian</option>
                                </select>
                                @error('transaction_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Tunai" {{ old('payment_method') === 'Tunai' ? 'selected' : '' }}>💰 Tunai</option>
                            <option value="Transfer Bank" {{ old('payment_method') === 'Transfer Bank' ? 'selected' : '' }}>🏦 Transfer Bank</option>
                            <option value="Cek" {{ old('payment_method') === 'Cek' ? 'selected' : '' }}>📋 Cek</option>
                            <option value="Cicilan" {{ old('payment_method') === 'Cicilan' ? 'selected' : '' }}>📅 Cicilan</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="4" 
                                  placeholder="Catatan tambahan tentang transaksi...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Buat Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateDistributionInfo() {
    const select = document.getElementById('distribution_id');
    const option = select.options[select.selectedIndex];
    const infoDiv = document.getElementById('dist-info');
    
    if (option.value) {
        document.getElementById('farmer-name').textContent = option.dataset.farmer;
        document.getElementById('dist-amount').textContent = new Intl.NumberFormat('id-ID').format(option.dataset.amount);
        document.getElementById('amount').value = option.dataset.amount;
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
    }
}
</script>
@endsection
