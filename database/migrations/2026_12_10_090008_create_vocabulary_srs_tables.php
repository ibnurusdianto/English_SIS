<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vocab_cards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('word', 100);
            $table->string('phonetic', 100)->nullable();
            $table->string('meaning_id', 255);
            $table->text('example_sentence')->nullable();
            $table->string('difficulty', 20)->default('easy');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['level_id', 'difficulty']);
            $table->index(['course_id', 'difficulty']);
        });

        Schema::create('vocab_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('vocab_card_id')->constrained('vocab_cards')->cascadeOnDelete();
            $table->unsignedSmallInteger('repetition')->default(0);
            $table->unsignedSmallInteger('interval_days')->default(1);
            $table->decimal('ease_factor', 4, 2)->default(2.50);
            $table->unsignedTinyInteger('last_quality')->nullable();
            $table->timestamp('next_review_at');
            $table->timestamp('last_reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'vocab_card_id']);
            $table->index(['student_id', 'next_review_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocab_progress');
        Schema::dropIfExists('vocab_cards');
    }
};
