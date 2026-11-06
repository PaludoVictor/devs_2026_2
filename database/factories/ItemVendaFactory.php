<?php

namespace Database\Factories;

use App\Models\ItemVenda;
use App\Models\OrdemServico;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemVenda>
 */
class ItemVendaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ordem_servico_id' => (OrdemServico::All()->random())->id,
            'produto_codigo' => (Produto::All()->random())->codigo_barras,
            'quantidade' => fake()->numberBetween(1, 5),
            'subtotal' => fn (array $attributes) => round(
                Produto::find($attributes['produto_codigo'])->preco * $attributes['quantidade'],
                2
            ),
        ];
    }
}
