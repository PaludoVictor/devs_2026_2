<?php

namespace App\Models;

use Database\Factories\HistoricoVacinaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoricoVacina extends Model
{
    /** @use HasFactory<HistoricoVacinaFactory> */
    use HasFactory;

    protected $table = 'historico_vacinas';

    protected $fillable = [
        'pet_id',
        'vacina_lote',
        'data_aplicacao',
        'proxima_dose',
        'veterinario_id',
    ];

    protected $casts = [
        'pet_id' => 'integer',
        'veterinario_id' => 'integer',
        'data_aplicacao' => 'date',
        'proxima_dose' => 'date',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function vacina()
    {
        return $this->belongsTo(Vacina::class, 'vacina_lote', 'lote');
    }

    public function veterinario()
    {
        return $this->belongsTo(Veterinario::class, 'veterinario_id');
    }
}
