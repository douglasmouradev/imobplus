<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropPrimary(['email']);
            $table->foreignId('imobiliaria_id')->after('email')->constrained()->cascadeOnDelete();
            $table->primary(['email', 'imobiliaria_id']);
        });
    }

    public function down(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropForeign(['imobiliaria_id']);
            $table->dropPrimary(['email', 'imobiliaria_id']);
            $table->dropColumn('imobiliaria_id');
            $table->string('email')->primary()->change();
        });
    }
};
