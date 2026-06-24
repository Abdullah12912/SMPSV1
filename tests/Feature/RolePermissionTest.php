<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed the database including roles and templates
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_super_admin_can_access_dashboard_and_sees_superadmin_view(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.superadmin');
        $response->assertSee('Audit Log');
    }

    public function test_musyrif_can_access_dashboard_and_sees_musyrif_view(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Musyrif');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.musyrif');
        $response->assertSee('Kondisi Absensi Hari Ini');
    }

    public function test_kepala_sekolah_can_access_dashboard_and_sees_kepsek_view(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Kepala Sekolah');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.kepsek');
        $response->assertSee('Indeks Perkembangan Santri (SDI)');
        $response->assertSee('1. Ibadah (35%)');
    }

    public function test_mudir_can_access_dashboard_and_sees_mudir_view(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Mudir');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.mudir');
        $response->assertSee('Daftar Prioritas Bimbingan Pembinaan');
    }
}
