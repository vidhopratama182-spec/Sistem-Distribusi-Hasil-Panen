@extends('layout')

@section('title', 'Detail Hasil Panen')

@section('content')
<div class="mb-4">
    <h3>Detail Hasil Panen</h3>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 30%;">Petani</th>
                        <td>{{ $harvest->farmer->name }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Produk</th>
                        <td>{{ $harvest->product_type }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $harvest->quantity }} {{ $harvest->unit }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Panen</th>
                        <td>{{ $harvest->harvest_date->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $harvest->location }}</td>
                    </tr>
                    <tr>
                        <th>Harga per Unit</th>
                        <td>Rp {{ number_format($harvest->price_per_unit, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Harga</th>
                        <td><strong>Rp {{ number_format($harvest->total_price, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge badge-status-{{ str_replace('_', '', $harvest->status) }} fs-6">
                                {{ ucfirst($harvest->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $harvest->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($harvest->distributions()->exists())
            <div class="card mt-3">
                <div class="card-header">Distribusi Terkait</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Pengepul</th>
                                    <th>Kuantitas</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($harvest->distributions as $dist)
                                    <tr>
                                        <td>{{ $dist->collector->name }}</td>
                                        <td>{{ $dist->quantity_distributed }}</td>
                                        <td>{{ $dist->distribution_date->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge badge-status-{{ str_replace('_', '', $dist->status) }}">
                                                {{ ucfirst(str_replace('_', ' ', $dist->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Aksi</div>
            <div class="card-body">
                @if(auth()->user()->isPetani() && $harvest->farmer_id === auth()->id() && $harvest->status === 'ready')
                    <a href="{{ route('harvest.edit', $harvest) }}" class="btn btn-warning w-100 mb-2">Edit</a>
                    <form method="POST" action="{{ route('harvest.destroy', $harvest) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                @else
                    <p class="text-muted text-center">Tidak ada aksi tersedia</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Informasi</div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Dibuat:</strong> {{ $harvest->created_at->format('d/m/Y H:i') }}<br>
                    <strong>Diupdate:</strong> {{ $harvest->updated_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('harvest.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
