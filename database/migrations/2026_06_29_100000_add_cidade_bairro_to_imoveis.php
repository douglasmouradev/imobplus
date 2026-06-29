<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imoveis', function (Blueprint $table) {
            $table->string('cidade', 80)->nullable()->after('endereco');
            $table->string('bairro', 80)->nullable()->after('cidade');
            $table->index(['imobiliaria_id', 'cidade']);
            $table->index(['imobiliaria_id', 'bairro']);
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::table('imoveis')->orderBy('id')->chunkById(200, function ($imoveis) {
                foreach ($imoveis as $imovel) {
                    $endereco = json_decode($imovel->endereco ?? '{}', true) ?: [];
                    DB::table('imoveis')->where('id', $imovel->id)->update([
                        'cidade' => $endereco['cidade'] ?? null,
                        'bairro' => $endereco['bairro'] ?? null,
                    ]);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('imoveis', function (Blueprint $table) {
            $table->dropIndex(['imobiliaria_id', 'cidade']);
            $table->dropIndex(['imobiliaria_id', 'bairro']);
            $table->dropColumn(['cidade', 'bairro']);
        });
    }
};
