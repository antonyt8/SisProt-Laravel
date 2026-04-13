<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setor extends Model
{
    use HasFactory;

    protected $table = 'setores';

    protected $fillable = [
        'nome',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function processos()
    {
        return $this->hasMany(Processo::class, 'setor_atual_id');
    }

    public function tramitacoesOrigem()
    {
        return $this->hasMany(Tramitacao::class, 'origem_setor_id');
    }

    public function tramitacoesDestino()
    {
        return $this->hasMany(Tramitacao::class, 'destino_setor_id');
    }
}
