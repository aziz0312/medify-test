@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Kunjungan & Rekam Medis</h4>
        <a href="{{ route('kunjungans.create') }}" class="btn btn-primary">+ Daftarkan Kunjungan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari No. Reg, No. RM, atau Nama Pasien..." value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" @selected(request('status') == 'Menunggu')>Menunggu</option>
                        <option value="Diperiksa" @selected(request('status') == 'Diperiksa')>Diperiksa</option>
                        <option value="Selesai" @selected(request('status') == 'Selesai')>Selesai</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary">Filter</button>
                    <a href="{{ route('kunjungans.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Reg</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Status</th>
                        <th>Billing</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjungans as $k)
                        <tr>
                            <td>{{ $k->no_registrasi }}</td>
                            <td>{{ $k->tanggal_kunjungan }}</td>
                            <td>{{ $k->pasien->no_rm ?? '' }} - {{ $k->pasien->nama ?? '-' }}</td>
                            <td>{{ $k->poli->nama ?? '-' }}</td>
                            <td>{{ $k->dokter->nama ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $k->status == 'Selesai' ? 'bg-success' : ($k->status == 'Diperiksa' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $k->status }}
                                </span>
                            </td>
                            <td>
                                @if($k->billing)
                                    <a href="{{ route('billings.show', $k->billing) }}" class="badge text-decoration-none {{ $k->billing->status_bayar == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $k->billing->no_invoice }} ({{ $k->billing->status_bayar }})
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('kunjungans.show', $k) }}" class="btn btn-sm btn-primary">Periksa</a>
                                <form action="{{ route('kunjungans.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kunjungan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
