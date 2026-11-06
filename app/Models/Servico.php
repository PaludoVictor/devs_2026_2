<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    /** @use HasFactory<\Database\Factories\ServicoFactory> */
    use HasFactory;

    protected $table = 'servico';

    protected $fillable = [
        'descricao',
        'valor',
    ];

    protected $casts = [
        'valor' => 'float',
    ];

    protected $cast = [
        'valor' => 'float',
    ];

    public function itensServico()
    {
        return $this->hasMany(ItemServico::class, 'servico_id');
    }
}
