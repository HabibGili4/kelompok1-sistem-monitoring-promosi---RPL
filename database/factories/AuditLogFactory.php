<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        $jenis = fake()->randomElement(['Create', 'Edit', 'Delete', 'Login', 'Approval', 'Reject', 'Export', 'Feedback']);
        $modul = fake()->randomElement(['Campaign', 'Anggaran', 'Matrik', 'KPI', 'Dokumentasi', 'Feedback', 'User', 'System']);

        return [
            'user_id' => User::inRandomOrder()->first()?->id,
            'jenis_aktivitas' => $jenis,
            'nama_modul' => $modul,
            'data_before' => $jenis === 'Edit' ? ['nama' => fake()->word()] : null,
            'data_after' => in_array($jenis, ['Create', 'Edit']) ? ['nama' => fake()->word()] : null,
            'ip_address' => fake()->ipv4(),
            'timestamp' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
