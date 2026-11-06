<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prontuario extends Model
{
    /** @use HasFactory<\Database\Factories\ProntuarioFactory> */
    use HasFactory;

    protected $table = 'prontuario';

    protected $fillable = [
        'atendimento_id',
        'sintomas',
        'diagnostico',
        'prescricao',
    ];

    protected $casts = [
        'atendimento_id' => 'integer',
    ];

    protected $cast = [
        'atendimento_id' => 'integer',
    ];

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class, 'atendimento_id');
    }
}
