<?php

namespace Database\Seeders;

use App\Models\ItemServico;
use Illuminate\Database\Seeder;

class ItemServicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ItemServico::factory()->count(15)->create();
    }
}
