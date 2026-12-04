<?php

use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Staff accounts for the admin portal (SPEC §13.G, PROP §5). Kept apart from
 * customer `users` so the two sign-ins can never cross. The two-factor
 * columns are filled when admin MFA is switched on (SPEC §15, Phase 11).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150)->unique();
            $table->string('phone', 30)->nullable();
            $table->string('password');
            $table->timestamp('password_changed_at')->nullable();
            $table->text('two_factor_secret')->nullable()->comment('encrypted');
            $table->text('two_factor_recovery_codes')->nullable()->comment('encrypted json of hashed one-time codes');
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->unsignedBigInteger('two_factor_last_step')->nullable()->comment('last 30-second step accepted, so a code cannot be used twice');
            $table->enum('status', StatusEnum::getValuesForMigration())->default(StatusEnum::Active->value)->comment(implode(', ', StatusEnum::getValuesForMigration()));
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
