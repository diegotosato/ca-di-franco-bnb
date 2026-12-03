<?php

namespace Database\Factories;

use App\Models\Servizio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servizio>
 */
class ServizioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->words(2, true),
            'descrizione' => fake()->sentence(),
            'incluso' => true,
            'costo_extra' => 0,
            'icona' => 'fa-check',
        ];
    }
}
