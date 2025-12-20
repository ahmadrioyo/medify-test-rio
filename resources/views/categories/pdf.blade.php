<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kategori</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 12px; color: #555; text-align: right; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Data Kategori: {{ $category->nama }}</h2>
    <p><strong>Kode Kategori:</strong> {{ $category->kode }}</p>

    <h4>List Item Terkait:</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Harga Beli</th>
                <th>Harga Jual (Est)</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td>
                    {{-- Hitung manual karena PDF tidak baca JS --}}
                    Rp {{ number_format($item->harga_beli + ($item->harga_beli * $item->laba / 100), 0, ',', '.') }}
                </td>
                <td>{{ $item->stok ?? 0 }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center">Tidak ada item dalam kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d F Y H:i:s') }}
    </div>

</body>
</html>