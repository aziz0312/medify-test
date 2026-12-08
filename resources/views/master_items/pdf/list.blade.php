<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Master Items</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Daftar Master Items</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Harga Beli</th>
                <th>Laba (%)</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategoris->pluck('nama')->implode(', ') ?: '-' }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td class="text-right">{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $item->laba }}%</td>
                    <td class="text-right">{{ number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
                    <td>{{ $item->supplier }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
