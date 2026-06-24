<?php

namespace Tests\Feature;

use App\Models\ActivitySession;
use App\Models\ActivityTemplate;
use App\Models\Attendance;
use App\Models\KasusPembinaan;
use App\Models\Santri;
use App\Models\Violation;
use App\Models\ViolationType;
use App\Services\SdiService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EarlyWarningSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $sdiService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->sdiService = app(SdiService::class);
    }

    public function test_ews_is_aman_by_default(): void
    {
        $student = Santri::create([
            'nis' => '12351',
            'nama' => 'Santri Aman',
            'nama_panggilan' => 'Aman',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals('Aman', $result['alert_status']);
    }

    public function test_ews_is_kuning_when_active_case_exists(): void
    {
        $student = Santri::create([
            'nis' => '12352',
            'nama' => 'Santri Kuning',
            'nama_panggilan' => 'Kuning',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        // Create an active bimbingan case
        KasusPembinaan::create([
            'santri_id' => $student->id,
            'judul_kasus' => 'Sering Mengobrol',
            'permasalahan' => 'Sering mengobrol saat halaqah',
            'status' => 'Aktif',
        ]);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals('Kuning', $result['alert_status']);
    }

    public function test_ews_is_kuning_when_late_count_exceeds_10(): void
    {
        $student = Santri::create([
            'nis' => '12353',
            'nama' => 'Santri Banyak Terlambat',
            'nama_panggilan' => 'Terlambat',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $template = ActivityTemplate::where('name', 'Subuh')->first();

        // Create 11 late attendances
        for ($i = 0; $i < 11; $i++) {
            $session = ActivitySession::create([
                'activity_template_id' => $template->id,
                'date' => Carbon::today()->subDays($i)->format('Y-m-d'),
                'start_time' => '04:30:00',
                'end_time' => '05:30:00',
            ]);

            Attendance::create([
                'activity_session_id' => $session->id,
                'santri_id' => $student->id,
                'status' => 'Terlambat',
            ]);
        }

        $result = $this->sdiService->calculate($student);
        $this->assertEquals('Kuning', $result['alert_status']);
    }

    public function test_ews_is_merah_when_bolos_count_exceeds_5(): void
    {
        $student = Santri::create([
            'nis' => '12354',
            'nama' => 'Santri Banyak Bolos',
            'nama_panggilan' => 'Bolos',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $template = ActivityTemplate::where('name', 'Subuh')->first();

        // Create 6 bolos attendances
        for ($i = 0; $i < 6; $i++) {
            $session = ActivitySession::create([
                'activity_template_id' => $template->id,
                'date' => Carbon::today()->subDays($i)->format('Y-m-d'),
                'start_time' => '04:30:00',
                'end_time' => '05:30:00',
            ]);

            Attendance::create([
                'activity_session_id' => $session->id,
                'santri_id' => $student->id,
                'status' => 'Bolos',
            ]);
        }

        $result = $this->sdiService->calculate($student);
        $this->assertEquals('Merah', $result['alert_status']);
    }

    public function test_ews_is_merah_when_heavy_violation_exists(): void
    {
        $student = Santri::create([
            'nis' => '12355',
            'nama' => 'Santri Pelanggaran Berat',
            'nama_panggilan' => 'Berat',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $violationType = ViolationType::where('severity', 'Berat')->first();

        // Create a heavy violation
        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $violationType->id,
            'date' => Carbon::today()->subDays(1)->format('Y-m-d'),
            'notes' => 'Melakukan pelanggaran berat',
        ]);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals('Merah', $result['alert_status']);
    }
}
