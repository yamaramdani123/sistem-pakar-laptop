<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kerusakan & Gejala</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4a5568; color: white; }
        h1 { text-align: center; margin-bottom: 30px; }
        .text-center { text-align: center; }
        .section { margin-bottom: 25px; }
        h2 { background: #f4f4f4; padding: 10px; }
    </style>
</head>
<body>
    <h1>Laporan Data Kerusakan & Gejala</h1>
    <p class="text-center">Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    <hr>

    @foreach($kerusakan as $k)
    <div class="section">
        <h2>{{ $k->kode }} - {{ $k->nama_kerusakan }}</h2>
        <p><strong>Deskripsi:</strong> {{ $k->deskripsi ?? '-' }}</p>
        <p><strong>Solusi:</strong> {{ $k->solusi ?? '-' }}</p>
        @if($k->gejala->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Gejala</th>
                    <th>CF Pakar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($k->gejala as $g)
                <tr>
                    <td>{{ $g->kode }}</td>
                    <td>{{ $g->nama_gejala }}</td>
                    <td class="text-center">{{ $g->cf_pakar }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endforeach
</body>
</html>
