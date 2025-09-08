@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Buat Order</h3>
</div>
<div class="page-content">
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Produk</h5>
                    <input type="text" id="product-search" class="form-control" style="max-width: 240px" placeholder="Cari produk...">
                </div>
                <div class="card-body">
                    <div id="product-list" class="row g-3">
                        @foreach($products as $product)
                            @php
                                $bp = optional($product->branches->first())->pivot->price;
                                $price = $bp ?? $product->base_price;
                            @endphp
                            <div class="col-md-6 product-card" data-name="{{ strtolower($product->name) }}" data-category="{{ strtolower($product->category?->name ?? '') }}">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="mb-1">{{ $product->name }}</h6>
                                        <div class="text-muted small mb-2">{{ $product->category?->name ?? '-' }} • {{ $product->unit }}</div>
                                        <div class="fw-bold mb-3">Rp {{ number_format($price,0,',','.') }}</div>
                                        <div class="mt-auto">
                                            <div class="input-group">
                                                <input type="number" class="form-control qty-input" min="0.001" step="0.001" value="1">
                                                <button class="btn btn-primary add-to-cart" data-product='{"id":{{ $product->id }},"name":"{{ e($product->name) }}","unit":"{{ e($product->unit) }}","price":{{ $price }}}'>Tambah</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            </div>
        <div class="col-12 col-lg-5">
            <form method="POST" action="{{ route('orders.store') }}" id="order-form">
                @csrf
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Detail Order</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Cabang</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->branch?->name ?? 'Tidak ada cabang' }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pelanggan</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ (isset($selectedCustomerId) && $selectedCustomerId == $c->id) ? 'selected' : '' }}>{{ $c->name }} - {{ $c->phone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Layanan</label>
                            <select name="service_type" class="form-select" required>
                                <option value="pickup_delivery">Antar Jemput</option>
                                <option value="drop_off">Drop Off</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal Jemput</label>
                            <input type="datetime-local" name="pickup_at" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Keranjang</h5>
                        <button type="button" class="btn btn-outline-danger btn-sm" id="clear-cart">Kosongkan</button>
                    </div>
                    <div class="card-body">
                        <div id="cart-list"></div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Subtotal</span>
                            <span class="fw-bold" id="subtotal">Rp 0</span>
                        </div>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buat Order</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSearch = document.getElementById('product-search');
    const productCards = document.querySelectorAll('.product-card');
    const cartList = document.getElementById('cart-list');
    const subtotalEl = document.getElementById('subtotal');
    const clearBtn = document.getElementById('clear-cart');

    function formatRupiah(n){
        return 'Rp ' + (Math.round(n)).toLocaleString('id-ID');
    }

    function recalcSubtotal(){
        let subtotal = 0;
        document.querySelectorAll('.cart-item').forEach(row => {
            const qty = parseFloat(row.querySelector('.cart-qty').value || '0');
            const price = parseFloat(row.dataset.price);
            const line = qty * price;
            row.querySelector('.cart-line-total').textContent = formatRupiah(line);
            subtotal += line;
        });
        subtotalEl.textContent = formatRupiah(subtotal);
    }

    function syncInputs(){
        // remove previous inputs
        document.querySelectorAll('input[name^="items["]').forEach(el => el.remove());
        const form = document.getElementById('order-form');
        let idx = 0;
        document.querySelectorAll('.cart-item').forEach(row => {
            const productId = row.dataset.productId;
            const qty = row.querySelector('.cart-qty').value;
            form.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${idx}][product_id]" value="${productId}">`);
            form.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${idx}][quantity]" value="${qty}">`);
            idx++;
        });
    }

    productSearch.addEventListener('input', function(){
        const q = this.value.trim().toLowerCase();
        productCards.forEach(card => {
            const name = card.dataset.name;
            const cat = card.dataset.category;
            const match = name.includes(q) || cat.includes(q);
            card.style.display = match ? '' : 'none';
        });
    });

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(){
            const product = JSON.parse(this.dataset.product);
            const qtyInput = this.closest('.input-group').querySelector('.qty-input');
            const qty = parseFloat(qtyInput.value || '1');
            const existing = cartList.querySelector(`.cart-item[data-product-id="${product.id}"]`);
            if (existing) {
                const input = existing.querySelector('.cart-qty');
                input.value = (parseFloat(input.value || '0') + qty).toFixed(3);
            } else {
                const row = document.createElement('div');
                row.className = 'cart-item d-flex align-items-center mb-2';
                row.dataset.productId = product.id;
                row.dataset.price = product.price;
                row.innerHTML = `
                    <div class="flex-fill">
                        <div class="fw-semibold">${product.name}</div>
                        <div class="text-muted small">${product.unit}</div>
                    </div>
                    <div class="me-2" style="width: 120px">
                        <input type="number" class="form-control form-control-sm cart-qty" min="0.001" step="0.001" value="${qty.toFixed(3)}">
                    </div>
                    <div class="me-2 cart-line-total" style="width: 120px">${formatRupiah(product.price * qty)}</div>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item">Hapus</button>
                `;
                cartList.appendChild(row);
                row.querySelector('.cart-qty').addEventListener('input', ()=>{recalcSubtotal(); syncInputs();});
                row.querySelector('.remove-item').addEventListener('click', ()=>{ row.remove(); recalcSubtotal(); syncInputs();});
            }
            recalcSubtotal();
            syncInputs();
        });
    });

    clearBtn.addEventListener('click', function(){
        cartList.innerHTML = '';
        recalcSubtotal();
        syncInputs();
    });
});
</script>
@endpush


