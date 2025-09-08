@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Order</h3>
</div>
<div class="page-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar Order</h5>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Buat Order</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Pelanggan</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer?->name }}</td>
                                <td>{{ $order->service_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop Off' }}</td>
                                <td>
                                    @php
                                        $badge = [
                                            'pending' => 'bg-warning',
                                            'processing' => 'bg-info',
                                            'ready' => 'bg-primary',
                                            'delivered' => 'bg-success',
                                            'cancelled' => 'bg-secondary',
                                        ][$order->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $orders->links('components.pagination') }}
        </div>
    </div>
</div>
@endsection


