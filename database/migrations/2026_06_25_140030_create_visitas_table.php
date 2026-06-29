<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('imovel_id')->constrained('imoveis')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('corretor_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('agendada_para');
            $table->string('status', 20)->default('pendente');
            $table->text('notas')->nullable();
            $table->timestamp('confirmada_em')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'agendada_para']);
            $table->index(['corretor_id', 'agendada_para']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
