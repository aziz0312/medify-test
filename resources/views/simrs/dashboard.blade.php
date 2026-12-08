@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Dashboard SIMRS</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Pasien</div>
                    <h3 class="mb-0">{{ $totalPasien }}</h3>
                    <a href="{{ route('pasiens.index') }}" class="small">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Poli</div>
                    <h3 class="mb-0">{{ $totalPoli }}</h3>
                    <a href="{{ route('polis.index') }}" class="small">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Dokter</div>
                    <h3 class="mb-0">{{ $totalDokter }}</h3>
                    <a href="{{ route('dokters.index') }}" class="small">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Kunjungan</div>
                    <h3 class="mb-0">{{ $totalKunjungan }}</h3>
                    <a href="{{ route('kunjungans.index') }}" class="small">Lihat</a>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Belum Lunas</div>
                    <h3 class="mb-0 text-danger">{{ $billingBelumLunas }}</h3>
                    <a href="{{ route('billings.index') }}" class="small">Kasir</a>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small">Master Items</div>
                    <h3 class="mb-0">{{ $totalMasterItem }}</h3>
                    <a href="{{ url('/master-items') }}" class="small">Farmasi</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Kunjungan Terbaru</span>
            <a href="{{ route('kunjungans.create') }}" class="btn btn-sm btn-primary">+ Pendaftaran Kunjungan</a>
        </div>
        <div class="card-body">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No. Reg</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjunganTerbaru as $k)
                        <tr>
                            <td>{{ $k->no_registrasi }}</td>
                            <td>{{ $k->tanggal_kunjungan }}</td>
                            <td>{{ $k->pasien->nama ?? '-' }}</td>
                            <td>{{ $k->poli->nama ?? '-' }}</td>
                            <td>{{ $k->dokter->nama ?? '-' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $k->status }}</span></td>
                            <td><a href="{{ route('kunjungans.show', $k) }}" class="btn btn-sm btn-primary">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
