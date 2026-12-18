<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passport_job_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passport_id')->constrained()->cascadeOnDelete();
            $table->string('job_type', 100);
            $table->timestamps();
            $table->unique(['passport_id', 'job_type']);
            $table->index('job_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passport_job_interests');
    }
};
