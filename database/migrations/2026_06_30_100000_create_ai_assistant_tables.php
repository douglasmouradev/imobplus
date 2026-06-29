<?php

use App\Models\Plano;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_assistant_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20);
            $table->text('content');
            $table->string('contexto', 40)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        foreach (['profissional', 'enterprise'] as $slug) {
            $plano = Plano::query()->where('slug', $slug)->first();

            if (! $plano) {
                continue;
            }

            $recursos = $plano->recursos ?? [];

            if (! in_array('ia_assistente', $recursos, true)) {
                $recursos[] = 'ia_assistente';
                $plano->update(['recursos' => $recursos]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_assistant_messages');

        foreach (['profissional', 'enterprise'] as $slug) {
            $plano = Plano::query()->where('slug', $slug)->first();

            if (! $plano) {
                continue;
            }

            $recursos = array_values(array_filter(
                $plano->recursos ?? [],
                fn (string $r) => $r !== 'ia_assistente',
            ));

            $plano->update(['recursos' => $recursos]);
        }
    }
};
