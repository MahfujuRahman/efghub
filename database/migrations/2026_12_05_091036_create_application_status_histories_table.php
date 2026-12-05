<?php

use App\Enums\ApplicationStatusEnum;
use App\Models\AccountApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every status change of an application: who, when, from → to, note (SPEC §8).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AccountApplication::class)->constrained()->cascadeOnDelete();
            $table->enum('from_status', ApplicationStatusEnum::getValuesForMigration())->nullable();
            $table->enum('to_status', ApplicationStatusEnum::getValuesForMigration());
            $table->string('actor_type', 10)->comment('user or admin');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_histories');
    }
};
