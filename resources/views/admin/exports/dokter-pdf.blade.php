<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        h1 { margin-bottom: 4px; font-size: 18px; }
        p { margin-top: 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        th { background: #e2e8f0; }
    </style>
</head>
<body>
    <h1>Data Dokter</h1>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Dokter</th><th>Email</th><th>No. KTP</th><th>No. HP</th><th>Alamat</th><th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokters as $dokter)
                <tr>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                    <td>{{ $dokter->poli?->nama_poli ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data dokter.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
