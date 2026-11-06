<?php

namespace Database\Factories;

use App\Models\Atendimento;
use App\Models\Prontuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prontuario>
 */
class ProntuarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            // prontuário é 1:1 com atendimento, por isso cria um atendimento novo
            'atendimento_id' => Atendimento::factory(),
            'sintomas' => fake()->randomElement([
                'Vômito e falta de apetite há dois dias.',
                'Coceira intensa e queda de pelo.',
                'Tosse seca e espirros frequentes.',
                'Mancando da pata traseira direita.',
                'Diarreia e apatia.',
                'Check-up de rotina, sem sintomas.',
            ]),
            'diagnostico' => fake()->randomElement([
                'Gastroenterite leve.',
                'Dermatite alérgica.',
                'Traqueobronquite infecciosa.',
                'Entorse leve.',
                'Verminose.',
                'Animal saudável.',
            ]),
            'prescricao' => fake()->randomElement([
                'Dieta leve por 3 dias e antiemético a cada 12h.',
                'Antialérgico 1x ao dia por 7 dias e shampoo terapêutico.',
                'Xarope expectorante 2x ao dia por 5 dias.',
                'Anti-inflamatório 1x ao dia por 5 dias e repouso.',
                'Vermífugo dose única, repetir em 15 dias.',
                'Nenhuma medicação necessária.',
            ]),
        ];
    }
}
