@extends('layout')

@section('title', 'Edit Transaksi')

@section('content')
<div class="mb-4">
    <h3>Edit Transaksi</h3>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('transaction.update', $transaction) }}">
                    @csrf
                    @method('PUT')

                    <div class="alert alert-info">
                        <strong>Petani:</strong> {{ $transaction->farmer->name }}<br>
                        <strong>Jumlah Asli:</strong> Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transaction_type" class="form-label">Tipe Transaksi <span class="text-danger">*</span></label>
                                <select class="form-select @error('transaction_type') is-invalid @enderror" id="transaction_type" name="transaction_type" required>
                                    <option value="payment" {{ $transaction->transaction_type === 'payment' ? 'selected' : '' }}>💵 Pembayaran</option>
                                    <option value="refund" {{ $transaction->transaction_type === 'refund' ? 'selected' : '' }}>⟲ Pengembalian</option>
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
                                       id="amount" name="amount" value="{{ old('amount', $transaction->amount) }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                    <option value="Tunai" {{ $transaction->payment_method === 'Tunai' ? 'selected' : '' }}>💰 Tunai</option>
                                    <option value="Transfer Bank" {{ $transaction->payment_method === 'Transfer Bank' ? 'selected' : '' }}>🏦 Transfer Bank</option>
                                    <option value="Cek" {{ $transaction->payment_method === 'Cek' ? 'selected' : '' }}>📋 Cek</option>
                                    <option value="Cicilan" {{ $transaction->payment_method === 'Cicilan' ? 'selected' : '' }}>📅 Cicilan</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="pending" {{ $transaction->status === 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                                    <option value="completed" {{ $transaction->status === 'completed' ? 'selected' : '' }}>✓ Selesai</option>
                                    <option value="cancelled" {{ $transaction->status === 'cancelled' ? 'selected' : '' }}>✗ Dibatalkan</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="4">{{ old('notes', $transaction->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('transaction.show', $transaction) }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
