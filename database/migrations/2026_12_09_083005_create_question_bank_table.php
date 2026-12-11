<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_bank', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('question_type', 30);
            $table->string('skill', 20);
            $table->string('difficulty', 20)->default('medium');
            $table->text('question_text');
            $table->json('options')->nullable();
            $table->text('correct_answer');
            $table->string('audio_path')->nullable();
            $table->string('audio_name')->nullable();
            $table->decimal('points', 6, 2)->default(10);
            $table->text('explanation')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['course_id', 'skill']);
            $table->index(['question_type', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bank');
    }
};
