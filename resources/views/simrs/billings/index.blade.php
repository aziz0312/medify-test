@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Data Billing / Kasir</h4>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <select name="status_bayar" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="Belum Lunas" @selected(request('status_bayar') == 'Belum Lunas')>Belum Lunas</option>
                        <option value="Lunas" @selected(request('status_bayar') == 'Lunas')>Lunas</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-secondary">Filter</button>
                    <a href="{{ route('billings.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>No. Reg</th>
                        <th>Pasien</th>
                        <th>Poli</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Metode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($billings as $b)
                        <tr>
                            <td>{{ $b->no_invoice }}</td>
                            <td>{{ $b->kunjungan->no_registrasi ?? '-' }}</td>
                            <td>{{ $b->kunjungan->pasien->nama ?? '-' }}</td>
                            <td>{{ $b->kunjungan->poli->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($b->total_tagihan, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $b->status_bayar == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $b->status_bayar }}
                                </span>
                            </td>
                            <td>{{ $b->metode_bayar ?? '-' }}</td>
                            <td>
                                <a href="{{ route('billings.show', $b) }}" class="btn btn-sm btn-primary">Detail / Bayar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data billing.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
