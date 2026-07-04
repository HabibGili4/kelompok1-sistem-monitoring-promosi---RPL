<?php

namespace Database\Factories;

use App\Models\SaluranPromosi;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaluranPromosiFactory extends Factory
{
    protected $model = SaluranPromosi::class;

    public function definition(): array
    {
        return [
            'nama_saluran' => fake()->unique()->words(2, true),
            'status' => 'Aktif',
        ];
    }
}
