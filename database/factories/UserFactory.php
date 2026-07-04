<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nama_lengkap' => fake()->unique()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'admin_promosi',
            'status_akun' => 'Aktif',
        ];
    }

    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'super_admin',
        ]);
    }

    public function adminPromosi(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin_promosi',
        ]);
    }

    public function direktur(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'direktur',
        ]);
    }

    public function wakilDirektur(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'wakil_direktur',
        ]);
    }

    public function divisiKeuangan(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'divisi_keuangan',
        ]);
    }

    public function nonAktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_akun' => 'Non-Aktif',
        ]);
    }
}
