<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Master Item - {{ $data->kode }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; }
        h2 { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { width: 180px; background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Detail Master Item</h2>
    <table>
        <tr>
            <th>Kode</th>
            <td>{{ $data->kode }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $data->nama }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $data->kategoris->pluck('nama')->implode(', ') ?: '-' }}</td>
        </tr>
        <tr>
            <th>Jenis</th>
            <td>{{ $data->jenis }}</td>
        </tr>
        <tr>
            <th>Harga Beli</th>
            <td>Rp {{ number_format($data->harga_beli, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Laba</th>
            <td>{{ $data->laba }}%</td>
        </tr>
        <tr>
            <th>Harga Jual</th>
            <td>Rp {{ number_format(round($data->harga_beli + $data->harga_beli * $data->laba / 100), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Supplier</th>
            <td>{{ $data->supplier }}</td>
        </tr>
    </table>
</body>
</html>
