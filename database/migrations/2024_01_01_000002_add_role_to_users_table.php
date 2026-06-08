<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['Admin', 'Author', 'Editor', 'Reviewer'])->default('Author')->after('id');
            $table->boolean('is_active')->default(true)->after('email_verified_at');
            $table->dateTime('last_login_at')->nullable()->after('is_active');
            $table->softDeletes();
            
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'last_login_at']);
            $table->dropSoftDeletes();
        });
    }
};
