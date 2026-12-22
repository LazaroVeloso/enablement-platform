<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function delete(User $gestor, User $user): bool
    {
        return $gestor->isGestor() && $user->isAssociado();
    }
}
