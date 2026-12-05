<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ClientePadraoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'user@petshop.com'],
            [
                'name' => 'user',
                'password' => '123',
                'tipo' => 'cliente',
            ]
        );
    }
}
