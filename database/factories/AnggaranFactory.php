<?php

namespace Database\Factories;

use App\Models\Anggaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnggaranFactory extends Factory
{
    protected $model = Anggaran::class;

    public function definition(): array
    {
        $nominalDiajukan = fake()->randomElement([
            50_000_000, 75_000_000, 100_000_000, 150_000_000,
            200_000_000, 300_000_000, 500_000_000,
        ]);

        $status = fake()->randomElement(['Draft', 'Submit', 'Review', 'Approve', 'Realisasi', 'Closed', 'Tolak']);

        $nominalRealisasi = 0;
        $sisaSaldo = $nominalDiajukan;

        if (in_array($status, ['Approve', 'Realisasi', 'Closed'])) {
            $nominalRealisasi = round($nominalDiajukan * fake()->randomFloat(2, 0.3, 1.2), 2);
            $sisaSaldo = max(0, $nominalDiajukan - $nominalRealisasi);
        }

        return [
            'campaign_id' => null,
            'user_id' => User::factory(),
            'approver_id' => null,
            'nominal_diajukan' => $nominalDiajukan,
            'nominal_realisasi' => $nominalRealisasi,
            'sisa_saldo' => $sisaSaldo,
            'status_workflow' => $status,
            'alasan_penolakan' => $status === 'Tolak' ? fake()->sentence(5) : null,
            'tanggal_pengajuan' => in_array($status, ['Submit', 'Review', 'Approve', 'Realisasi', 'Closed', 'Tolak'])
                ? fake()->dateTimeBetween('-3 months', 'now')
                : null,
            'tanggal_approve' => in_array($status, ['Approve', 'Realisasi', 'Closed'])
                ? fake()->dateTimeBetween('-2 months', 'now')
                : null,
            'tanggal_closed' => $status === 'Closed'
                ? fake()->dateTimeBetween('-1 month', 'now')
                : null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status_workflow' => 'Draft',
            'nominal_realisasi' => 0,
            'sisa_saldo' => fn (array $attrs) => $attrs['nominal_diajukan'],
            'tanggal_pengajuan' => null,
            'tanggal_approve' => null,
            'tanggal_closed' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status_workflow' => 'Approve',
            'tanggal_approve' => now()->subDays(fake()->numberBetween(1, 30)),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status_workflow' => 'Closed',
            'tanggal_approve' => now()->subDays(fake()->numberBetween(30, 60)),
            'tanggal_closed' => now()->subDays(fake()->numberBetween(1, 15)),
        ]);
    }

    public function tolak(): static
    {
        return $this->state(fn () => [
            'status_workflow' => 'Tolak',
            'alasan_penolakan' => 'Anggaran melebihi batas yang ditentukan.',
        ]);
    }
}
