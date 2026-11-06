<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemVenda extends Model
{
    /** @use HasFactory<\Database\Factories\ItemVendaFactory> */
    use HasFactory;

    protected $table = 'itens_venda';

    protected $fillable = [
        'ordem_servico_id',
        'produto_codigo',
        'quantidade',
        'subtotal',
    ];

    protected $casts = [
        'ordem_servico_id' => 'integer',
        'quantidade' => 'integer',
        'subtotal' => 'float',
    ];

    protected $cast = [
        'ordem_servico_id' => 'integer',
        'quantidade' => 'integer',
        'subtotal' => 'float',
    ];

    public function ordemServico()
    {
        return $this->belongsTo(OrdemServico::class, 'ordem_servico_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_codigo', 'codigo_barras');
    }
}
