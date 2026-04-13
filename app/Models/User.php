<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'email',
        'senha',
        'setor_id',
        'ativo',
        'perfil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'senha',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
            'ativo' => 'boolean',
            'perfil' => 'string',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->senha;
    }

    public function setor()
    {
        return $this->belongsTo(Setor::class);
    }

    public function processos()
    {
        return $this->hasMany(Processo::class);
    }

    public function tramitacoes()
    {
        return $this->hasMany(Tramitacao::class);
    }

    public function recuperacoesSenha()
    {
        return $this->hasMany(RecuperacaoSenha::class);
    }

    public function isAdmin(): bool
    {
        return $this->perfil === 'admin' || $this->email === 'admin@sisprot.local';
    }

    public function isProtocolo(): bool
    {
        return in_array($this->perfil, ['admin', 'protocolo'], true);
    }

    public function isSetor(): bool
    {
        return in_array($this->perfil, ['admin', 'setor'], true);
    }
}
