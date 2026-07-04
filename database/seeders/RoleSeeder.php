<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin' => 'Tim LSI - Super Administrator',
            'admin_promosi' => 'Admin Promosi - Staf Operasional',
            'direktur' => 'Direktur - Manajemen Eksekutif',
            'wakil_direktur' => 'Wakil Direktur - Manajer Taktis',
            'divisi_keuangan' => 'Divisi Keuangan - Auditor & Verifikator',
        ];

        foreach ($roles as $name => $guard) {
            Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $this->command->info('5 Roles created: '.implode(', ', array_keys($roles)));
    }
}
