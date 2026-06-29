<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;
use App\Support\CorretorVisibility;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('clientes.ver');
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return $user->can('clientes.ver')
            && $user->imobiliaria_id === $cliente->imobiliaria_id
            && CorretorVisibility::canAccess($user, $cliente->corretor_id);
    }

    public function create(User $user): bool
    {
        return $user->can('clientes.gerenciar');
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return $user->can('clientes.gerenciar')
            && $user->imobiliaria_id === $cliente->imobiliaria_id
            && CorretorVisibility::canAccess($user, $cliente->corretor_id);
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->can('clientes.gerenciar')
            && $user->imobiliaria_id === $cliente->imobiliaria_id
            && CorretorVisibility::canAccess($user, $cliente->corretor_id);
    }
}
