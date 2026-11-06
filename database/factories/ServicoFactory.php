<?php

namespace Database\Factories;

use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servico>
 */
class ServicoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'descricao' => fake()->unique()->randomElement([
                'Banho Simples',
                'Tosa Higiênica',
                'Tosa Completa',
                'Banho e Tosa Higiênica',
                'Banho e Tosa Completa',
                'Hidratação de Pelos',
                'Corte de Unhas',
            ]),
            'valor' => fake()->randomFloat(2, 30, 150),
        ];
    }
}
