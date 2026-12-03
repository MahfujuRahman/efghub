<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Uploaded files (logo, favicon, banner images) on the public disk (social-cart-app pattern).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('storage', 30)->default('local')->comment('Storage location: local, Wasabi, Amazon S3');
            $table->string('src')->comment('Direct URL or source path to the media');
            $table->string('path')->comment('Original file path');
            $table->string('extension', 10)->nullable()->comment('File extension, e.g., jpg, mp4');
            $table->string('size')->nullable()->comment('File size');
            $table->string('type', 50)->nullable()->comment('Type of media: image, file, video, audio, pdf, doc etc.');
            $table->string('original_file')->nullable()->comment('Original filename');
            $table->longText('variants')->nullable()->comment('Serialized data for different versions/resolutions of the media');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
