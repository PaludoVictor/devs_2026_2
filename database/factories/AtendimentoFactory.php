<?php

namespace Database\Factories;

use App\Models\Atendimento;
use App\Models\Pet;
use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Atendimento>
 */
class AtendimentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pet_id' => (Pet::All()->random())->id,
            'veterinario_id' => (Veterinario::All()->random())->id,
            'data_atendimento' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
