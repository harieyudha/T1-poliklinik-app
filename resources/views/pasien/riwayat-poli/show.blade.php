<x-layouts.app title="Detail Riwayat Poli">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat-poli.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Riwayat Pemeriksaan</h2>
    </div>

    <div class="flex flex-col gap-5">
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
            </div>
            <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                <div class="flex gap-2">
                    <span class="w-40 text-slate-500 font-medium">Poli</span>
                    <span class="text-slate-800">{{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-40 text-slate-500 font-medium">Dokter</span>
                    <span class="text-slate-800">{{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-40 text-slate-500 font-medium">Tanggal Jadwal</span>
                    <span class="text-slate-800">
                        {{ \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_jadwal ?? $pendaftaran->created_at)->format('d/m/Y') }}
                        ({{ $pendaftaran->jadwalPeriksa?->hari ?? '-' }},
                        {{ $pendaftaran->jadwalPeriksa?->jam_mulai ?? '--:--' }}–{{ $pendaftaran->jadwalPeriksa?->jam_selesai ?? '--:--' }})
                    </span>
                </div>
                <div class="flex gap-2">
                    <span class="w-40 text-slate-500 font-medium">No. Antrian</span>
                    <span class="text-slate-800">{{ $pendaftaran->no_antrian }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-40 text-slate-500 font-medium">Tanggal Pemeriksaan</span>
                    <span class="text-slate-800">{{ \Illuminate\Support\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
            </div>
            <div class="px-6 py-5 text-sm text-slate-600 whitespace-pre-line">
                {{ $periksa->catatan ?: 'Tidak ada catatan.' }}
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Daftar Obat</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Kemasan</th>
                            <th class="px-6 py-4 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periksa->detailPeriksas as $detail)
                            <tr>
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $detail->obat?->nama_obat ?? 'Obat tidak tersedia' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $detail->obat?->kemasan ?? '-' }}</td>
                                <td class="px-6 py-4 text-right text-slate-600">
                                    Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                                    Tidak ada obat yang diresepkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya</span>
                <span class="text-2xl font-bold text-[#2d4499]">
                    Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

</x-layouts.app>
