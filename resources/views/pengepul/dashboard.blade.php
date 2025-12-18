@extends('layout')

@section('title', 'Dashboard Pengepul')

@section('content')
<div class="mb-4">
    <h3>Dashboard Pengepul</h3>
    <p class="text-muted">Selamat datang!</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $distributions->count() }}</div>
            <div class="label">Total Distribusi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $distributions->where('status', 'pending')->count() }}</div>
            <div class="label">Menunggu</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $distributions->where('status', 'delivered')->count() }}</div>
            <div class="label">Terkirim</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $distributions->sum('quantity_distributed') ?? 0 }}</div>
            <div class="label">Total Kuantitas</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Distribusi Saya</span>
        <a href="{{ route('distribution.create') }}" class="btn btn-primary btn-sm">+ Buat Distribusi</a>
    </div>
    <div class="card-body">
        @if($distributions->isEmpty())
            <div class="alert alert-info">Anda belum membuat distribusi. <a href="{{ route('distribution.create') }}">Buat sekarang</a></div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr style="background-color: #f8f9fa;">
                            <th>Produk</th>
                            <th>Kuantitas</th>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distributions as $dist)
                            <tr>
                                <td>{{ $dist->harvest->product_type }}</td>
                                <td>{{ $dist->quantity_distributed }} {{ $dist->harvest->unit }}</td>
                                <td>{{ $dist->location_pickup }}</td>
                                <td>{{ $dist->location_delivery }}</td>
                                <td>{{ $dist->distribution_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge badge-status-{{ str_replace('_', '', $dist->status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $dist->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('distribution.show', $dist) }}" class="btn btn-info btn-sm">Lihat</a>
                                    <a href="{{ route('distribution.edit', $dist) }}" class="btn btn-warning btn-sm">Edit</a>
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
