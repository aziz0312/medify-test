<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $billing->no_invoice }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Invoice Tagihan Rumah Sakit ({{ $billing->no_invoice }})</h2>
    <table>
        <tr><th width="150">No. Registrasi</th><td>{{ $billing->kunjungan->no_registrasi }}</td></tr>
        <tr><th>Pasien</th><td>{{ $billing->kunjungan->pasien->no_rm }} - {{ $billing->kunjungan->pasien->nama }}</td></tr>
        <tr><th>Poli / Dokter</th><td>{{ $billing->kunjungan->poli->nama ?? '-' }} / {{ $billing->kunjungan->dokter->nama ?? '-' }}</td></tr>
        <tr><th>Status Pembayaran</th><td><strong>{{ $billing->status_bayar }}</strong> {{ $billing->metode_bayar ? '(' . $billing->metode_bayar . ')' : '' }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Jasa Dokter & Tindakan</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp {{ number_format($billing->total_jasa, 0, ',', '.') }}</td>
            </tr>
            @foreach($billing->kunjungan->resepItems as $resep)
                <tr>
                    <td>Obat: {{ $resep->masterItem->nama ?? '-' }} ({{ $resep->aturan_pakai ?: '-' }})</td>
                    <td class="text-right">{{ $resep->qty }}</td>
                    <td class="text-right">Rp {{ number_format($resep->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="text-right">Total Tagihan</th>
                <th class="text-right">Rp {{ number_format($billing->total_tagihan, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
