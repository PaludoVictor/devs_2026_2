<?php

namespace Database\Seeders;

use App\Models\OrdemServico;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // a ordem importa: as tabelas com FK vêm depois das tabelas que elas referenciam
        $this->call([
            UserSeeder::class,
            FuncionarioSeeder::class,
            VeterinarioSeeder::class,
            ServicoSeeder::class,
            ProdutoSeeder::class,
            VacinaSeeder::class,
            PetSeeder::class,
            OrdemServicoSeeder::class,
            ItemServicoSeeder::class,
            ItemVendaSeeder::class,
            AtendimentoSeeder::class,
            ProntuarioSeeder::class,
            HistoricoVacinaSeeder::class,
        ]);

        // valor_total da ordem = soma dos itens de serviço + itens de venda
        OrdemServico::all()->each(function (OrdemServico $ordem) {
            $ordem->update([
                'valor_total' => $ordem->itensServico()->sum('valor_final')
                    + $ordem->itensVenda()->sum('subtotal'),
            ]);
        });

        User::firstOrCreate(
            ['email' => 'admin@petshop.com'],
            User::factory()->make([
                'name' => 'admin',
                'email' => 'admin@petshop.com',
                'password' => '123',
                'tipo' => 'funcionario',
            ])->getAttributes()
        );

        $this->call(ClientePadraoSeeder::class);
    }
}
