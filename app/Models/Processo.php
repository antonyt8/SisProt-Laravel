<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Processo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'processos';

    protected $fillable = [
        'numero_protocolo',
        'interessado_nome',
        'interessado_cpf',
        'assunto',
        'status',
        'setor_atual_id',
        'user_id',
    ];

    public function setorAtual()
    {
        return $this->belongsTo(Setor::class, 'setor_atual_id');
    }

    public function usuarioCriacao()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tramitacoes()
    {
        return $this->hasMany(Tramitacao::class);
    }

    public function finalizar(): void
    {
        if ($this->trashed()) {
            throw new \LogicException('Nao e possivel finalizar um processo removido logicamente.');
        }

        $this->forceFill([
            'status' => 'finalizado',
        ])->save();
    }
}
