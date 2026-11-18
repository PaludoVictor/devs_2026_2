<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory;

    protected $table = 'produto';

    protected $primaryKey = 'codigo_barras';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codigo_barras',
        'descricao',
        'preco',
        'qtd_atual',
        'qtd_minima',
        'imagem',
    ];

    protected $casts = [
        'preco' => 'float',
        'qtd_atual' => 'integer',
        'qtd_minima' => 'integer',
    ];

    protected $cast = [
        'preco' => 'float',
        'qtd_atual' => 'integer',
        'qtd_minima' => 'integer',
    ];

    public function itensVenda()
    {
        return $this->hasMany(ItemVenda::class, 'produto_codigo', 'codigo_barras');
    }
}
