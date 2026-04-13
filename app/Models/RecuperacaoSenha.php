<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecuperacaoSenha extends Model
{
    use HasFactory;

    protected $table = 'recuperacao_senhas';

    protected $fillable = [
        'user_id',
        'token',
        'expira_em',
        'usado',
    ];

    protected $casts = [
        'expira_em' => 'datetime',
        'usado' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
