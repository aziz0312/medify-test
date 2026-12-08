@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Poli</h4>
        <a href="{{ route('polis.create') }}" class="btn btn-primary">+ Tambah Poli</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari kode atau nama poli..." value="{{ request('q') }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary">Cari</button>
                    <a href="{{ route('polis.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Poli</th>
                        <th>Jumlah Dokter</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($polis as $poli)
                        <tr>
                            <td>{{ $poli->kode }}</td>
                            <td>{{ $poli->nama }}</td>
                            <td>{{ $poli->dokters_count }}</td>
                            <td>
                                <a href="{{ route('polis.edit', $poli) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('polis.destroy', $poli) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus poli ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data poli.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
