<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-4 months', '+1 month');
        $end = clone $start;
        $end->modify('+'.fake()->numberBetween(30, 120).' days');

        return [
            'user_id' => User::factory(),
            'nama_campaign' => fake()->unique()->words(3, true).' Campaign',
            'periode_mulai' => $start->format('Y-m-d'),
            'periode_selesai' => $end->format('Y-m-d'),
            'jenis_campaign' => fake()->randomElement(['Online', 'Offline', 'Hybrid']),
            'target_kpi_awal' => fake()->randomFloat(2, 50, 100),
            'alokasi_anggaran_awal' => fake()->randomElement([150_000_000, 200_000_000, 300_000_000, 500_000_000, 750_000_000, 1_000_000_000]),
            'status' => 'Aktif',
            'deskripsi' => fake()->sentence(10),
        ];
    }

    public function aktif(): static
    {
        return $this->state(fn () => ['status' => 'Aktif']);
    }

    public function nonAktif(): static
    {
        return $this->state(fn () => ['status' => 'Non-Aktif']);
    }

    public function online(): static
    {
        return $this->state(fn () => ['jenis_campaign' => 'Online']);
    }

    public function offline(): static
    {
        return $this->state(fn () => ['jenis_campaign' => 'Offline']);
    }

    public function hybrid(): static
    {
        return $this->state(fn () => ['jenis_campaign' => 'Hybrid']);
    }
}
