@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Kasir</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-outline-primary">Tambah Pelanggan</a>
    </div>
<div class="page-content">
    <div class="card">
        <div class="card-body">
            <form class="row g-2 mb-3" method="GET">
                <div class="col-md-8">
                    <input class="form-control" name="q" placeholder="Cari pelanggan (nama/telepon)" value="{{ $q }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-primary">Cari</button>
                    <a class="btn btn-outline-secondary" href="{{ route('cashier.index') }}">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $c)
                            <tr>
                                <td>{{ $c->name }}</td>
                                <td>{{ $c->phone }}</td>
                                <td>{{ $c->address }}</td>
                                <td>
                                    <a class="btn btn-sm btn-primary" href="{{ route('orders.create', ['customer_id' => $c->id]) }}">Order Baru</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada hasil</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


