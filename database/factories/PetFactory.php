<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    public function definition(): array
    {
        $racas = [
            'Cão' => ['SRD', 'Labrador', 'Poodle', 'Shih Tzu', 'Golden Retriever', 'Bulldog Francês', 'Pinscher'],
            'Gato' => ['SRD', 'Siamês', 'Persa', 'Maine Coon', 'Angorá'],
        ];

        $especie = fake()->randomElement(array_keys($racas));

        return [
            'cliente_id' => User::where('tipo', 'cliente')->inRandomOrder()->value('id') ?? User::factory()->cliente(),
            'nome' => fake()->randomElement([
                'Thor', 'Luna', 'Mel', 'Bob', 'Nina', 'Max', 'Belinha',
                'Simba', 'Fred', 'Lola', 'Pipoca', 'Toby', 'Amora', 'Paçoca',
            ]),
            'especie' => $especie,
            'raca' => fake()->randomElement($racas[$especie]),
            'peso' => $especie === 'Gato'
                ? fake()->randomFloat(2, 2, 8)
                : fake()->randomFloat(2, 3, 45),
        ];
    }
}
