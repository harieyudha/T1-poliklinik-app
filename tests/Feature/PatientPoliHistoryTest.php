<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PatientPoliHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_patient_can_view_their_own_poli_history_and_exam_details(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Gigi']);
        $doctor = User::create([
            'nama' => 'Dr. Contoh',
            'email' => 'dokter@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $patient = User::create([
            'nama' => 'Pasien A',
            'email' => 'pasien-a@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $otherPatient = User::create([
            'nama' => 'Pasien B',
            'email' => 'pasien-b@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $doctor->id,
            'hari' => 'Rabu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
        ]);
        $pendaftaran = DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-11-25',
            'keluhan' => 'Sakit gigi',
            'no_antrian' => 3,
        ]);
        $pendaftaranOrangLain = DaftarPoli::create([
            'id_pasien' => $otherPatient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-11-25',
            'keluhan' => 'Keluhan pasien lain',
            'no_antrian' => 99,
        ]);
        $pendaftaranBelumDiperiksa = DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-12-02',
            'keluhan' => 'Pemeriksaan berikutnya',
            'no_antrian' => 4,
        ]);
        $periksa = Periksa::create([
            'id_daftar_poli' => $pendaftaran->id,
            'tgl_periksa' => '2026-11-25 10:00:00',
            'catatan' => 'Perlu kontrol satu minggu lagi.',
            'biaya_periksa' => 175000,
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Obat Contoh',
            'kemasan' => 'Tablet',
            'harga' => 25000,
        ]);
        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat' => $obat->id,
        ]);

        $this->actingAs($patient)
            ->get(route('pasien.riwayat-poli.index'))
            ->assertOk()
            ->assertSee('Poli Gigi')
            ->assertSee('Dr. Contoh')
            ->assertSee('25/11/2026')
            ->assertSee('Sudah diperiksa')
            ->assertSee('Menunggu pemeriksaan')
            ->assertSee('Detail')
            ->assertDontSee('Keluhan pasien lain');

        $this->get(route('pasien.riwayat-poli.show', $pendaftaran->id))
            ->assertOk()
            ->assertSee('Perlu kontrol satu minggu lagi.')
            ->assertSee('Obat Contoh')
            ->assertSee('175.000');

        $this->get(route('pasien.riwayat-poli.show', $pendaftaranOrangLain->id))
            ->assertNotFound();

        $this->get(route('pasien.riwayat-poli.show', $pendaftaranBelumDiperiksa->id))
            ->assertNotFound();
    }

    public function test_registration_stores_the_next_occurrence_of_the_selected_schedule(): void
    {
        Carbon::setTestNow('2026-11-23 09:00:00');

        $poli = Poli::create(['nama_poli' => 'Poli Gigi']);
        $doctor = User::create([
            'nama' => 'Dr. Contoh',
            'email' => 'dokter@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $patient = User::create([
            'nama' => 'Pasien A',
            'email' => 'pasien-a@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $doctor->id,
            'hari' => 'Rabu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
        ]);

        $this->actingAs($patient)
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $poli->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Sakit gigi',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-11-25',
            'no_antrian' => 1,
        ]);

    }
}
