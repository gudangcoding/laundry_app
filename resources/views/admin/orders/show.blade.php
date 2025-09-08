@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Detail Order</h3>
</div>
<div class="page-content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">No. Order: {{ $order->order_number }}</div>
                        <div class="text-muted small">{{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a class="btn btn-outline-secondary" href="{{ route('orders.print', $order) }}" target="_blank">Print</a>
                        <form method="POST" action="{{ route('orders.quickPay', $order) }}">
                            @csrf
                            <button class="btn btn-success">Mark Paid</button>
                        </form>
                        <form method="POST" action="{{ route('orders.status.update', $order) }}" class="d-flex gap-2">
                        @csrf
                        <select name="status" class="form-select">
                            @foreach(['pending'=>'Pending','processing'=>'Processing','ready'=>'Siap','delivered'=>'Terkirim','cancelled'=>'Batal'] as $val=>$label)
                                <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary">Update</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Pelanggan:</strong> {{ $order->customer?->name }} ({{ $order->customer?->phone }})</div>
                    <div class="mb-2"><strong>Tipe Layanan:</strong> {{ $order->service_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop Off' }}</div>
                    @if($order->pickup_at)
                        <div class="mb-2"><strong>Jadwal Jemput:</strong> {{ $order->pickup_at->format('d M Y H:i') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product?->name }}</td>
                                        <td>{{ $item->quantity }} {{ $item->product?->unit }}</td>
                                        <td>Rp {{ number_format($item->unit_price,0,',','.') }}</td>
                                        <td>Rp {{ number_format($item->total_price,0,',','.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end">
                        <div style="min-width: 260px">
                            <div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal,0,',','.') }}</span></div>
                            <div class="d-flex justify-content-between"><span>Total</span><span class="fw-bold">Rp {{ number_format($order->total,0,',','.') }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>Nominal</th>
                                    <th>Ref</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->payments as $pay)
                                    <tr>
                                        <td>{{ $pay->paid_at?->format('d M Y H:i') }}</td>
                                        <td>{{ ucfirst($pay->method) }}</td>
                                        <td>Rp {{ number_format($pay->amount,0,',','.') }}</td>
                                        <td>{{ $pay->reference }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center">Belum ada pembayaran</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <form method="POST" action="{{ route('orders.payments.store', $order) }}" class="mt-3">
                        @csrf
                        <div class="row g-2">
                            <div class="col-4">
                                <select name="method" class="form-select">
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <input type="number" step="0.01" name="amount" class="form-control" placeholder="Nominal" required>
                            </div>
                            <div class="col-3">
                                <input type="text" name="reference" class="form-control" placeholder="Ref">
                            </div>
                        </div>
                        <div class="mt-2">
                            <button class="btn btn-primary w-100">Tambah Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Penugasan Kurir</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.assign', $order) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Driver</label>
                            <select name="assigned_driver_id" class="form-select">
                                <option value="">-</option>
                                @foreach($drivers as $d)
                                    <option value="{{ $d->id }}" {{ $order->assigned_driver_id == $d->id ? 'selected' : '' }}>{{ $d->name }} ({{ $d->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Jadwal Penjemputan</label>
                            <input type="datetime-local" name="scheduled_pickup_at" class="form-control" value="{{ optional($order->scheduled_pickup_at)->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Jadwal Pengantaran</label>
                            <input type="datetime-local" name="scheduled_delivery_at" class="form-control" value="{{ optional($order->scheduled_delivery_at)->format('Y-m-d\TH:i') }}">
                        </div>
                        <button class="btn btn-outline-primary w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


