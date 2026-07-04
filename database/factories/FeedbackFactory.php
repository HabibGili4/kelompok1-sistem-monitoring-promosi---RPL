<?php

namespace Database\Factories;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeedbackFactory extends Factory
{
    protected $model = Feedback::class;

    public function definition(): array
    {
        return [
            'campaign_id' => null,
            'user_id' => User::factory(),
            'isi_feedback' => fake()->paragraph(2),
            'tanggal_feedback' => fake()->dateTimeBetween('-2 months', 'now'),
            'is_locked' => false,
        ];
    }

    public function locked(): static
    {
        return $this->state(fn () => [
            'is_locked' => true,
            'tanggal_feedback' => fake()->dateTimeBetween('-2 months', 'now'),
        ]);
    }
}
