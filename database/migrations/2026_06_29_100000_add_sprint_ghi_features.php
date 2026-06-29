<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('preferencias_notificacao')->nullable()->after('privacy_version');
        });

        Schema::table('imoveis', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('bairro');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->index(['imobiliaria_id', 'status', 'publicado_em']);
            $table->index(['cidade', 'bairro']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index(['imobiliaria_id', 'estagio', 'updated_at']);
        });

        Schema::create('portal_feed_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imobiliaria_id')->constrained()->cascadeOnDelete();
            $table->string('evento', 40);
            $table->unsignedInteger('imoveis_count')->default(0);
            $table->unsignedInteger('erros_count')->default(0);
            $table->json('detalhes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['imobiliaria_id', 'created_at']);
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('method', 20);
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('disk', 20)->default('local');
            $table->string('remote_path')->nullable();
            $table->boolean('sucesso')->default(true);
            $table->text('erro')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('portal_feed_logs');

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['imobiliaria_id', 'estagio', 'updated_at']);
        });

        Schema::table('imoveis', function (Blueprint $table) {
            $table->dropIndex(['imobiliaria_id', 'status', 'publicado_em']);
            $table->dropIndex(['cidade', 'bairro']);
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('preferencias_notificacao');
        });
    }
};
