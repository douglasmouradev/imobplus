<?php

namespace App\Actions\Privacy;

use App\Models\Cliente;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnonymizeOrganizationData
{
    public function __construct(
        private AnonymizeLead $anonymizeLead,
        private AnonymizeCliente $anonymizeCliente,
    ) {}

    public function execute(Imobiliaria $imobiliaria): void
    {
        DB::transaction(function () use ($imobiliaria) {
            Lead::withoutGlobalScopes()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->each(fn (Lead $lead) => $this->anonymizeLead->execute($lead));

            Cliente::withoutGlobalScopes()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->each(fn (Cliente $cliente) => $this->anonymizeCliente->execute($cliente));

            Imovel::withoutGlobalScopes()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->update(['publicado_em' => null]);

            $userIds = User::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->pluck('id');

            DB::table('sessions')->whereIn('user_id', $userIds)->delete();

            User::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->each(function (User $member) {
                    $member->syncRoles([]);
                    $member->delete();
                });

            $imobiliaria->update([
                'ativo' => false,
                'email' => 'desativada+'.$imobiliaria->id.'@anonimizado.local',
                'telefone' => null,
                'cnpj' => null,
            ]);
        });
    }
}
