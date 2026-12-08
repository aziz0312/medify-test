@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <a href="{{ route('kunjungans.index') }}" class="btn btn-secondary">Kembali ke Daftar Kunjungan</a>
        <div>
            <a href="{{ route('kunjungans.pdf', $kunjungan) }}" class="btn btn-outline-danger">Download Rekam Medis PDF</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">Informasi Kunjungan: {{ $kunjungan->no_registrasi }}</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-3">
                        <tr><th width="130">Pasien</th><td>: {{ $kunjungan->pasien->no_rm }} - {{ $kunjungan->pasien->nama }}</td></tr>
                        <tr><th>Poli</th><td>: {{ $kunjungan->poli->nama ?? '-' }}</td></tr>
                        <tr><th>Dokter</th><td>: {{ $kunjungan->dokter->nama ?? '-' }}</td></tr>
                        <tr><th>Tanggal</th><td>: {{ $kunjungan->tanggal_kunjungan }}</td></tr>
                    </table>

                    <form method="POST" action="{{ route('kunjungans.rekam_medis', $kunjungan) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Keluhan</label>
                            <textarea name="keluhan" class="form-control" rows="2">{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Diagnosa</label>
                            <textarea name="diagnosa" class="form-control" rows="2">{{ old('diagnosa', $kunjungan->diagnosa) }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Tindakan</label>
                            <textarea name="tindakan" class="form-control" rows="2">{{ old('tindakan', $kunjungan->tindakan) }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Biaya Jasa Dokter/Tindakan (Rp)</label>
                                <input type="number" name="biaya_jasa" class="form-control" required min="0" value="{{ old('biaya_jasa', $kunjungan->biaya_jasa) }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Menunggu" @selected($kunjungan->status == 'Menunggu')>Menunggu</option>
                                    <option value="Diperiksa" @selected($kunjungan->status == 'Diperiksa')>Diperiksa</option>
                                    <option value="Selesai" @selected($kunjungan->status == 'Selesai')>Selesai</option>
                                </select>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-2">Simpan Rekam Medis</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card mb-3">
                <div class="card-header">Resep Obat / Farmasi (Master Items)</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('kunjungans.resep.add', $kunjungan) }}" class="row g-2 mb-3">
                        @csrf
                        <div class="col-md-6">
                            <select name="master_item_id" class="form-select" required>
                                <option value="">-- Pilih Obat / Item --</option>
                                @foreach($items as $item)
                                    @php $hargaJual = round($item->harga_beli + $item->harga_beli * $item->laba / 100); @endphp
                                    <option value="{{ $item->id }}">
                                        {{ $item->kode }} - {{ $item->nama }} (Rp {{ number_format($hargaJual, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="qty" class="form-control" value="1" min="1" required placeholder="Qty">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="aturan_pakai" class="form-control" placeholder="Aturan (3x1)">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-sm btn-success">+ Tambah ke Resep</button>
                        </div>
                    </form>

                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Aturan</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalObat = 0; @endphp
                            @forelse($kunjungan->resepItems as $resep)
                                @php $totalObat += $resep->subtotal; @endphp
                                <tr>
                                    <td>{{ $resep->masterItem->nama ?? '-' }}</td>
                                    <td>{{ $resep->qty }}</td>
                                    <td>{{ $resep->aturan_pakai ?? '-' }}</td>
                                    <td>Rp {{ number_format($resep->subtotal, 0, ',', '.') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('kunjungans.resep.delete', [$kunjungan, $resep]) }}" onsubmit="return confirm('Hapus item resep?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">&times;</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada resep obat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Ringkasan Billing</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-2">
                        <tr><th>Biaya Jasa</th><td class="text-end">Rp {{ number_format($kunjungan->biaya_jasa, 0, ',', '.') }}</td></tr>
                        <tr><th>Total Obat</th><td class="text-end">Rp {{ number_format($totalObat, 0, ',', '.') }}</td></tr>
                        <tr class="border-top"><th>Total Tagihan</th><th class="text-end">Rp {{ number_format($kunjungan->biaya_jasa + $totalObat, 0, ',', '.') }}</th></tr>
                    </table>

                    <form method="POST" action="{{ route('billings.generate', $kunjungan) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-warning">
                            {{ $kunjungan->billing ? 'Update Invoice Billing' : 'Buat Invoice Billing' }}
                        </button>
                    </form>

                    @if($kunjungan->billing)
                        <a href="{{ route('billings.show', $kunjungan->billing) }}" class="btn btn-primary">
                            Lihat Invoice ({{ $kunjungan->billing->no_invoice }} - {{ $kunjungan->billing->status_bayar }})
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
