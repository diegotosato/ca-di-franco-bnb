<?php

namespace Database\Factories;

use App\Models\Camera;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Camera>
 */
class CameraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'descrizione' => fake()->sentence(),
            'capienza_max' => 2,
            'prezzo_notte' => 95,
            'metri_quadri' => 26,
            'caratteristiche' => 'Bagno privato',
            'adatta_famiglie' => false,
            'attiva' => true,
        ];
    }
}
