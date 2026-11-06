<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    /** @use HasFactory<\Database\Factories\ClienteFactory> */
    use HasFactory;

    protected $table = 'cliente';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'endereco',
    ];

    public function pets()
    {
        return $this->hasMany(Pet::class, 'cliente_id');
    }

    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class, 'cliente_id');
    }
}
