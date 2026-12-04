<?php

use App\Enums\BannerPositionEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the `card` position: the text columns of "Advice and products" on the home and segment pages.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $table->enum('position', BannerPositionEnum::getValuesForMigration())
                ->default(BannerPositionEnum::Hero->value)
                ->comment(implode(', ', BannerPositionEnum::getValuesForMigration()))
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $table->enum('position', [BannerPositionEnum::Hero->value, BannerPositionEnum::Feature->value])
                ->default(BannerPositionEnum::Hero->value)
                ->comment('hero, feature')
                ->change();
        });
    }
};
