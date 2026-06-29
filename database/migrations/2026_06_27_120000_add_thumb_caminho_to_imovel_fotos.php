<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imovel_fotos', function (Blueprint $table) {
            $table->string('thumb_caminho')->nullable()->after('caminho');
        });
    }

    public function down(): void
    {
        Schema::table('imovel_fotos', function (Blueprint $table) {
            $table->dropColumn('thumb_caminho');
        });
    }
};
