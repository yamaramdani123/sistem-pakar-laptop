<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Diagnosa</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4a5568; color: white; }
        h1 { text-align: center; margin-bottom: 30px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Diagnosa Kerusakan Laptop</h1>
    <p class="text-center">Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Hasil Kerusakan</th>
                <th>Nilai CF</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($diagnosa as $d)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $d->kerusakan->nama_kerusakan ?? '-' }}</td>
                <td class="text-center">{{ $d->nilai_cf }}</td>
                <td class="text-center">{{ $d->persentase }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
