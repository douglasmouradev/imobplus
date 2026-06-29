<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('terms_accepted_at')->nullable()->after('email_verified_at');
            $table->string('privacy_version', 20)->nullable()->after('terms_accepted_at');
            $table->string('terms_accepted_ip', 45)->nullable()->after('privacy_version');
        });

        Schema::table('imobiliarias', function (Blueprint $table) {
            $table->timestamp('terms_accepted_at')->nullable()->after('trial_ends_at');
            $table->string('privacy_version', 20)->nullable()->after('terms_accepted_at');
            $table->string('terms_accepted_ip', 45)->nullable()->after('privacy_version');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->timestamp('consentimento_at')->nullable()->after('observacoes');
            $table->string('consentimento_ip', 45)->nullable()->after('consentimento_at');
            $table->string('consentimento_versao', 20)->nullable()->after('consentimento_ip');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['terms_accepted_at', 'privacy_version', 'terms_accepted_ip']);
        });

        Schema::table('imobiliarias', function (Blueprint $table) {
            $table->dropColumn(['terms_accepted_at', 'privacy_version', 'terms_accepted_ip']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['consentimento_at', 'consentimento_ip', 'consentimento_versao']);
        });
    }
};
