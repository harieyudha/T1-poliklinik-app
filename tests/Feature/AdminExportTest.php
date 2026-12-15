<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_download_admin_exports(): void
    {
        $patient = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);

        $this->actingAs($patient)
            ->get(route('admin.pasien.export.excel'))
            ->assertForbidden();
    }

    public function test_admin_can_download_excel_and_pdf_for_doctors_patients_and_medicines(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        User::create([
            'nama' => 'Dokter Contoh',
            'email' => 'dokter@example.test',
            'password' => 'password',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        User::create([
            'nama' => 'Pasien Contoh',
            'email' => 'pasien@example.test',
            'password' => 'password',
            'role' => 'pasien',
            'no_rm' => '202611-001',
        ]);
        Obat::create([
            'nama_obat' => 'Obat Contoh',
            'kemasan' => 'Tablet',
            'stok' => 12,
            'harga' => 25000,
        ]);

        $this->actingAs($admin);

        $excelMimeType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
        foreach (['dokter', 'pasien', 'obat'] as $jenis) {
            $response = $this->get(route("admin.{$jenis}.export.excel"))
                ->assertOk()
                ->assertHeader('content-type', $excelMimeType);
            $this->assertNotEmpty($response->streamedContent());

            if ($jenis === 'obat') {
                $temporaryFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('obat-export-', true) . '.xlsx';

                try {
                    file_put_contents($temporaryFile, $response->streamedContent());
                    $rows = IOFactory::load($temporaryFile)->getActiveSheet()->toArray();

                    $this->assertSame(['Nama Obat', 'Kemasan', 'Stok', 'Harga'], $rows[0]);
                    $this->assertSame(['Obat Contoh', 'Tablet', '12', '25000'], $rows[1]);
                } finally {
                    if (file_exists($temporaryFile)) {
                        unlink($temporaryFile);
                    }
                }
            }
        }

        foreach (['dokter', 'pasien', 'obat'] as $jenis) {
            $response = $this->get(route("admin.{$jenis}.export.pdf"))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $response->getContent());
        }
    }
}
