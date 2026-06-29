<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;
use App\Support\CorretorVisibility;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('leads.ver');
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->can('leads.ver')
            && $user->imobiliaria_id === $lead->imobiliaria_id
            && CorretorVisibility::canAccess($user, $lead->corretor_id);
    }

    public function create(User $user): bool
    {
        return $user->can('leads.gerenciar');
    }

    public function update(User $user, Lead $lead): bool
    {
        return $user->can('leads.gerenciar')
            && $user->imobiliaria_id === $lead->imobiliaria_id
            && CorretorVisibility::canAccess($user, $lead->corretor_id);
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->can('leads.gerenciar')
            && $user->imobiliaria_id === $lead->imobiliaria_id
            && CorretorVisibility::canAccess($user, $lead->corretor_id);
    }
}
