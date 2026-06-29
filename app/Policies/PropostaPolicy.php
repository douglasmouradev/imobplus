<?php

namespace App\Policies;

use App\Models\Proposta;
use App\Models\User;

class PropostaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function view(User $user, Proposta $proposta): bool
    {
        return $user->can('leads.gerenciar')
            && $user->imobiliaria_id === $proposta->imobiliaria_id;
    }

    public function create(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function update(User $user, Proposta $proposta): bool
    {
        return $this->view($user, $proposta);
    }

    public function delete(User $user, Proposta $proposta): bool
    {
        return $this->view($user, $proposta);
    }
}
