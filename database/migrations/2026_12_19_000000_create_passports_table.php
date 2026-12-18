<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passports', function (Blueprint $table) {
            $table->id();
            $table->string('passport_number')->unique();
            $table->string('familyname');
            $table->string('givenname');
            $table->string('father_name');
            $table->string('mother_name');
            $table->date('date_of_birth');
            $table->string('place_of_birth');
            $table->string('gender', 20);
            $table->string('nationality');
            $table->string('marital_status', 20)->default('Single');
            $table->string('spouse_name')->nullable();
            $table->string('occupation')->nullable();
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->string('place_of_issue');
            $table->string('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passports');
    }
};
