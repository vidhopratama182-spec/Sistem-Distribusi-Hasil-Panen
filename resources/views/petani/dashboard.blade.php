@extends('layout')

@section('title', 'Dashboard Petani')

@section('content')
<div class="mb-4">
    <h3>Dashboard Petani</h3>
    <p class="text-muted">Selamat datang!</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $harvests->count() }}</div>
            <div class="label">Total Hasil Panen</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $harvests->where('status', 'ready')->count() }}</div>
            <div class="label">Siap Diambil</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $harvests->where('status', 'distributed')->count() }}</div>
            <div class="label">Sudah Didistribusi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">Rp {{ number_format($harvests->sum('total_price') ?? 0, 0, ',', '.') }}</div>
            <div class="label">Total Nilai</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Hasil Panen Saya</span>
        <a href="{{ route('harvest.create') }}" class="btn btn-primary btn-sm">+ Tambah Hasil Panen</a>
    </div>
    <div class="card-body">
        @if($harvests->isEmpty())
            <div class="alert alert-info">Anda belum memiliki hasil panen. <a href="{{ route('harvest.create') }}">Tambah sekarang</a></div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr style="background-color: #f8f9fa;">
                            <th>Jenis Produk</th>
                            <th>Jumlah</th>
                            <th>Unit</th>
                            <th>Tanggal Panen</th>
                            <th>Harga/Unit</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($harvests as $harvest)
                            <tr>
                                <td>{{ $harvest->product_type }}</td>
                                <td>{{ $harvest->quantity }}</td>
                                <td>{{ $harvest->unit }}</td>
                                <td>{{ $harvest->harvest_date->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($harvest->price_per_unit, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($harvest->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-status-{{ str_replace('_', '', $harvest->status) }}">
                                        {{ ucfirst($harvest->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('harvest.show', $harvest) }}" class="btn btn-info btn-sm">Lihat</a>
                                    @if($harvest->status === 'ready')
                                        <a href="{{ route('harvest.edit', $harvest) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('harvest.destroy', $harvest) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                                        </form>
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
