<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imoveis', function (Blueprint $table) {
            $table->index(['imobiliaria_id', 'publicado_em'], 'imoveis_tenant_publicado_idx');
        });

        Schema::table('planos', function (Blueprint $table) {
            $table->index('stripe_price_id');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index(['imobiliaria_id', 'updated_at'], 'leads_tenant_updated_idx');
        });
    }

    public function down(): void
    {
        Schema::table('imoveis', function (Blueprint $table) {
            $table->dropIndex('imoveis_tenant_publicado_idx');
        });

        Schema::table('planos', function (Blueprint $table) {
            $table->dropIndex(['stripe_price_id']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('leads_tenant_updated_idx');
        });
    }
};
