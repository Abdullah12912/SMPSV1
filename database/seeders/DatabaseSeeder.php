<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ActivityTemplate;
use App\Models\ViolationType;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $musyrifRole = Role::firstOrCreate(['name' => 'Musyrif']);
        $kepsekRole = Role::firstOrCreate(['name' => 'Kepala Sekolah']);
        $mudirRole = Role::firstOrCreate(['name' => 'Mudir']);

        // 2. Create Default Users and Assign Roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@smps.test'],
            [
                'name' => 'Super Admin SMPS',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($superAdminRole);

        $musyrif = User::firstOrCreate(
            ['email' => 'musyrif@smps.test'],
            [
                'name' => 'Ustadz Musyrif',
                'password' => Hash::make('password'),
            ]
        );
        $musyrif->assignRole($musyrifRole);

        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@smps.test'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('password'),
            ]
        );
        $kepsek->assignRole($kepsekRole);

        $mudir = User::firstOrCreate(
            ['email' => 'mudir@smps.test'],
            [
                'name' => 'Mudir Pengasuhan',
                'password' => Hash::make('password'),
            ]
        );
        $mudir->assignRole($mudirRole);

        // 3. Seed Default Activity Templates
        $activities = [
            ['name' => 'Subuh', 'is_mandatory' => true],
            ['name' => 'Dzuhur', 'is_mandatory' => true],
            ['name' => 'Ashar', 'is_mandatory' => true],
            ['name' => 'Maghrib', 'is_mandatory' => true],
            ['name' => 'Isya', 'is_mandatory' => true],
            ['name' => 'Halaqah Pagi', 'is_mandatory' => true],
            ['name' => 'Halaqah Sore', 'is_mandatory' => true],
            ['name' => 'Mulazamah', 'is_mandatory' => false],
            ['name' => 'Belajar Malam', 'is_mandatory' => false],
        ];

        foreach ($activities as $act) {
            ActivityTemplate::firstOrCreate(
                ['name' => $act['name']],
                ['is_mandatory' => $act['is_mandatory']]
            );
        }

        // 4. Seed Default Violation Types
        $violations = [
            ['name' => 'Terlambat Kegiatan', 'discipline_points' => 1, 'sdi_penalty' => 1, 'severity' => 'Ringan', 'is_automatic' => true],
            ['name' => 'Bolos Kegiatan', 'discipline_points' => 3, 'sdi_penalty' => 5, 'severity' => 'Sedang', 'is_automatic' => true],
            ['name' => 'Tidak Piket', 'discipline_points' => 2, 'sdi_penalty' => 3, 'severity' => 'Ringan', 'is_automatic' => false],
            ['name' => 'Membawa HP', 'discipline_points' => 5, 'sdi_penalty' => 10, 'severity' => 'Ringan', 'is_automatic' => false],
            ['name' => 'Keluar Tanpa Izin', 'discipline_points' => 10, 'sdi_penalty' => 15, 'severity' => 'Sedang', 'is_automatic' => false],
            ['name' => 'Pelanggaran Berat Lainnya', 'discipline_points' => 20, 'sdi_penalty' => 40, 'severity' => 'Berat', 'is_automatic' => false],
        ];

        foreach ($violations as $v) {
            ViolationType::updateOrCreate(
                ['name' => $v['name']],
                [
                    'discipline_points' => $v['discipline_points'],
                    'sdi_penalty' => $v['sdi_penalty'],
                    'severity' => $v['severity'],
                    'is_automatic' => $v['is_automatic'],
                ]
            );
        }
    }
}
