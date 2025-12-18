@extends('layout')

@section('title', 'Hasil Panen')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h3>Hasil Panen</h3>
    @if(auth()->user()->isPetani())
        <a href="{{ route('harvest.create') }}" class="btn btn-primary">+ Tambah Hasil Panen</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        @if($harvests->isEmpty())
            <div class="alert alert-info">Tidak ada data hasil panen</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th>Petani</th>
                            <th>Jenis Produk</th>
                            <th>Jumlah</th>
                            <th>Unit</th>
                            <th>Tanggal Panen</th>
                            <th>Lokasi</th>
                            <th>Harga/Unit</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($harvests as $harvest)
                            <tr>
                                <td>{{ $harvest->farmer->name }}</td>
                                <td>{{ $harvest->product_type }}</td>
                                <td>{{ $harvest->quantity }}</td>
                                <td>{{ $harvest->unit }}</td>
                                <td>{{ $harvest->harvest_date->format('d/m/Y') }}</td>
                                <td>{{ $harvest->location }}</td>
                                <td>Rp {{ number_format($harvest->price_per_unit, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($harvest->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-status-{{ str_replace('_', '', $harvest->status) }}">
                                        {{ ucfirst($harvest->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('harvest.show', $harvest) }}" class="btn btn-info btn-sm">Lihat</a>
                                    @if(auth()->user()->isPetani() && $harvest->farmer_id === auth()->id() && $harvest->status === 'ready')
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
