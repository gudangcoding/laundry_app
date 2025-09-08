@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Driver</h3>
</div>
<div class="page-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar Driver</h5>
            <a href="{{ route('drivers.create') }}" class="btn btn-primary">Tambah</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $d)
                            <tr>
                                <td>{{ $d->name }}</td>
                                <td>{{ $d->phone }}</td>
                                <td><span class="badge {{ $d->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <a href="{{ route('drivers.edit', $d) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('drivers.destroy', $d) }}" style="display:inline-block" onsubmit="return confirm('Hapus driver?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $drivers->links('components.pagination') }}
        </div>
    </div>
</div>
@endsection


