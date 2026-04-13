<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    protected $fillable = [
        'evento',
        'user_id',
        'subject_type',
        'subject_id',
        'contexto',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'contexto' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
