<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passport_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passport_id')->constrained()->cascadeOnDelete();
            $table->string('file_type', 100);
            $table->string('path');
            $table->string('original_name');
            $table->timestamps();
        });

        Schema::create('passport_video_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passport_id')->constrained()->cascadeOnDelete();
            $table->string('url', 2048);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passport_video_links');
        Schema::dropIfExists('passport_files');
    }
};
