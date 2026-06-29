<?php

namespace App\Policies;

use App\Models\Contrato;
use App\Models\User;

class ContratoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function view(User $user, Contrato $contrato): bool
    {
        return $user->can('leads.gerenciar')
            && $user->imobiliaria_id === $contrato->imobiliaria_id;
    }

    public function create(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function update(User $user, Contrato $contrato): bool
    {
        return $this->view($user, $contrato);
    }

    public function delete(User $user, Contrato $contrato): bool
    {
        return $this->view($user, $contrato);
    }
}
