<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Generic key-value store for admin-editable settings (branding, general contact
 * details): one flat table, so a new settings screen only needs a new group/key,
 * never a new migration (social-cart-app pattern).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 60);
            $table->string('key', 100);
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string')->comment('string|boolean|integer|text — cast hint for the repository layer');
            $table->boolean('is_public')->default(false)->comment('safe to expose to a non-admin client');
            $table->timestamps();

            $table->unique(['group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
