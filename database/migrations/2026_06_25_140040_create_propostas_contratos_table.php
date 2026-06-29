<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('propostas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('imovel_id')->constrained('imoveis')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->decimal('valor_proposto', 15, 2);
            $table->string('status', 20)->default('rascunho');
            $table->string('pdf_path')->nullable();
            $table->json('negociacao')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'status']);
        });

        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('proposta_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tipo', 20);
            $table->json('campos_dinamicos')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('status', 20)->default('rascunho');
            $table->date('inicio')->nullable();
            $table->date('fim')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
        Schema::dropIfExists('propostas');
    }
};
