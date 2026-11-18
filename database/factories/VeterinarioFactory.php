<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Veterinario>
 */
class VeterinarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->veterinario(),
            'crmv' => fake()->unique()->numerify('CRMV-SC #####'),
            'salario' => fake()->randomFloat(2, 4500, 15000),
            'especializacao' => fake()->randomElement([
                'Clínica Geral de Pequenos Animais',
                'Cirurgia Veterinária',
                'Dermatologia Veterinária',
                'Ortopedia Veterinária',
                'Cardiologia Veterinária',
            ]),
        ];
    }
}
