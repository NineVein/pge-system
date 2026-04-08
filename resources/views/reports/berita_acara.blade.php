<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara Stok Opname</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #006E51; margin-bottom: 20px; padding-bottom: 10px; }
        .title { color: #006E51; font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .match { color: green; font-weight: bold; }
        .mismatch { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2 class="title">PERTAMINA GEOTHERMAL ENERGY</h2>
        <p>BERITA ACARA STOK OPNAME GUDANG</p>
    </div>

    <p><b>ID Opname:</b> OP-{{ str_pad($stockOpname->id, 4, '0', STR_PAD_LEFT) }}</p>
    <p><b>Tanggal Dilaksanakan:</b> {{ \Carbon\Carbon::parse($stockOpname->period_start)->format('d F Y H:i') }}</p>
    <p><b>Petugas / Operator:</b> {{ $stockOpname->creator->name }}</p>

    <table>
        <thead>
            <tr>
                <th>KIMAP</th>
                <th>Nama Material</th>
                <th>Lokasi</th>
                <th>Stok Sistem</th>
                <th>Fisik</th>
                <th>Selisih</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOpname->details as $item)
            <tr>
                <td>{{ $item->material->kimap }}</td>
                <td>{{ $item->material->name }}</td>
                <td>{{ $item->location->code }}</td>
                <td>{{ $item->system_qty }}</td>
                <td>{{ $item->physical_qty }}</td>
                <td>{{ $item->difference }}</td>
                <td class="{{ $item->status == 'match' ? 'match' : 'mismatch' }}">
                    {{ strtoupper($item->status) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <table style="border: none; margin-top: 50px;">
        <tr style="border: none;">
            <td style="border: none; width: 50%;">
                <p>Dilaporkan Oleh,</p><br><br><br>
                <p><b>{{ $stockOpname->creator->name }}</b></p>
                <p>Warehouse Operator</p>
            </td>
            <td style="border: none; width: 50%;">
                <p>Mengetahui,</p><br><br><br>
                <p><b>_______________________</b></p>
                <p>Warehouse Supervisor</p>
            </td>
        </tr>
    </table>

</body>
</html>