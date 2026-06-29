<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imoveis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('corretor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('titulo');
            $table->string('slug');
            $table->string('tipo', 30);
            $table->string('finalidade', 20);
            $table->string('status', 20)->default('disponivel');
            $table->text('descricao')->nullable();
            $table->decimal('valor', 15, 2);
            $table->decimal('area_m2', 10, 2)->nullable();
            $table->unsignedTinyInteger('quartos')->nullable();
            $table->unsignedTinyInteger('banheiros')->nullable();
            $table->unsignedTinyInteger('vagas')->nullable();
            $table->json('endereco');
            $table->json('caracteristicas')->nullable();
            $table->string('video_url')->nullable();
            $table->string('tour_virtual_url')->nullable();
            $table->timestamp('publicado_em')->nullable();
            $table->timestamps();

            $table->unique(['imobiliaria_id', 'slug']);
            $table->index(['imobiliaria_id', 'status', 'finalidade']);
            $table->index(['imobiliaria_id', 'valor']);
        });

        Schema::create('imovel_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imovel_id')->constrained('imoveis')->cascadeOnDelete();
            $table->string('caminho');
            $table->string('legenda')->nullable();
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->boolean('capa')->default(false);
            $table->timestamps();

            $table->index(['imovel_id', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imovel_fotos');
        Schema::dropIfExists('imoveis');
    }
};
