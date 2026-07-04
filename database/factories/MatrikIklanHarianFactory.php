<?php

namespace Database\Factories;

use App\Models\MatrikIklanHarian;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MatrikIklanHarianFactory extends Factory
{
    protected $model = MatrikIklanHarian::class;

    public function definition(): array
    {
        $impression = fake()->numberBetween(1000, 200000);
        $click = (int) round($impression * fake()->randomFloat(2, 0.005, 0.08));

        return [
            'campaign_id' => null,
            'saluran_promosi_id' => null,
            'user_id' => User::factory(),
            'tanggal_input' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'reach' => (int) round($impression * fake()->randomFloat(2, 0.5, 1.5)),
            'impression' => $impression,
            'click' => $click,
        ];
    }
}
