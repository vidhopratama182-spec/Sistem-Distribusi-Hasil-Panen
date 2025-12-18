@extends('layout')

@section('title', 'Transaksi')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h3>Transaksi</h3>
    @if(auth()->user()->isPengepul())
        <a href="{{ route('transaction.create') }}" class="btn btn-primary">+ Buat Transaksi</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        @if($transactions->isEmpty())
            <div class="alert alert-info">Tidak ada data transaksi</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th>Petani</th>
                            <th>Pengepul</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Metode Pembayaran</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $trans)
                            <tr>
                                <td>{{ $trans->farmer->name }}</td>
                                <td>{{ $trans->collector->name }}</td>
                                <td>
                                    @if($trans->transaction_type === 'payment')
                                        <span class="badge bg-success">💵 Pembayaran</span>
                                    @else
                                        <span class="badge bg-warning">⟲ Pengembalian</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($trans->amount, 0, ',', '.') }}</td>
                                <td>{{ $trans->payment_method }}</td>
                                <td>{{ $trans->transaction_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $trans->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($trans->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('transaction.show', $trans) }}" class="btn btn-info btn-sm">Lihat</a>
                                    @if(auth()->user()->isPengepul() && $trans->collector_id === auth()->id())
                                        <a href="{{ route('transaction.edit', $trans) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
