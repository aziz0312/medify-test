@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('pasiens.index') }}" class="btn btn-secondary mb-2">Kembali ke Data Pasien</a>
    <div class="card mb-3">
        <div class="card-header">Profil Pasien: {{ $pasien->no_rm }}</div>
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr><th width="160">No. RM</th><td>: {{ $pasien->no_rm }}</td></tr>
                <tr><th>Nama</th><td>: {{ $pasien->nama }}</td></tr>
                <tr><th>NIK</th><td>: {{ $pasien->nik ?? '-' }}</td></tr>
                <tr><th>Jenis Kelamin</th><td>: {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><th>Tanggal Lahir</th><td>: {{ $pasien->tanggal_lahir ?? '-' }}</td></tr>
                <tr><th>No. HP</th><td>: {{ $pasien->no_hp ?? '-' }}</td></tr>
                <tr><th>Alamat</th><td>: {{ $pasien->alamat ?? '-' }}</td></tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Riwayat Kunjungan</span>
            <a href="{{ route('kunjungans.create', ['pasien_id' => $pasien->id]) }}" class="btn btn-sm btn-primary">+ Daftarkan Kunjungan</a>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No. Reg</th>
                        <th>Tanggal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Status</th>
                        <th>Tagihan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasien->kunjungans as $k)
                        <tr>
                            <td>{{ $k->no_registrasi }}</td>
                            <td>{{ $k->tanggal_kunjungan }}</td>
                            <td>{{ $k->poli->nama ?? '-' }}</td>
                            <td>{{ $k->dokter->nama ?? '-' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $k->status }}</span></td>
                            <td>{{ $k->billing ? 'Rp ' . number_format($k->billing->total_tagihan, 0, ',', '.') . ' (' . $k->billing->status_bayar . ')' : '-' }}</td>
                            <td><a href="{{ route('kunjungans.show', $k) }}" class="btn btn-sm btn-primary">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada riwayat kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
