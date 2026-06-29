<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imobiliarias', function (Blueprint $table) {
            $table->timestamp('dominio_custom_verified_at')->nullable()->after('dominio_custom');
        });

        Schema::create('consentimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->string('email')->nullable();
            $table->string('finalidade');
            $table->string('versao', 32);
            $table->timestamp('consentido_em');
            $table->string('ip_address', 45)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consentimentos');

        Schema::table('imobiliarias', function (Blueprint $table) {
            $table->dropColumn('dominio_custom_verified_at');
        });
    }
};
