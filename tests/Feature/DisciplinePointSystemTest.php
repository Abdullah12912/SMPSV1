<?php

namespace Tests\Feature;

use App\Models\Santri;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationType;
use App\Models\Sanksi;
use App\Services\SdiService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisciplinePointSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $sdiService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->sdiService = app(SdiService::class);
    }

    public function test_violations_accumulate_active_discipline_points(): void
    {
        $student = Santri::create([
            'nis' => '99991',
            'nama' => 'Santri Disiplin Test',
            'nama_panggilan' => 'DisiplinTest',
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

        $lateType = ViolationType::where('name', 'Terlambat Kegiatan')->first();
        $hpType = ViolationType::where('name', 'Membawa HP')->first();

        // 1. Initial state
        $data = $this->sdiService->getActiveDisciplinePointsData($student);
        $this->assertEquals(0, $data['points']);
        $this->assertFalse($data['needs_sanksi']);
        $this->assertNull($data['kategori']);

        // 2. Add first violation
        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $lateType->id,
            'date' => now()->format('Y-m-d'),
            'notes' => 'Terlambat halaqah',
        ]);

        $data = $this->sdiService->getActiveDisciplinePointsData($student);
        $this->assertEquals(1, $data['points']);
        $this->assertFalse($data['needs_sanksi']);

        // 3. Add second violation (Membawa HP, points = 5)
        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $hpType->id,
            'date' => now()->format('Y-m-d'),
            'notes' => 'Hp di kasur',
        ]);

        $data = $this->sdiService->getActiveDisciplinePointsData($student);
        $this->assertEquals(6, $data['points']); // 1 + 5 = 6
        $this->assertTrue($data['needs_sanksi']);
        $this->assertEquals('Ringan', $data['kategori']);
    }

    public function test_sanksi_creation_resolves_active_violations(): void
    {
        $student = Santri::create([
            'nis' => '99992',
            'nama' => 'Santri Sanksi Test',
            'nama_panggilan' => 'SanksiTest',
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

        $hpType = ViolationType::where('name', 'Membawa HP')->first();

        // Add violation to reach 5 points
        $v = Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $hpType->id,
            'date' => now()->format('Y-m-d'),
            'notes' => 'Hp di kelas',
        ]);

        $user = User::factory()->create();
        $user->assignRole('Musyrif');

        // Post request to store sanksi
        $response = $this->actingAs($user)->post(route('sanksi.store'), [
            'santri_id' => $student->id,
            'kategori' => 'Ringan',
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Hukuman bersih-bersih masjid',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Assert Sanksi created
        $this->assertDatabaseHas('sanksis', [
            'santri_id' => $student->id,
            'kategori' => 'Ringan',
            'keterangan' => 'Hukuman bersih-bersih masjid',
        ]);

        $sanksi = Sanksi::where('santri_id', $student->id)->first();

        // Assert violation is linked to the sanksi
        $v->refresh();
        $this->assertEquals($sanksi->id, $v->sanksi_id);

        // Assert active points reset to 0
        $data = $this->sdiService->getActiveDisciplinePointsData($student);
        $this->assertEquals(0, $data['points']);
        $this->assertFalse($data['needs_sanksi']);
    }

    public function test_dashboard_shows_sanksi_queue_and_profile_shows_sanksi_history(): void
    {
        $student = Santri::create([
            'nis' => '99993',
            'nama' => 'Santri Dashboard Test',
            'nama_panggilan' => 'DashTest',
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

        $hpType = ViolationType::where('name', 'Membawa HP')->first();

        // 5 points violation
        Violation::create([
            'santri_id' => $student->id,
            'violation_type_id' => $hpType->id,
            'date' => now()->format('Y-m-d'),
            'notes' => 'Hp di kelas',
        ]);

        $user = User::factory()->create();
        $user->assignRole('Musyrif');

        // Check Musyrif Dashboard
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Santri Dashboard Test');

        // Check Student Profile
        $response = $this->actingAs($user)->get(route('santri.show', $student->id));
        $response->assertStatus(200);
        $response->assertSee('Poin Disiplin Aktif');
        $response->assertSee('/ 5 Threshold');
    }
}
