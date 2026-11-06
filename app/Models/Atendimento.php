<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atendimento extends Model
{
    /** @use HasFactory<\Database\Factories\AtendimentoFactory> */
    use HasFactory;

    protected $table = 'atendimento';

    protected $fillable = [
        'pet_id',
        'veterinario_id',
        'data_atendimento',
    ];

    protected $casts = [
        'pet_id' => 'integer',
        'veterinario_id' => 'integer',
        'data_atendimento' => 'datetime',
    ];

    protected $cast = [
        'pet_id' => 'integer',
        'veterinario_id' => 'integer',
        'data_atendimento' => 'datetime',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function veterinario()
    {
        return $this->belongsTo(Veterinario::class, 'veterinario_id');
    }

    public function prontuario()
    {
        return $this->hasOne(Prontuario::class, 'atendimento_id');
    }
}
