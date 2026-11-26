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
            'pet_id' => Pet::inRandomOrder()->value('id') ?? Pet::factory(),
            'veterinario_id' => Veterinario::inRandomOrder()->value('id') ?? Veterinario::factory(),
            'data_atendimento' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
