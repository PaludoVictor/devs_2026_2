<?php

namespace Database\Seeders;

use App\Models\HistoricoVacina;
use Illuminate\Database\Seeder;

class HistoricoVacinaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HistoricoVacina::factory()->count(20)->create();
    }
}
