<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekam Medis - {{ $kunjungan->no_registrasi }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Rekam Medis Pasien ({{ $kunjungan->no_registrasi }})</h2>
    <table>
        <tr><th width="150">No. RM / Pasien</th><td>{{ $kunjungan->pasien->no_rm }} - {{ $kunjungan->pasien->nama }}</td></tr>
        <tr><th>Tanggal Kunjungan</th><td>{{ $kunjungan->tanggal_kunjungan }}</td></tr>
        <tr><th>Poli / Dokter</th><td>{{ $kunjungan->poli->nama ?? '-' }} / {{ $kunjungan->dokter->nama ?? '-' }}</td></tr>
        <tr><th>Keluhan</th><td>{{ $kunjungan->keluhan ?: '-' }}</td></tr>
        <tr><th>Diagnosa</th><td>{{ $kunjungan->diagnosa ?: '-' }}</td></tr>
        <tr><th>Tindakan</th><td>{{ $kunjungan->tindakan ?: '-' }}</td></tr>
        <tr><th>Status</th><td>{{ $kunjungan->status }}</td></tr>
    </table>

    <h4>Resep Obat</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat / Item</th>
                <th>Qty</th>
                <th>Aturan Pakai</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungan->resepItems as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->masterItem->nama ?? '-' }}</td>
                    <td>{{ $r->qty }}</td>
                    <td>{{ $r->aturan_pakai ?: '-' }}</td>
                    <td>Rp {{ number_format($r->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada resep obat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
