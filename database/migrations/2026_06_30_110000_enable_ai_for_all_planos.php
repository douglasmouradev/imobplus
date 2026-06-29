<?php

use App\Models\Plano;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Plano::query()->each(function (Plano $plano) {
            $recursos = $plano->recursos ?? [];

            if (! in_array('ia_assistente', $recursos, true)) {
                $recursos[] = 'ia_assistente';
                $plano->update(['recursos' => $recursos]);
            }
        });
    }

    public function down(): void
    {
        // IA liberada para todos os planos — sem rollback
    }
};
