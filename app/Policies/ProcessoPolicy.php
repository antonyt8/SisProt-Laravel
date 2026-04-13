<?php

namespace App\Policies;

use App\Models\Processo;
use App\Models\User;

class ProcessoPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->ativo) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->ativo;
    }

    public function view(User $user, Processo $processo): bool
    {
        return $user->id === $processo->user_id;
    }

    public function create(User $user): bool
    {
        return $user->ativo;
    }

    public function update(User $user, Processo $processo): bool
    {
        return $user->id === $processo->user_id;
    }

    public function delete(User $user, Processo $processo): bool
    {
        return $user->id === $processo->user_id;
    }
}
