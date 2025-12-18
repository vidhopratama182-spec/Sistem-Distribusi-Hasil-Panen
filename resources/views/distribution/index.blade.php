@extends('layout')

@section('title', 'Distribusi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Distribusi Hasil Panen</h3>
        <small class="text-muted">Kelola pengiriman hasil panen dari petani ke pengepul</small>
    </div>
    @if(auth()->user()->isPengepul())
        <a href="{{ route('distribution.create') }}" class="btn btn-success btn-lg">+ Buat Distribusi</a>
    @endif
</div>

@if($distributions->isEmpty())
    <div class="alert alert-info">Tidak ada data distribusi</div>
@else
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        @foreach($distributions as $dist)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="card-title mb-1">{{ $dist->harvest->product_type }}</h5>
                                <small class="text-muted">{{ $dist->quantity_distributed }} {{ $dist->harvest->unit }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">Rp {{ number_format($dist->total_revenue, 0, ',', '.') }}</div>
                                <small class="text-muted">Rp {{ number_format($dist->price_per_unit, 0, ',', '.') }}/unit</small>
                            </div>
                        </div>

                        <p class="mb-2 text-muted small">
                            <strong>Pengepul:</strong> {{ $dist->collector->name }}<br>
                            <strong>Dari:</strong> {{ $dist->location_pickup }} → <strong>Ke:</strong> {{ $dist->location_delivery }}
                        </p>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <div>
                                @php
                                    $status = $dist->status;
                                    $statusClass = match($status) {
                                        'pending' => 'bg-secondary',
                                        'in_transit' => 'bg-warning text-dark',
                                        'delivered' => 'bg-success',
                                        default => 'bg-info'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} px-3 py-2">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </div>

                            <div class="btn-group">
                                <a href="{{ route('distribution.show', $dist) }}" class="btn btn-outline-primary btn-sm">Lihat</a>
                                @if(auth()->user()->isPengepul() && $dist->collector_id === auth()->id())
                                    <a href="{{ route('distribution.edit', $dist) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
