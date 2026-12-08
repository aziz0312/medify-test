@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Pasien</h4>
        <a href="{{ route('pasiens.create') }}" class="btn btn-primary">+ Daftar Pasien Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari No. RM, Nama, atau NIK..." value="{{ request('q') }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary">Cari</button>
                    <a href="{{ route('pasiens.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. RM</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>JK</th>
                        <th>Tgl Lahir</th>
                        <th>No. HP</th>
                        <th width="210">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasiens as $pasien)
                        <tr>
                            <td>{{ $pasien->no_rm }}</td>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->nik ?? '-' }}</td>
                            <td>{{ $pasien->jenis_kelamin }}</td>
                            <td>{{ $pasien->tanggal_lahir ?? '-' }}</td>
                            <td>{{ $pasien->no_hp ?? '-' }}</td>
                            <td>
                                <a href="{{ route('pasiens.show', $pasien) }}" class="btn btn-sm btn-primary">Detail</a>
                                <a href="{{ route('pasiens.edit', $pasien) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('pasiens.destroy', $pasien) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pasien ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data pasien.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
