@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between mb-2">
                <a href="{{ route('billings.index') }}" class="btn btn-secondary">Kembali ke Billing</a>
                <a href="{{ route('billings.pdf', $billing) }}" class="btn btn-outline-danger">Download Invoice PDF</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Invoice: {{ $billing->no_invoice }}</span>
                    <span class="badge {{ $billing->status_bayar == 'Lunas' ? 'bg-success' : 'bg-danger' }}">{{ $billing->status_bayar }}</span>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-3">
                        <tr><th width="160">No. Registrasi</th><td>: {{ $billing->kunjungan->no_registrasi }}</td></tr>
                        <tr><th>Pasien</th><td>: {{ $billing->kunjungan->pasien->no_rm }} - {{ $billing->kunjungan->pasien->nama }}</td></tr>
                        <tr><th>Poli / Dokter</th><td>: {{ $billing->kunjungan->poli->nama ?? '-' }} / {{ $billing->kunjungan->dokter->nama ?? '-' }}</td></tr>
                        <tr><th>Tanggal Kunjungan</th><td>: {{ $billing->kunjungan->tanggal_kunjungan }}</td></tr>
                    </table>

                    <h6>Rincian Biaya</h6>
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Keterangan</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Jasa Dokter & Tindakan</td>
                                <td class="text-end">1</td>
                                <td class="text-end">Rp {{ number_format($billing->total_jasa, 0, ',', '.') }}</td>
                            </tr>
                            @foreach($billing->kunjungan->resepItems as $resep)
                                <tr>
                                    <td>Obat: {{ $resep->masterItem->nama ?? '-' }} ({{ $resep->aturan_pakai ?: '-' }})</td>
                                    <td class="text-end">{{ $resep->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($resep->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">Total Tagihan</th>
                                <th class="text-end">Rp {{ number_format($billing->total_tagihan, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    @if($billing->status_bayar !== 'Lunas')
                        <form method="POST" action="{{ route('billings.pay', $billing) }}" class="row g-2 align-items-end mt-3">
                            @csrf
                            <div class="col-md-5">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="metode_bayar" class="form-select" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="BPJS">BPJS</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-success">Konfirmasi Bayar Lunas</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-success mb-0 mt-3">
                            Lunas via <strong>{{ $billing->metode_bayar }}</strong> pada {{ $billing->tanggal_bayar }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
