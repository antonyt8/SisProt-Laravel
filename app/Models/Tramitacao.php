<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tramitacao extends Model
{
    use HasFactory;

    protected $table = 'tramitacoes';

    protected $fillable = [
        'processo_id',
        'origem_setor_id',
        'destino_setor_id',
        'despacho',
        'user_id',
        'ip',
        'user_agent',
        'data_hora',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
    ];

    public function processo()
    {
        return $this->belongsTo(Processo::class);
    }

    public function origemSetor()
    {
        return $this->belongsTo(Setor::class, 'origem_setor_id');
    }

    public function destinoSetor()
    {
        return $this->belongsTo(Setor::class, 'destino_setor_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
