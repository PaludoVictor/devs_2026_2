<?php

namespace App\Models;

use Database\Factories\PetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    /** @use HasFactory<PetFactory> */
    use HasFactory;

    protected $table = 'pet';

    protected $fillable = [
        'cliente_id',
        'nome',
        'especie',
        'raca',
        'peso',
        'imagem',
    ];

    protected $casts = [
        'cliente_id' => 'integer',
        'peso' => 'float',
    ];

    protected $cast = [
        'cliente_id' => 'integer',
        'peso' => 'float',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function itensServico()
    {
        return $this->hasMany(ItemServico::class, 'pet_id');
    }

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class, 'pet_id');
    }

    public function historicoVacinas()
    {
        return $this->hasMany(HistoricoVacina::class, 'pet_id');
    }

    public function vacinas()
    {
        return $this->belongsToMany(
            Vacina::class,
            'historico_vacinas',
            'pet_id',
            'vacina_lote',
            'id',
            'lote'
        )
            ->withPivot('id', 'data_aplicacao', 'proxima_dose', 'veterinario_id')
            ->withTimestamps();
    }
}
