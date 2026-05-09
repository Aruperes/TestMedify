<!DOCTYPE html>
<html>
<head>
    <title>Export PDF Kategori</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-style: italic; font-size: 10px; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">LAPORAN DATA KATEGORI ITEM</h2>

    <p><strong>Nama Kategori :</strong> {{ $kategori->nama }}</p>
    <p><strong>Kode Kategori :</strong> {{ $kategori->kode }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Supplier</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategori->masterItems as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->supplier }}</td>
                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ $tanggalCetak }}
    </div>
</body>
</html>