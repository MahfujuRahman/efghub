<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer sign-up (Phase 04): the customer number and the accepted terms version.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('customer_number', 20)->nullable()->unique()->after('id')->comment('Temporary format C000123 until decision D11');
            $table->string('terms_version', 40)->nullable()->after('password');
            $table->timestamp('terms_accepted_at')->nullable()->after('terms_version');
            $table->timestamp('last_login_at')->nullable()->after('terms_accepted_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['customer_number', 'terms_version', 'terms_accepted_at', 'last_login_at']);
        });
    }
};
