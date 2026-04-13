<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public static function registrar(
        string $evento,
        ?User $usuario = null,
        array $contexto = [],
        ?Model $subject = null,
        ?string $ip = null,
        ?string $userAgent = null,
    ): AuditLog {
        return AuditLog::create([
            'evento' => $evento,
            'user_id' => $usuario?->id,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'contexto' => $contexto,
            'ip' => $ip,
            'user_agent' => $userAgent,
        ]);
    }
}
