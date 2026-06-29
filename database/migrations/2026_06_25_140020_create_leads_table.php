<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('imovel_id')->nullable()->constrained('imoveis')->nullOnDelete();
            $table->foreignId('corretor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('origem', 30)->default('site');
            $table->string('estagio', 30)->default('novo');
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'estagio']);
            $table->index(['imobiliaria_id', 'corretor_id']);
        });

        Schema::create('lead_interacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tipo', 30);
            $table->text('conteudo');
            $table->timestamp('realizada_em');
            $table->timestamps();

            $table->index(['lead_id', 'realizada_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_interacoes');
        Schema::dropIfExists('leads');
    }
};
