<?php

namespace Tests\Feature;

use App\Models\ActivitySession;
use App\Models\ActivityTemplate;
use App\Models\Attendance;
use App\Models\Halaqah;
use App\Models\KasusPembinaan;
use App\Models\Santri;
use App\Models\Violation;
use App\Models\ViolationType;
use App\Services\SdiService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SdiCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected $sdiService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->sdiService = app(SdiService::class);
    }

    public function test_sdi_calculation_default_for_new_student(): void
    {
        $student = Santri::create([
            'nis' => '12345',
            'nama' => 'Santri Baru',
            'nama_panggilan' => 'Baru',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali Santri',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $result = $this->sdiService->calculate($student);

        // Ibadah default is 100 because 0 sessions in 30 days
        $this->assertEquals(100.0, $result['ibadah']['score']);
        // Tahfidz default is 0 because 0 pages have been deposited
        $this->assertEquals(0.0, $result['tahfidz']['score']);
        // Disiplin default is 100 because 0 violations
        $this->assertEquals(100.0, $result['disiplin']['score']);
        // Pembinaan default is 100 because 0 cases
        $this->assertEquals(100.0, $result['pembinaan']['score']);

        // Weighted SDI: (100 * 0.35) + (0 * 0.25) + (100 * 0.30) + (100 * 0.10) = 35 + 0 + 30 + 10 = 75.0
        $this->assertEquals(75.0, $result['sdi']);
    }

    public function test_ibadah_score_calculation(): void
    {
        $student = Santri::create([
            'nis' => '12346',
            'nama' => 'Santri Ibadah',
            'nama_panggilan' => 'Ibadah',
            'tempat_lahir' => 'Bandung',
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

        // Let's create 10 activity sessions in past 10 days
        for ($i = 0; $i < 10; $i++) {
            $session = ActivitySession::create([
                'activity_template_id' => $template->id,
                'date' => Carbon::today()->subDays($i)->format('Y-m-d'),
                'start_time' => '04:30:00',
                'end_time' => '05:30:00',
                'notes' => 'Sesi ke-' . $i,
            ]);

            // Assign status:
            // 7 Hadir, 1 Terlambat, 1 Bolos, 1 Izin
            if ($i < 7) {
                $status = 'Hadir';
            } elseif ($i === 7) {
                $status = 'Terlambat';
            } elseif ($i === 8) {
                $status = 'Bolos';
            } else {
                $status = 'Izin';
            }

            Attendance::create([
                'activity_session_id' => $session->id,
                'santri_id' => $student->id,
                'status' => $status,
            ]);
        }

        $result = $this->sdiService->calculate($student);

        // Denominator (eligible sessions) = 10 - 1 (Izin) = 9
        // Numerator (Hadir + Terlambat) = 7 + 1 = 8
        // Expected score = (8 / 9) * 100 = 88.9
        $this->assertEquals(88.9, $result['ibadah']['score']);
        $this->assertEquals(7, $result['ibadah']['hadir']);
        $this->assertEquals(1, $result['ibadah']['terlambat']);
        $this->assertEquals(1, $result['ibadah']['bolos']);
        $this->assertEquals(1, $result['ibadah']['izin']);
    }

    public function test_tahfidz_score_calculation(): void
    {
        $student = Santri::create([
            'nis' => '12347',
            'nama' => 'Santri Tahfidz',
            'nama_panggilan' => 'Tahfidz',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,  // Target ziyadah = 1 hal per hari
            'target_murajaah_harian' => 2.0, // Target murajaah = 2 hal per hari
            'is_active' => true,
        ]);

        // Log halaqah deposits:
        // Let's log 15 ziyadah pages and 30 murajaah pages across the last 30 days
        // We'll log them on 15 separate days (1 page ziyadah, 2 pages murajaah per logged day)
        for ($i = 0; $i < 15; $i++) {
            Halaqah::create([
                'santri_id' => $student->id,
                'jenis' => 'Ziyadah',
                'tanggal' => Carbon::today()->subDays($i * 2)->format('Y-m-d'),
                'ziyadah_pages' => 1.0,
                'murajaah_pages' => 2.0,
                'catatan' => 'Baik',
            ]);
        }

        $result = $this->sdiService->calculate($student);


        // Sum Ziyadah = 15 pages. Sum Murajaah = 30 pages.
        // Rolling 30 days average:
        // avg_ziyadah = 15 / 30 = 0.5
        // avg_murajaah = 30 / 30 = 1.0
        // Ratio:
        // ziyadahRatio = 0.5 / 1.0 = 0.5
        // murajaahRatio = 1.0 / 2.0 = 0.5
        // Score = (0.5 * 0.6 + 0.5 * 0.4) * 100 = 50.0
        $this->assertEquals(50.0, $result['tahfidz']['score']);
        $this->assertEquals(0.5, $result['tahfidz']['avg_ziyadah']);
        $this->assertEquals(1.0, $result['tahfidz']['avg_murajaah']);
    }

    public function test_disiplin_score_calculation(): void
    {
        $student = Santri::create([
            'nis' => '12348',
            'nama' => 'Santri Disiplin',
            'nama_panggilan' => 'Disiplin',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        $violationType = ViolationType::where('name', 'Membawa HP')->first();

        // Create 2 violations in the rolling 30-day window
        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $violationType->id,
            'date' => Carbon::today()->subDays(2)->format('Y-m-d'),
            'notes' => 'Membawa HP di masjid',
        ]);

        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $violationType->id,
            'date' => Carbon::today()->subDays(5)->format('Y-m-d'),
            'notes' => 'Membawa HP di kelas',
        ]);

        $result = $this->sdiService->calculate($student);

        // Score: 100 - (2 * 10) = 80.0
        $this->assertEquals(80.0, $result['disiplin']['score']);
        $this->assertEquals(2, $result['disiplin']['violations_count']);
    }

    public function test_pembinaan_score_calculation(): void
    {
        $student = Santri::create([
            'nis' => '12349',
            'nama' => 'Santri Pembinaan',
            'nama_panggilan' => 'Binaan',
            'tempat_lahir' => 'Yogyakarta',
            'tanggal_lahir' => '2010-01-01',
            'jenjang' => 'SMP',
            'kelas' => '7A',
            'nama_wali' => 'Wali',
            'nomor_wali' => '08123456789',
            'target_ziyadah_harian' => 1.0,
            'target_murajaah_harian' => 2.0,
            'is_active' => true,
        ]);

        // Default with no cases: Pembinaan = 100
        $result = $this->sdiService->calculate($student);
        $this->assertEquals(100.0, $result['pembinaan']['score']);

        // Open an Active case: Pembinaan = 85
        $case = KasusPembinaan::create([
            'santri_id' => $student->id,
            'judul_kasus' => 'Kasus Disiplin',
            'permasalahan' => 'Sering terlambat shalat jamaah',
            'status' => 'Aktif',
        ]);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals(85.0, $result['pembinaan']['score']);

        // Update case status to Monitoring: Pembinaan = 95
        $case->update(['status' => 'Monitoring']);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals(95.0, $result['pembinaan']['score']);

        // Close the case: Pembinaan = 100
        $case->update(['status' => 'Ditutup']);

        $result = $this->sdiService->calculate($student);
        $this->assertEquals(100.0, $result['pembinaan']['score']);
    }
}
