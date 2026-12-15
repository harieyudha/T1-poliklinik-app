<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas' => function ($query) {
                    $query->latest('tgl_periksa')
                        ->with('detailPeriksas.obat');
                },
            ])
            ->latest('created_at')
            ->paginate(10);

        return view('pasien.riwayat-poli.index', compact('riwayat'));
    }

    public function show(int $id)
    {
        $pendaftaran = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas' => function ($query) {
                    $query->latest('tgl_periksa')
                        ->with('detailPeriksas.obat');
                },
            ])
            ->findOrFail($id);

        $periksa = $pendaftaran->periksas->first();

        abort_if(!$periksa, 404);

        return view('pasien.riwayat-poli.show', compact('pendaftaran', 'periksa'));
    }
}
