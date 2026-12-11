<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_attendances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tutor_id')->constrained('tutors')->cascadeOnDelete();
            $table->foreignId('class_session_id')->nullable()->constrained('class_sessions')->nullOnDelete();
            $table->date('attendance_date');
            $table->string('status', 20)->default('hadir');
            $table->string('mode', 20)->default('manual');
            $table->timestamp('check_in_at')->nullable();
            $table->string('selfie_path')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('distance_meters')->nullable();
            $table->boolean('is_within_radius')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tutor_id', 'attendance_date']);
            $table->index(['attendance_date', 'status']);
            $table->index(['tutor_id', 'class_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_attendances');
    }
};
