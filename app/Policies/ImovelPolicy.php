<?php

namespace App\Policies;

use App\Models\Imovel;
use App\Models\User;
use App\Support\CorretorVisibility;

class ImovelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('imoveis.ver');
    }

    public function view(User $user, Imovel $imovel): bool
    {
        return $user->can('imoveis.ver')
            && $user->imobiliaria_id === $imovel->imobiliaria_id
            && CorretorVisibility::canAccess($user, $imovel->corretor_id);
    }

    public function create(User $user): bool
    {
        return $user->can('imoveis.gerenciar');
    }

    public function update(User $user, Imovel $imovel): bool
    {
        return $user->can('imoveis.gerenciar')
            && $user->imobiliaria_id === $imovel->imobiliaria_id;
    }

    public function delete(User $user, Imovel $imovel): bool
    {
        return $user->can('imoveis.gerenciar')
            && $user->imobiliaria_id === $imovel->imobiliaria_id;
    }
}
