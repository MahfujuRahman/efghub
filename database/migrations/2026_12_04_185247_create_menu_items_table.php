<?php

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Website menu links (header menus, "How can we help?" tiles, footer columns), edited in
 * Admin → Website → Menus. `url` is a site path ("/faq") or an http(s), mailto or tel link.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->enum('location', MenuLocationEnum::getValuesForMigration())->comment(implode(', ', MenuLocationEnum::getValuesForMigration()));
            $table->string('label', 80);
            $table->string('url');
            $table->string('icon', 30)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', StatusEnum::getValuesForMigration())->default(StatusEnum::Active->value)->comment(implode(', ', StatusEnum::getValuesForMigration()));
            $table->timestamps();

            $table->index(['location', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
