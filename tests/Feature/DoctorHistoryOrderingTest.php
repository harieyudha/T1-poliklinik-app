<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorHistoryOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_is_newest_date_first_and_queue_numbers_ascending_per_date(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $doctor = User::create([
            'nama' => 'Dokter',
            'email' => 'dokter@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $patient = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $doctor->id,
            'hari' => 'Rabu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
        ]);

        foreach ([
            [4, '2026-12-16 09:30:00'],
            [2, '2026-12-16 10:00:00'],
            [3, '2026-11-07 09:30:00'],
            [1, '2026-11-07 10:00:00'],
        ] as [$queueNumber, $examinedAt]) {
            $registration = DaftarPoli::create([
                'id_pasien' => $patient->id,
                'id_jadwal' => $jadwal->id,
                'tanggal_jadwal' => substr($examinedAt, 0, 10),
                'keluhan' => "Keluhan antrean {$queueNumber}",
                'no_antrian' => $queueNumber,
            ]);

            Periksa::create([
                'id_daftar_poli' => $registration->id,
                'tgl_periksa' => $examinedAt,
                'biaya_periksa' => 150000,
            ]);
        }

        $response = $this->actingAs($doctor)
            ->get(route('riwayat-pasien.index'))
            ->assertOk();

        $queueNumbers = $response->viewData('riwayatPasien')
            ->getCollection()
            ->map(fn (Periksa $periksa) => $periksa->daftarPoli->no_antrian)
            ->all();

        $this->assertSame([2, 4, 1, 3], $queueNumbers);
    }

    public function test_old_doctor_history_url_redirects_to_shared_history_page(): void
    {
        $doctor = User::create([
            'nama' => 'Dokter',
            'email' => 'dokter-redirect@example.test',
            'password' => 'password',
            'role' => 'dokter',
        ]);

        $this->actingAs($doctor)
            ->get('/dokter/riwayat-pasien')
            ->assertRedirect(route('riwayat-pasien.index'));
    }

    public function test_shared_history_is_scoped_for_patients_and_doctors_and_unfiltered_for_admins(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $doctorA = User::create([
            'nama' => 'Dokter A',
            'email' => 'dokter-a@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $doctorB = User::create([
            'nama' => 'Dokter B',
            'email' => 'dokter-b@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $patientA = User::create([
            'nama' => 'Pasien A',
            'email' => 'pasien-a@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $patientB = User::create([
            'nama' => 'Pasien B',
            'email' => 'pasien-b@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $createExamination = function (User $doctor, User $patient, string $suffix): Periksa {
            $jadwal = JadwalPeriksa::create([
                'id_dokter' => $doctor->id,
                'hari' => 'Rabu',
                'jam_mulai' => '09:00',
                'jam_selesai' => '12:00',
            ]);
            $registration = DaftarPoli::create([
                'id_pasien' => $patient->id,
                'id_jadwal' => $jadwal->id,
                'tanggal_jadwal' => '2026-12-16',
                'keluhan' => "Keluhan {$suffix}",
                'no_antrian' => 1,
            ]);

            return Periksa::create([
                'id_daftar_poli' => $registration->id,
                'tgl_periksa' => '2026-12-16 10:00:00',
                'biaya_periksa' => 150000,
            ]);
        };

        $examA = $createExamination($doctorA, $patientA, 'A');
        $examB = $createExamination($doctorB, $patientB, 'B');

        $doctorResponse = $this->actingAs($doctorA)
            ->get(route('riwayat-pasien.index'))
            ->assertOk();
        $this->assertSame(
            [$examA->id],
            $doctorResponse->viewData('riwayatPasien')->getCollection()->modelKeys()
        );

        $patientResponse = $this->actingAs($patientA)
            ->get(route('riwayat-pasien.index'))
            ->assertOk();
        $this->assertSame(
            [$examA->id],
            $patientResponse->viewData('riwayatPasien')->getCollection()->modelKeys()
        );

        $adminResponse = $this->actingAs($admin)
            ->get(route('riwayat-pasien.index'))
            ->assertOk();
        $this->assertEqualsCanonicalizing(
            [$examA->id, $examB->id],
            $adminResponse->viewData('riwayatPasien')->getCollection()->modelKeys()
        );

        $this->actingAs($patientA)
            ->get(route('riwayat-pasien.show', $examB->id))
            ->assertNotFound();
        $this->actingAs($doctorA)
            ->get(route('riwayat-pasien.show', $examB->id))
            ->assertNotFound();
    }
}
