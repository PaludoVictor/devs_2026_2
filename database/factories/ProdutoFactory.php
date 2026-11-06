<?php

namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo_barras' => fake()->unique()->ean13(),
            'descricao' => fake()->randomElement([
                'Ração Premium Cães Adultos 15kg',
                'Ração Premium Gatos Castrados 10kg',
                'Ração Filhotes 3kg',
                'Sachê Gatos 85g',
                'Petisco Bifinho 500g',
                'Bolinha de Borracha',
                'Mordedor de Corda',
                'Arranhador para Gatos',
                'Coleira Ajustável',
                'Guia Retrátil',
                'Cama Pet Média',
                'Shampoo Neutro 500ml',
                'Areia Sanitária 4kg',
                'Comedouro Inox',
            ]),
            'preco' => fake()->randomFloat(2, 5, 300),
            'qtd_atual' => fake()->numberBetween(0, 100),
            'qtd_minima' => fake()->numberBetween(5, 15),
        ];
    }
}
