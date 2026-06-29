<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('imobiliaria_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->unique(['imobiliaria_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['imobiliaria_id', 'email']);
            $table->dropConstrainedForeignId('imobiliaria_id');
        });
    }
};
