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
        'user_id',
        'crmv',
        'salario',
        'especializacao',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'salario' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class, 'veterinario_id');
    }

    public function historicoVacinas()
    {
        return $this->hasMany(HistoricoVacina::class, 'veterinario_id');
    }

    public function getNomeAttribute()
    {
        return $this->user?->name;
    }
}
