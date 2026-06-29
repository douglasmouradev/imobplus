<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('corretor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('cpf_cnpj', 18)->nullable();
            $table->string('tipo', 30)->default('comprador');
            $table->text('observacoes')->nullable();
            $table->json('endereco')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'nome']);
            $table->index(['imobiliaria_id', 'corretor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
