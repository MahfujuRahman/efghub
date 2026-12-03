<?php

use App\Enums\PageStatusEnum;
use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Website content pages (About, Services, How to open an account, Security, Privacy,
 * Terms, Install the app), edited in the admin CMS (Phase 03, social-cart-app pattern).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->enum('status', PageStatusEnum::getValuesForMigration())->default(PageStatusEnum::Draft->value)->comment(implode(', ', PageStatusEnum::getValuesForMigration()));
            $table->foreignIdFor(Admin::class, 'created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignIdFor(Admin::class, 'updated_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
