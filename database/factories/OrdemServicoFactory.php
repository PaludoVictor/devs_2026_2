<?php

namespace Database\Factories;

use App\Models\OrdemServico;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrdemServico>
 */
class OrdemServicoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cliente_id' => (User::where('tipo', 'cliente')->get()->random())->id,
            'data' => fake()->dateTimeBetween('-6 months', 'now'),
            'forma_pagamento' => fake()->randomElement([
                'Dinheiro',
                'Cartão',
                'Débito',
            ]),
            // recalculado no DatabaseSeeder a partir dos itens
            'valor_total' => 0,
        ];
    }
}
