@extends('layout')

@section('title', 'Detail Transaksi')

@section('content')
<div class="mb-4">
    <h3>Detail Transaksi</h3>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 30%;">Petani Penerima</th>
                        <td>{{ $transaction->farmer->name }}</td>
                    </tr>
                    <tr>
                        <th>Pengepul Pengirim</th>
                        <td>{{ $transaction->collector->name }}</td>
                    </tr>
                    <tr>
                        <th>Tipe Transaksi</th>
                        <td>
                            @if($transaction->transaction_type === 'payment')
                                <span class="badge bg-success">💵 Pembayaran</span>
                            @else
                                <span class="badge bg-warning">⟲ Pengembalian</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td><strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <td>{{ $transaction->payment_method }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Transaksi</th>
                        <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : 'warning' }} fs-6">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $transaction->notes ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Aksi</div>
            <div class="card-body">
                @if(auth()->user()->isPengepul() && $transaction->collector_id === auth()->id())
                    <a href="{{ route('transaction.edit', $transaction) }}" class="btn btn-warning w-100 mb-2">Edit</a>
                    <form method="POST" action="{{ route('transaction.destroy', $transaction) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                @else
                    <p class="text-muted text-center">Tidak ada aksi</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Informasi</div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Dibuat:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}<br>
                    <strong>Diupdate:</strong> {{ $transaction->updated_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
