<h1>Kategori: {{ $category->nama }} {{ $category->kode }}</h1>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>Nama Item</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($category->item as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->harga_beli }}</td>
            </tr>
        @endforeach
    </tbody>
    <footer style="position: fixed; bottom: 0;">
        Dicetak pada {{ date('d-m-Y H:i:s') }}
    </footer>
</table>