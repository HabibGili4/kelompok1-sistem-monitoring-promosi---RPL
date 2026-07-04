<?php

namespace Database\Factories;

use App\Models\KpiParameter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KpiParameterFactory extends Factory
{
    protected $model = KpiParameter::class;

    public function definition(): array
    {
        $indikator = fake()->randomElement(['CTR', 'CPC', 'CPL', 'CPA', 'Reach', 'Impression', 'Click', 'ROAS']);

        return [
            'user_id' => User::factory(),
            'campaign_id' => null,
            'nama_indikator' => $indikator,
            'rumus_formula' => match ($indikator) {
                'CTR' => '(click / impression) * 100',
                'CPC' => 'total_spend / click',
                'CPL' => 'total_spend / leads',
                'CPA' => 'total_spend / conversions',
                'ROAS' => 'revenue / total_spend',
                default => null,
            },
            'target_kuantitatif' => match ($indikator) {
                'CTR' => fake()->randomFloat(2, 1, 8),
                'CPC' => fake()->randomFloat(2, 500, 5000),
                'CPL' => fake()->randomFloat(2, 10000, 50000),
                'CPA' => fake()->randomFloat(2, 20000, 100000),
                'ROAS' => fake()->randomFloat(2, 2, 10),
                'Reach' => fake()->numberBetween(10000, 500000),
                'Impression' => fake()->numberBetween(50000, 2000000),
                'Click' => fake()->numberBetween(500, 50000),
                default => fake()->numberBetween(100, 10000),
            },
            'periode' => fake()->randomElement(['Bulanan', 'Mingguan', 'Keseluruhan']),
        ];
    }
}
