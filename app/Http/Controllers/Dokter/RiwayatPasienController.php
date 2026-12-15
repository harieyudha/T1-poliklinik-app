<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Periksa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RiwayatPasienController extends Controller
{
    public function index()
    {
        $riwayatPasien = $this->riwayatQuery()
            ->orderBy('tanggal_periksa', 'desc')
            ->orderBy('daftar_poli.no_antrian', 'asc')
            ->orderBy('periksa.id', 'desc')
            ->paginate(10);

        return view('dokter.riwayat-pasien.index', compact('riwayatPasien'));
    }

    public function show($id)
    {
        $periksa = $this->riwayatQuery()->findOrFail($id);

        $jumlahObat = $periksa->detailPeriksas->count();

        return view('dokter.riwayat-pasien.show', compact('periksa', 'jumlahObat'));
    }

    private function riwayatQuery(): Builder
    {
        $user = Auth::user();

        abort_unless($user, 403);

        $query = Periksa::query()
            ->select('periksa.*')
            ->selectRaw('periksa.tgl_periksa as tanggal_periksa')
            ->join('daftar_poli', 'daftar_poli.id', '=', 'periksa.id_daftar_poli')
            ->with([
                'daftarPoli.pasien',
                'daftarPoli.jadwalPeriksa.dokter.poli',
                'detailPeriksas.obat',
            ]);

        if ($user->role === 'pasien') {
            $query->where('daftar_poli.id_pasien', $user->id);
        } elseif ($user->role === 'dokter') {
            $query->whereHas('daftarPoli.jadwalPeriksa', function (Builder $jadwalQuery) use ($user) {
                $jadwalQuery->where('id_dokter', $user->id);
            });
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        return $query;
    }
}