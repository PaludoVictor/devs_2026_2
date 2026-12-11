<?php

namespace App\Models;

use Database\Factories\VacinaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacina extends Model
{
    /** @use HasFactory<VacinaFactory> */
    use HasFactory;

    protected $table = 'vacina';

    protected $primaryKey = 'lote';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'lote',
        'nome',
        'fabricante',
    ];

    public function historicoVacinas()
    {
        return $this->hasMany(HistoricoVacina::class, 'vacina_lote', 'lote');
    }

    public function pets()
    {
        return $this->belongsToMany(
            Pet::class,
            'historico_vacinas',
            'vacina_lote',
            'pet_id',
            'lote',
            'id'
        )
            ->withPivot('id', 'data_aplicacao', 'proxima_dose', 'veterinario_id')
            ->withTimestamps();
    }
}
