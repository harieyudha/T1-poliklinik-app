<x-layouts.app title="Riwayat Pendaftaran Poli">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $pendaftaran)
                            @php
                                $periksa = $pendaftaran->periksas->first();
                                $dokter = $pendaftaran->jadwalPeriksa?->dokter;
                                $tanggalJadwal = $pendaftaran->tanggal_jadwal ?? $pendaftaran->created_at;
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $dokter?->poli?->nama_poli ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $dokter?->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div>{{ \Illuminate\Support\Carbon::parse($tanggalJadwal)->format('d/m/Y') }}</div>
                                    <div class="text-xs text-slate-400">
                                        {{ $pendaftaran->jadwalPeriksa?->hari ?? '-' }},
                                        {{ $pendaftaran->jadwalPeriksa?->jam_mulai ?? '--:--' }}–{{ $pendaftaran->jadwalPeriksa?->jam_selesai ?? '--:--' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $pendaftaran->no_antrian }}</td>
                                <td class="px-6 py-4">
                                    @if ($periksa)
                                        <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                            Sudah diperiksa
                                        </span>
                                    @else
                                        <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                            Menunggu pemeriksaan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($periksa)
                                        <a href="{{ route('pasien.riwayat-poli.show', $pendaftaran->id) }}"
                                            class="btn btn-sm bg-blue-600 hover:bg-blue-700 text-white border-none rounded-lg px-4">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-inbox text-3xl"></i>
                                        <span>Belum ada riwayat pendaftaran poli</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4">
                {{ $riwayat->links() }}
            </div>
        </div>
    </div>

</x-layouts.app>
