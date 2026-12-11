<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('levels')->restrictOnDelete();
            $table->string('student_code', 30)->unique();
            $table->string('grade_label', 30)->nullable();
            $table->string('school_name', 150)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('status', 20)->default('active');
            $table->date('joined_at')->nullable();
            $table->timestamps();

            $table->index(['level_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
