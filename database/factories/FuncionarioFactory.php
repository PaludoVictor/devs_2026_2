<?php

namespace Database\Factories;

use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Funcionario>
 */
class FuncionarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->funcionario(),
            'cargo' => fake()->randomElement([
                'Atendente',
                'Banhista',
                'Tosador',
                'Gerente',
            ]),
            'salario' => fake()->randomFloat(2, 1800, 6500),
            'data_admissao' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
        ];
    }
}
