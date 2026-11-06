<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdemServico extends Model
{
    /** @use HasFactory<\Database\Factories\OrdemServicoFactory> */
    use HasFactory;

    protected $table = 'ordem_servico';

    protected $fillable = [
        'cliente_id',
        'data',
        'forma_pagamento',
        'valor_total',
    ];

    protected $casts = [
        'cliente_id' => 'integer',
        'data' => 'datetime',
        'valor_total' => 'float',
    ];

    protected $cast = [
        'cliente_id' => 'integer',
        'data' => 'datetime',
        'valor_total' => 'float',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function itensServico()
    {
        return $this->hasMany(ItemServico::class, 'ordem_id');
    }

    public function itensVenda()
    {
        return $this->hasMany(ItemVenda::class, 'ordem_servico_id');
    }

    public function servicos()
    {
        return $this->belongsToMany(
            Servico::class,
            'itens_servico',
            'ordem_id',
            'servico_id'
        )
            ->withPivot('funcionario_id', 'pet_id', 'data_agendamento', 'valor_final')
            ->withTimestamps();
    }

    public function produtos()
    {
        return $this->belongsToMany(
            Produto::class,
            'itens_venda',
            'ordem_servico_id',
            'produto_codigo',
            'id',
            'codigo_barras'
        )
            ->withPivot('quantidade', 'subtotal')
            ->withTimestamps();
    }
}
