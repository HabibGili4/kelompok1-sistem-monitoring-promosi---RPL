<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama_lengkap' => 'Tim LSI (Super Admin)',
                'username' => 'lsi_admin',
                'email' => 'lsi@simonika.local',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'status_akun' => 'Aktif',
            ],
            [
                'nama_lengkap' => 'Admin Promosi',
                'username' => 'admin_promosi',
                'email' => 'admin.promosi@simonika.local',
                'password' => Hash::make('password'),
                'role' => 'admin_promosi',
                'status_akun' => 'Aktif',
            ],
            [
                'nama_lengkap' => 'Direktur',
                'username' => 'direktur',
                'email' => 'direktur@simonika.local',
                'password' => Hash::make('password'),
                'role' => 'direktur',
                'status_akun' => 'Aktif',
            ],
            [
                'nama_lengkap' => 'Wakil Direktur',
                'username' => 'wakil_direktur',
                'email' => 'wadir@simonika.local',
                'password' => Hash::make('password'),
                'role' => 'wakil_direktur',
                'status_akun' => 'Aktif',
            ],
            [
                'nama_lengkap' => 'Divisi Keuangan',
                'username' => 'divisi_keuangan',
                'email' => 'keuangan@simonika.local',
                'password' => Hash::make('password'),
                'role' => 'divisi_keuangan',
                'status_akun' => 'Aktif',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
            $user->syncRoles([$role]);
        }

        $this->command->info('5 Users created with roles assigned.');
        $this->command->info('Login credentials (all use password: "password"):');
        foreach ($users as $u) {
            $this->command->info("  - {$u['email']} ({$u['username']})");
        }
    }
}
