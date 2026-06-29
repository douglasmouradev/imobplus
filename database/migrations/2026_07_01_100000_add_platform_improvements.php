<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imovel_portal_syncs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('imovel_id')->constrained('imoveis')->cascadeOnDelete();
            $table->string('portal', 30);
            $table->string('status', 20)->default('pending');
            $table->string('external_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['imovel_id', 'portal']);
            $table->index(['imobiliaria_id', 'portal', 'status']);
        });

        Schema::create('lead_automation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->string('nome', 120);
            $table->string('trigger_event', 40);
            $table->json('trigger_config')->nullable();
            $table->string('action', 40);
            $table->json('action_config')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['imobiliaria_id', 'ativo', 'trigger_event']);
        });

        Schema::create('lead_automation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rule_id')->nullable()->constrained('lead_automation_rules')->nullOnDelete();
            $table->string('action', 40);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('saved_searches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nome', 80);
            $table->string('tipo', 20);
            $table->json('filtros');
            $table->timestamps();

            $table->index(['user_id', 'tipo']);
        });

        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tipo', 30);
            $table->unsignedInteger('tokens_estimados')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['imobiliaria_id', 'created_at']);
        });

        $this->seedAutomationRules();
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_usage_logs');
        Schema::dropIfExists('saved_searches');
        Schema::dropIfExists('lead_automation_logs');
        Schema::dropIfExists('lead_automation_rules');
        Schema::dropIfExists('imovel_portal_syncs');
    }

    private function seedAutomationRules(): void
    {
        if (! Schema::hasTable('imobiliarias') || ! Schema::hasTable('lead_automation_rules')) {
            return;
        }

        $sla = (int) config('imobplus.lead_sla_hours', 24);

        foreach (\Illuminate\Support\Facades\DB::table('imobiliarias')->pluck('id') as $imobiliariaId) {
            if (\Illuminate\Support\Facades\DB::table('lead_automation_rules')->where('imobiliaria_id', $imobiliariaId)->exists()) {
                continue;
            }

            \Illuminate\Support\Facades\DB::table('lead_automation_rules')->insert([
                [
                    'imobiliaria_id' => $imobiliariaId,
                    'nome' => 'Atribuir corretor automaticamente',
                    'trigger_event' => 'lead_created',
                    'trigger_config' => null,
                    'action' => 'assign_round_robin',
                    'action_config' => null,
                    'ativo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'imobiliaria_id' => $imobiliariaId,
                    'nome' => 'Alertar gerente em lead parado',
                    'trigger_event' => 'lead_stale',
                    'trigger_config' => json_encode(['hours' => $sla]),
                    'action' => 'notify_manager',
                    'action_config' => null,
                    'ativo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
};
