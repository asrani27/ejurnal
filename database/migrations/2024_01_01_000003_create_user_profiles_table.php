<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('institution', 255)->nullable();
            $table->string('department', 255)->nullable();
            $table->string('academic_role', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->longText('biography')->nullable();
            $table->string('photo', 255)->nullable();
            $table->string('header_image', 255)->nullable();
            $table->string('language', 50)->default('id');
            $table->boolean('notification_email')->default(true);
            $table->boolean('notification_push')->default(true);
            $table->boolean('notification_weekly')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
