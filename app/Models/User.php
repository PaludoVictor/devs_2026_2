<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'telefone',
        'endereco',
        'tipo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Acessores para compatibilidade com 'nome'
    public function getNomeAttribute()
    {
        return $this->attributes['name'] ?? null;
    }

    public function setNomeAttribute($value)
    {
        $this->attributes['name'] = $value;
    }

    // Relacionamentos como Cliente
    public function pets()
    {
        return $this->hasMany(Pet::class, 'cliente_id');
    }

    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class, 'cliente_id');
    }

    // Relacionamentos com as informações extras
    public function funcionario()
    {
        return $this->hasOne(Funcionario::class, 'user_id');
    }

    public function veterinario()
    {
        return $this->hasOne(Veterinario::class, 'user_id');
    }
}
