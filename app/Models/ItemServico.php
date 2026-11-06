<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemServico extends Model
{
    /** @use HasFactory<\Database\Factories\ItemServicoFactory> */
    use HasFactory;

    protected $table = 'itens_servico';

    protected $fillable = [
        'ordem_id',
        'servico_id',
        'funcionario_id',
        'pet_id',
        'data_agendamento',
        'valor_final',
    ];

    protected $casts = [
        'ordem_id' => 'integer',
        'servico_id' => 'integer',
        'funcionario_id' => 'integer',
        'pet_id' => 'integer',
        'data_agendamento' => 'datetime',
        'valor_final' => 'float',
    ];

    protected $cast = [
        'ordem_id' => 'integer',
        'servico_id' => 'integer',
        'funcionario_id' => 'integer',
        'pet_id' => 'integer',
        'data_agendamento' => 'datetime',
        'valor_final' => 'float',
    ];

    public function ordemServico()
    {
        return $this->belongsTo(OrdemServico::class, 'ordem_id');
    }

    public function servico()
    {
        return $this->belongsTo(Servico::class, 'servico_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }
}
