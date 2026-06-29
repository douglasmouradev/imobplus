<?php

namespace App\Actions\Privacy;

use App\Models\Cliente;
use App\Models\Lead;
use App\Models\User;
use App\Support\CorretorVisibility;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteUserAccount
{
    public function __construct(
        private AnonymizeLead $anonymizeLead,
        private AnonymizeCliente $anonymizeCliente,
        private AnonymizeOrganizationData $anonymizeOrganization,
    ) {}

    public function execute(User $user, bool $confirmOrganizationDeletion = false): void
    {
        if ($user->isSuperAdmin()) {
            throw ValidationException::withMessages([
                'password' => 'Contas de administrador da plataforma não podem ser excluídas por este fluxo.',
            ]);
        }

        DB::transaction(function () use ($user, $confirmOrganizationDeletion) {
            if ($user->hasRole('dono')) {
                $otherUsers = User::query()
                    ->where('imobiliaria_id', $user->imobiliaria_id)
                    ->where('id', '!=', $user->id)
                    ->count();

                if ($otherUsers > 0 && ! $confirmOrganizationDeletion) {
                    throw ValidationException::withMessages([
                        'confirm_organization' => 'Como dono da imobiliária, você precisa confirmar a exclusão de toda a organização ou transferir a propriedade antes de excluir sua conta.',
                    ]);
                }

                if ($user->imobiliaria && $confirmOrganizationDeletion) {
                    $this->anonymizeOrganization->execute($user->imobiliaria);

                    return;
                }

                if ($user->imobiliaria) {
                    $user->imobiliaria->update(['ativo' => false]);
                }
            } else {
                $this->anonymizeUserOperationalData($user);
            }

            $this->deleteUserRecord($user);
        });
    }

    private function anonymizeUserOperationalData(User $user): void
    {
        $leads = Lead::query()->where('imobiliaria_id', $user->imobiliaria_id);
        CorretorVisibility::scope($leads, $user)->each(
            fn (Lead $lead) => $this->anonymizeLead->execute($lead)
        );

        $clientes = Cliente::query()->where('imobiliaria_id', $user->imobiliaria_id);
        CorretorVisibility::scope($clientes, $user)->each(
            fn (Cliente $cliente) => $this->anonymizeCliente->execute($cliente)
        );
    }

    private function deleteUserRecord(User $user): void
    {
        $userId = $user->getKey();
        $user->syncRoles([]);
        DB::table('sessions')->where('user_id', $userId)->delete();
        User::query()->whereKey($userId)->delete();
    }
}
