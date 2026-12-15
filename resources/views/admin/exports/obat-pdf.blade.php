<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { margin-bottom: 4px; font-size: 18px; }
        p { margin-top: 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #e2e8f0; }
        .number { text-align: right; }
    </style>
</head>
<body>
    <h1>Data Obat</h1>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>Nama Obat</th><th>Kemasan</th><th class="number">Stok</th><th class="number">Harga</th></tr>
        </thead>
        <tbody>
            @forelse ($obats as $obat)
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td class="number">{{ $obat->stok }}</td>
                    <td class="number">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data obat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
