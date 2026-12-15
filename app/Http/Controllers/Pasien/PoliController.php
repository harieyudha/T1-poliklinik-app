<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PoliController extends Controller
{
    public function get()
    {
        $user = User::findOrFail(Auth::id());

        // TAMBAHAN: isi no_rm otomatis kalau masih kosong
        if (!$user->no_rm) {
            $user->no_rm = User::generateNoRm();
            $user->save();
        }

        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
        ]);

        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($validated['id_jadwal']);

        if (!$jadwal->dokter || (int) $jadwal->dokter->getAttribute('id_poli') !== (int) $validated['id_poli']) {
            throw ValidationException::withMessages([
                'id_jadwal' => 'Jadwal yang dipilih tidak sesuai dengan poli.',
            ]);
        }

        $nomorHari = [
            'Minggu' => 0,
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
        ];

        if (!isset($nomorHari[$jadwal->hari])) {
            throw ValidationException::withMessages([
                'id_jadwal' => 'Hari pada jadwal yang dipilih tidak valid.',
            ]);
        }

        $hariIni = today();
        $tanggalJadwal = $hariIni->copy()->addDays(
            ($nomorHari[$jadwal->hari] - $hariIni->dayOfWeek + 7) % 7
        );

        if ($tanggalJadwal->isToday() && now()->format('H:i:s') > $jadwal->jam_selesai) {
            $tanggalJadwal->addWeek();
        }

        $tanggalJadwalSql = $tanggalJadwal->toDateString();
        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $validated['id_jadwal'])
            ->whereDate('tanggal_jadwal', $tanggalJadwalSql)
            ->count();

        DaftarPoli::create([
            'id_pasien' => Auth::id(), // DIUBAH: ambil dari user yang login
            'id_jadwal' => $validated['id_jadwal'],
            'tanggal_jadwal' => $tanggalJadwalSql,
            'keluhan' => $validated['keluhan'] ?? '',
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}