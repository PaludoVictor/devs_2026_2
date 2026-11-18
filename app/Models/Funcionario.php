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
        'user_id',
        'cargo',
        'salario',
        'data_admissao',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'salario' => 'float',
        'data_admissao' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itensServico()
    {
        return $this->hasMany(ItemServico::class, 'funcionario_id');
    }

    public function getNomeAttribute()
    {
        return $this->user?->name;
    }
}
