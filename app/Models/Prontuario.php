<?php

namespace App\Models;

use Database\Factories\ProntuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prontuario extends Model
{
    /** @use HasFactory<ProntuarioFactory> */
    use HasFactory;

    protected $table = 'prontuario';

    protected $fillable = [
        'atendimento_id',
        'sintomas',
        'diagnostico',
        'prescricao',
        'imagem',
    ];

    protected $casts = [
        'atendimento_id' => 'integer',
    ];

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class, 'atendimento_id');
    }
}
