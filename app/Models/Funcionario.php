<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    /** @use HasFactory<\Database\Factories\FuncionarioFactory> */
    use HasFactory;

    protected $table = 'funcionario';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'endereco',
        'cargo',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    protected $cast = [
        'ativo' => 'boolean',
    ];

    public function itensServico()
    {
        return $this->hasMany(ItemServico::class, 'funcionario_id');
    }
}
