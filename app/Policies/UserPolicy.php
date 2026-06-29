<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('equipe.ver');
    }

    public function create(User $user): bool
    {
        return $user->can('equipe.gerenciar');
    }

    public function update(User $user, User $model): bool
    {
        return $user->can('equipe.gerenciar')
            && $user->imobiliaria_id === $model->imobiliaria_id
            && ! $model->isSuperAdmin();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can('equipe.gerenciar')
            && $user->imobiliaria_id === $model->imobiliaria_id
            && $model->id !== $user->id
            && ! $model->isSuperAdmin();
    }
}
