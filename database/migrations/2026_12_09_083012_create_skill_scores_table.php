<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->cascadeOnDelete();
            $table->string('skill', 20);
            $table->decimal('average_score', 5, 2)->default(0);
            $table->unsignedSmallInteger('assessments_count')->default(0);
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->unique(['student_id', 'course_id', 'skill']);
            $table->index(['student_id', 'skill']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_scores');
    }
};
