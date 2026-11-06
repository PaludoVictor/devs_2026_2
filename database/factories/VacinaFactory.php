<?php

namespace Database\Factories;

use App\Models\Vacina;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vacina>
 */
class VacinaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lote' => fake()->unique()->bothify('LT-####??'),
            'nome' => fake()->randomElement([
                'V8 (Polivalente)',
                'V10 (Polivalente)',
                'Antirrábica',
                'Gripe Canina',
                'Giárdia',
                'V4 Felina',
                'V5 Felina',
            ]),
            'fabricante' => fake()->randomElement([
                'Zoetis',
                'MSD Saúde Animal',
                'Boehringer Ingelheim',
                'Ceva',
                'Virbac',
            ]),
        ];
    }
}
