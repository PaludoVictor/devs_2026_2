<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cpf')->unique()->nullable()->after('remember_token');
            $table->string('telefone')->nullable()->after('cpf');
            $table->string('endereco')->nullable()->after('telefone');
            $table->string('tipo')->default('cliente')->after('endereco');
        });

        Schema::create('funcionario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('cargo');
            $table->decimal('salario', 10, 2);
            $table->date('data_admissao');
            $table->timestamps();
        });

        Schema::create('veterinario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('crmv')->unique();
            $table->decimal('salario', 10, 2);
            $table->string('especializacao');
            $table->timestamps();
        });

        Schema::create('servico', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->decimal('valor', 10, 2);
            $table->timestamps();
        });

        Schema::create('produto', function (Blueprint $table) {
            $table->string('codigo_barras')->primary();
            $table->string('descricao');
            $table->decimal('preco', 10, 2);
            $table->integer('qtd_atual')->default(0);
            $table->integer('qtd_minima')->default(0);
            $table->string('imagem')->nullable();
            $table->timestamps();
        });

        Schema::create('vacina', function (Blueprint $table) {
            $table->string('lote')->primary();
            $table->string('nome');
            $table->string('fabricante');
            $table->timestamps();
        });

        Schema::create('pet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('users')->cascadeOnDelete();
            $table->string('nome');
            $table->string('especie');
            $table->string('raca');
            $table->decimal('peso', 8, 2)->nullable();
            $table->string('imagem')->nullable();
            $table->timestamps();
        });

        Schema::create('ordem_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('data');
            $table->string('forma_pagamento');
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('itens_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_id')->constrained('ordem_servico')->cascadeOnDelete();
            $table->foreignId('servico_id')->constrained('servico')->cascadeOnDelete();
            $table->foreignId('funcionario_id')->constrained('funcionario')->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained('pet')->cascadeOnDelete();
            $table->dateTime('data_agendamento');
            $table->decimal('valor_final', 10, 2);
            $table->timestamps();
        });

        Schema::create('itens_venda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_servico_id')->constrained('ordem_servico')->cascadeOnDelete();
            $table->string('produto_codigo');
            $table->foreign('produto_codigo')->references('codigo_barras')->on('produto')->cascadeOnDelete();
            $table->integer('quantidade');
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });

        Schema::create('atendimento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pet')->cascadeOnDelete();
            $table->foreignId('veterinario_id')->constrained('veterinario')->cascadeOnDelete();
            $table->dateTime('data_atendimento');
            $table->timestamps();
        });

        Schema::create('prontuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atendimento_id')->unique()->constrained('atendimento')->cascadeOnDelete();
            $table->text('sintomas');
            $table->text('diagnostico');
            $table->text('prescricao');
            $table->string('imagem')->nullable();
            $table->timestamps();
        });

        Schema::create('historico_vacinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pet')->cascadeOnDelete();
            $table->string('vacina_lote');
            $table->foreign('vacina_lote')->references('lote')->on('vacina')->cascadeOnDelete();
            $table->date('data_aplicacao');
            $table->date('proxima_dose')->nullable();
            $table->foreignId('veterinario_id')->constrained('veterinario')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historico_vacinas');
        Schema::dropIfExists('prontuario');
        Schema::dropIfExists('atendimento');
        Schema::dropIfExists('itens_venda');
        Schema::dropIfExists('itens_servico');
        Schema::dropIfExists('ordem_servico');
        Schema::dropIfExists('pet');
        Schema::dropIfExists('vacina');
        Schema::dropIfExists('produto');
        Schema::dropIfExists('servico');
        Schema::dropIfExists('veterinario');
        Schema::dropIfExists('funcionario');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['cpf']);
            $table->dropColumn(['cpf', 'telefone', 'endereco', 'tipo']);
        });
    }
};
