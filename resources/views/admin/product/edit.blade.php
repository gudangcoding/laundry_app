@extends('layouts.app')

@section('content')
    <div class="page-heading">
        <h3>Edit Produk</h3>
    </div>
    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="form-select">
                                    <option value="">-</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Satuan</label>
                                    <input type="text" name="unit" class="form-control" value="{{ old('unit', $product->unit) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga Dasar</label>
                                    <input type="number" step="0.01" name="base_price" class="form-control" value="{{ old('base_price', $product->base_price) }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Harga per Cabang (opsional)</h6>
                            @foreach($branches as $branch)
                                @php
                                    $pivot = $product->branches->firstWhere('id', $branch->id)?->pivot;
                                @endphp
                                <div class="mb-2">
                                    <label class="form-label">{{ $branch->name }}</label>
                                    <input type="hidden" name="branch_prices[{{ $loop->index }}][branch_id]" value="{{ $branch->id }}">
                                    <input type="number" step="0.01" name="branch_prices[{{ $loop->index }}][price]" class="form-control" value="{{ old('branch_prices.'.$loop->index.'.price', $pivot->price ?? '') }}" placeholder="Gunakan harga dasar jika kosong">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button class="btn btn-primary" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


