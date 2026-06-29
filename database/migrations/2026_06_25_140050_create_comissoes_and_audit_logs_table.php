<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comissoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('corretor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('contrato_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('valor', 12, 2);
            $table->decimal('percentual', 5, 2)->nullable();
            $table->string('status_pagamento', 20)->default('pendente');
            $table->date('vencimento')->nullable();
            $table->date('pago_em')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'status_pagamento']);
            $table->index(['corretor_id', 'status_pagamento']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('imobiliaria_id')->nullable()->constrained()->nullOnDelete();
            $table->string('acao');
            $table->string('alvo_type')->nullable();
            $table->unsignedBigInteger('alvo_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('comissoes');
    }
};
