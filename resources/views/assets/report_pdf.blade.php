<style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .header { text-align: center; margin-bottom: 30px; }
</style>

<div class="header">
    <h2>LAPORAN INVENTARIS ASET LABORATORIUM</h2>
    <p>Tanggal Cetak: {{ date('d M Y') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($assets as $asset)
        <tr>
            <td>{{ $asset->asset_code }}</td>
            <td>{{ $asset->name }}</td>
            <td>{{ $asset->category->name }}</td>
            <td>{{ $asset->room->room_name }}</td>
            <td>{{ $asset->quantity }}</td>
            <td>{{ ucfirst($asset->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>