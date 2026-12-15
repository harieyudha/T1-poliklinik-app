<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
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
    <h1>Data Pasien</h1>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Pasien</th><th>No. Rekam Medis</th><th>Email</th><th>No. KTP</th><th>No. HP</th><th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pasiens as $pasien)
                <tr>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                    <td>{{ $pasien->email }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data pasien.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
