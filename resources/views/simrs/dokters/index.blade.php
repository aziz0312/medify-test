@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Dokter</h4>
        <a href="{{ route('dokters.create') }}" class="btn btn-primary">+ Tambah Dokter</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari kode, nama, atau spesialis..." value="{{ request('q') }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary">Cari</button>
                    <a href="{{ route('dokters.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th>Poli</th>
                        <th>No. HP</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokters as $dokter)
                        <tr>
                            <td>{{ $dokter->kode }}</td>
                            <td>{{ $dokter->nama }}</td>
                            <td>{{ $dokter->spesialis }}</td>
                            <td>{{ $dokter->poli->nama ?? '-' }}</td>
                            <td>{{ $dokter->no_hp ?? '-' }}</td>
                            <td>
                                <a href="{{ route('dokters.edit', $dokter) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('dokters.destroy', $dokter) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokter ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
