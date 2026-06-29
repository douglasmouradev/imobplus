<?php

namespace App\Policies;

use App\Models\Comissao;
use App\Models\User;
use App\Support\CorretorVisibility;

class ComissaoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('financeiro.ver');
    }

    public function view(User $user, Comissao $comissao): bool
    {
        return $user->can('financeiro.ver')
            && $user->imobiliaria_id === $comissao->imobiliaria_id
            && CorretorVisibility::canAccess($user, $comissao->corretor_id);
    }

    public function create(User $user): bool
    {
        return $user->can('financeiro.gerenciar');
    }

    public function update(User $user, Comissao $comissao): bool
    {
        return $user->can('financeiro.gerenciar')
            && $user->imobiliaria_id === $comissao->imobiliaria_id;
    }

    public function delete(User $user, Comissao $comissao): bool
    {
        return $this->update($user, $comissao);
    }
}
