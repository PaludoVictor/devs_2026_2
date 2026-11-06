<?php

namespace Database\Factories;

use App\Models\Funcionario;
use App\Models\ItemServico;
use App\Models\OrdemServico;
use App\Models\Pet;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemServico>
 */
class ItemServicoFactory extends Factory
{
    public function definition(): array
    {
        return [
            // só ordens de clientes que têm pet, já que o serviço é feito em um pet
            'ordem_id' => (OrdemServico::whereHas('cliente.pets')->get()->random())->id,
            'servico_id' => (Servico::All()->random())->id,
            'funcionario_id' => (Funcionario::All()->random())->id,
            // usa um pet do mesmo cliente da ordem de serviço
            'pet_id' => fn (array $attributes) => Pet::where(
                'cliente_id',
                OrdemServico::find($attributes['ordem_id'])->cliente_id
            )->inRandomOrder()->value('id') ?? (Pet::All()->random())->id,
            'data_agendamento' => fake()->dateTimeBetween('-6 months', '+1 month'),
            // valor base + acréscimo por porte (pequeno 0%, médio 20%, grande 40%)
            'valor_final' => fn (array $attributes) => round(
                Servico::find($attributes['servico_id'])->valor * fake()->randomElement([1, 1.2, 1.4]),
                2
            ),
        ];
    }
}
