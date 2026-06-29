<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visita;
use App\Support\CorretorVisibility;

class VisitaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function view(User $user, Visita $visita): bool
    {
        return $user->can('leads.gerenciar')
            && $user->imobiliaria_id === $visita->imobiliaria_id
            && CorretorVisibility::canAccess($user, $visita->corretor_id);
    }

    public function create(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function update(User $user, Visita $visita): bool
    {
        return $this->view($user, $visita);
    }

    public function delete(User $user, Visita $visita): bool
    {
        return $this->view($user, $visita);
    }
}
