@extends('layout')

@section('title', 'Detail Distribusi')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-0">Detail Distribusi</h3>
        <small class="text-muted">Rincian pengiriman dan transaksi terkait</small>
    </div>
    <div>
        <a href="{{ route('distribution.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row gy-3">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1">{{ $distribution->harvest->product_type }}</h5>
                        <small class="text-muted">Petani: {{ $distribution->harvest->farmer->name }}</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-success">Rp {{ number_format($distribution->total_revenue, 0, ',', '.') }}</div>
                        <small class="text-muted">{{ $distribution->quantity_distributed }} {{ $distribution->harvest->unit }}</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Tanggal:</strong> {{ $distribution->distribution_date->format('d/m/Y H:i') }}</p>
                        <p class="mb-2"><strong>Dari:</strong> {{ $distribution->location_pickup }}</p>
                        <p class="mb-2"><strong>Ke:</strong> {{ $distribution->location_delivery }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Harga / Unit:</strong> Rp {{ number_format($distribution->price_per_unit, 0, ',', '.') }}</p>
                        <p class="mb-2"><strong>Status:</strong>
                            @php
                                $s = $distribution->status;
                                $cls = match($s) {
                                    'pending' => 'badge bg-secondary',
                                    'in_transit' => 'badge bg-warning text-dark',
                                    'delivered' => 'badge bg-success',
                                    default => 'badge bg-info'
                                };
                            @endphp
                            <span class="{{ $cls }}">{{ ucfirst(str_replace('_',' ', $s)) }}</span>
                        </p>
                    </div>
                </div>

                <hr>
                <h6>Catatan</h6>
                <p class="small text-muted">{{ $distribution->notes ?? '-' }}</p>
            </div>
        </div>

        @if($distribution->transactions()->exists())
            <div class="mt-3">
                <h6 class="mb-2">Transaksi Terkait</h6>
                <div class="row g-3">
                    @foreach($distribution->transactions as $trans)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ ucfirst($trans->transaction_type) }}</strong>
                                            <div class="small text-muted">{{ $trans->payment_method }}</div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold">Rp {{ number_format($trans->amount,0,',','.') }}</div>
                                            <div class="small text-muted">{{ $trans->transaction_date->format('d/m/Y H:i') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="mb-2">Aksi</h6>
                @if(auth()->user()->isPengepul() && $distribution->collector_id === auth()->id())
                    <a href="{{ route('distribution.edit', $distribution) }}" class="btn btn-warning w-100 mb-2">Edit Status</a>
                @endif
                <a href="{{ route('distribution.index') }}" class="btn btn-secondary w-100">Kembali</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body small text-muted">
                <div><strong>Dibuat:</strong> {{ $distribution->created_at->format('d/m/Y H:i') }}</div>
                <div><strong>Diupdate:</strong> {{ $distribution->updated_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
