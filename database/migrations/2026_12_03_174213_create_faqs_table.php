<?php

use App\Enums\FaqCategoryEnum;
use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * FAQ page entries, grouped Individual / Corporate / Security / Deposits (Phase 03).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->enum('category', FaqCategoryEnum::getValuesForMigration())->comment(implode(', ', FaqCategoryEnum::getValuesForMigration()));
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', StatusEnum::getValuesForMigration())->default(StatusEnum::Active->value)->comment(implode(', ', StatusEnum::getValuesForMigration()));
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
