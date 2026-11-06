<?php

namespace Database\Seeders;

use App\Models\Atendimento;
use App\Models\Prontuario;
use Illuminate\Database\Seeder;

class ProntuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // cada atendimento tem um prontuário (1:1)
        Atendimento::doesntHave('prontuario')->get()->each(function (Atendimento $atendimento) {
            Prontuario::factory()->create([
                'atendimento_id' => $atendimento->id,
            ]);
        });
    }
}
