<?php

use App\Enums\ApplicationDocumentTypeEnum;
use App\Enums\DocumentStatusEnum;
use App\Models\AccountApplication;
use App\Models\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * KYC documents (SPEC §6). The file itself is encrypted on the private `kyc` disk; the
 * Media row keeps its name, type and size (social-cart-app KycDocument pattern).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AccountApplication::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Media::class)->constrained('media')->cascadeOnDelete();
            $table->enum('document_type', ApplicationDocumentTypeEnum::getValuesForMigration());
            $table->enum('status', DocumentStatusEnum::getValuesForMigration())->default(DocumentStatusEnum::Pending->value);
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};
