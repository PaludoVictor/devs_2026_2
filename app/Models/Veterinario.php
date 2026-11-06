<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veterinario extends Model
{
    /** @use HasFactory<\Database\Factories\VeterinarioFactory> */
    use HasFactory;

    protected $table = 'veterinario';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'endereco',
        'crmv',
    ];

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class, 'veterinario_id');
    }

    public function historicoVacinas()
    {
        return $this->hasMany(HistoricoVacina::class, 'veterinario_id');
    }
}
