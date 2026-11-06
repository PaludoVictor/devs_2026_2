<?php

namespace Database\Seeders;

use App\Models\ItemVenda;
use Illuminate\Database\Seeder;

class ItemVendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ItemVenda::factory()->count(20)->create();
    }
}
