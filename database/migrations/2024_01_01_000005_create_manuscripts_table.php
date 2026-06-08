<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manuscripts', function (Blueprint $table) {
            $table->id();
            $table->string('manuscript_no', 50)->unique();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 255);
            $table->longText('abstract');
            $table->date('submission_date')->nullable();
            $table->enum('review_type', ['single_blind', 'double_blind'])->default('single_blind');
            $table->boolean('open_access')->default(true);
            $table->decimal('plagiarism_score', 5, 2)->nullable();
            $table->decimal('citation_score', 5, 2)->nullable();
            $table->enum('status', ['draft', 'submitted', 'under_review', 'revision_required', 'approved', 'rejected', 'published'])->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('manuscript_no');
            $table->index('status');
            $table->index('author_id');
            $table->index('editor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manuscripts');
    }
};
