@extends('layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h3>Dashboard Admin</h3>
    <p class="text-muted">Selamat datang!</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $users->count() }}</div>
            <div class="label">Total Pengguna</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $users->where('role', 'petani')->count() }}</div>
            <div class="label">Petani</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $users->where('role', 'pengepul')->count() }}</div>
            <div class="label">Pengepul</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="number">{{ $harvests->count() }}</div>
            <div class="label">Total Hasil Panen</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Daftar Pengguna</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users->take(5) as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($user->role) }}</span></td>
                                    <td><span class="badge bg-success">{{ ucfirst($user->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Status Hasil Panen</div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <span class="badge badge-status-ready">{{ $harvests->where('status', 'ready')->count() }}</span>
                        Siap Diambil
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-status-distributed">{{ $harvests->where('status', 'distributed')->count() }}</span>
                        Sudah Didistribusi
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-status-sold">{{ $harvests->where('status', 'sold')->count() }}</span>
                        Terjual
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
