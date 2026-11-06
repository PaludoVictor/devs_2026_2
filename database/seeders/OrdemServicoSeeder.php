<?php

namespace Database\Seeders;

use App\Models\OrdemServico;
use Illuminate\Database\Seeder;

class OrdemServicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrdemServico::factory()->count(10)->create();
    }
}
