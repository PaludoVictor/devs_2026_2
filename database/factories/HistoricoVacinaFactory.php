<?php

namespace Database\Factories;

use App\Models\HistoricoVacina;
use App\Models\Pet;
use App\Models\Vacina;
use App\Models\Veterinario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<HistoricoVacina>
 */
class HistoricoVacinaFactory extends Factory
{
    public function definition(): array
    {
        $dataAplicacao = Carbon::instance(fake()->dateTimeBetween('-1 year', 'now'));

        return [
            'pet_id' => Pet::inRandomOrder()->value('id') ?? Pet::factory(),
            'vacina_lote' => Vacina::inRandomOrder()->value('lote') ?? Vacina::factory(),
            'data_aplicacao' => $dataAplicacao->toDateString(),
            // revacinação anual
            'proxima_dose' => $dataAplicacao->copy()->addYear()->toDateString(),
            'veterinario_id' => Veterinario::inRandomOrder()->value('id') ?? Veterinario::factory(),
        ];
    }
}
