<?php

use App\Models\AccountApplication;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * E-signature evidence (SPEC §7): who signed which agreement text, how, when and from where.
 * The agreement text is kept as signed, so a later edit of the page does not change it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AccountApplication::class)->unique()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('agreement_version', 40);
            $table->char('agreement_hash', 64)->comment('SHA-256 of the agreement text');
            $table->longText('agreement_text');
            $table->string('signer_name');
            $table->foreignId('signature_media_id')->constrained('media')->comment('Drawn signature (PNG), encrypted on the kyc disk');
            $table->foreignId('pdf_media_id')->nullable()->constrained('media')->comment('Signed copy (PDF), encrypted on the kyc disk');
            $table->text('consent_text');
            $table->timestamp('signed_at');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_signatures');
    }
};
