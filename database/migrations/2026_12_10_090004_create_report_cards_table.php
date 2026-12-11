<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_cards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('period_label', 80);
            $table->string('academic_year', 20);
            $table->decimal('attendance_rate', 5, 2)->default(0);
            $table->decimal('average_grade', 5, 2)->default(0);
            $table->decimal('listening_score', 5, 2)->default(0);
            $table->decimal('speaking_score', 5, 2)->default(0);
            $table->decimal('reading_score', 5, 2)->default(0);
            $table->decimal('writing_score', 5, 2)->default(0);
            $table->text('tutor_comment')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['academic_year', 'period_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cards');
    }
};
