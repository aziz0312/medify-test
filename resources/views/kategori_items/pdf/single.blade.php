<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kategori - {{ $data->kode }}</title>
    <style>
        @page { margin: 24px 28px 48px 28px; }
        body { font-family: sans-serif; font-size: 12px; color: #111; }
        h2 { margin: 0 0 12px 0; }
        .meta { margin-bottom: 14px; }
        .meta td { padding: 3px 6px 3px 0; border: none; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.items th, table.items td { border: 1px solid #333; padding: 6px; text-align: left; }
        table.items th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        footer {
            position: fixed;
            bottom: -28px;
            left: 0;
            right: 0;
            height: 24px;
            font-size: 10px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    <h2>Detail Kategori Items</h2>

    <table class="meta">
        <tr>
            <td><strong>Kode Kategori</strong></td>
            <td>: {{ $data->kode }}</td>
        </tr>
        <tr>
            <td><strong>Nama Kategori</strong></td>
            <td>: {{ $data->nama }}</td>
        </tr>
    </table>

    <h4>Daftar Master Items</h4>
    <table class="items">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Supplier</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Laba (%)</th>
                <th class="text-right">Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->masterItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td class="text-right">{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $item->laba }}%</td>
                    <td class="text-right">{{ number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada item pada kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
    </footer>
</body>
</html>
