<?php

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home and segment hero cards (position = hero) and feature rows (position = feature).
 * social-cart-app's banner plus subtitle, button_text and segment for our hero card (Phase 03).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('button_text', 60)->nullable();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('link_url')->nullable();
            $table->enum('position', BannerPositionEnum::getValuesForMigration())->default(BannerPositionEnum::Hero->value)->comment(implode(', ', BannerPositionEnum::getValuesForMigration()));
            $table->enum('segment', BannerSegmentEnum::getValuesForMigration())->default(BannerSegmentEnum::Both->value)->comment(implode(', ', BannerSegmentEnum::getValuesForMigration()));
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->enum('status', StatusEnum::getValuesForMigration())->default(StatusEnum::Active->value)->comment(implode(', ', StatusEnum::getValuesForMigration()));
            $table->timestamps();
            $table->softDeletes();

            $table->index(['position', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
