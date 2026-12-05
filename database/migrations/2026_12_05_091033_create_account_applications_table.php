<?php

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationStatusEnum;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Account applications (SPEC §5, §8). The answers of every step are kept encrypted in
 * `data` (personal and company details are sensitive); only what lists and filters
 * need is a column of its own.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('reference', 30)->nullable()->unique()->comment('Given on submit; temporary format until D11');
            $table->enum('type', AccountTypeEnum::getValuesForMigration());
            $table->enum('status', ApplicationStatusEnum::getValuesForMigration())->default(ApplicationStatusEnum::Draft->value)->index();
            $table->string('current_step', 40)->nullable()->comment('Last step the customer saved, to resume there');
            $table->longText('data')->nullable()->comment('Encrypted JSON: answers per step');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_applications');
    }
};
