<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gamification_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('students')->cascadeOnDelete();
            $table->unsignedInteger('total_points')->default(0);
            $table->unsignedSmallInteger('level_number')->default(1);
            $table->unsignedSmallInteger('streak_days')->default(0);
            $table->date('last_activity_date')->nullable();
            $table->timestamps();

            $table->index('total_points');
        });

        Schema::create('point_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('source_type', 50);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->integer('points');
            $table->string('description', 255);
            $table->timestamps();

            $table->index(['student_id', 'created_at']);
        });

        Schema::create('badges', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->string('description', 255);
            $table->string('icon', 60)->default('bi-award');
            $table->string('color', 20)->default('warning');
            $table->unsignedInteger('points_required')->default(0);
            $table->boolean('is_elementary_friendly')->default(true);
            $table->timestamps();
        });

        Schema::create('student_badges', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained('badges')->cascadeOnDelete();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique(['student_id', 'badge_id']);
        });

        Schema::create('weekly_missions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->string('code', 50)->unique();
            $table->string('title', 150);
            $table->string('description', 255);
            $table->unsignedSmallInteger('target_count')->default(3);
            $table->string('metric_key', 50);
            $table->unsignedInteger('reward_points')->default(50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_missions');
        Schema::dropIfExists('student_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('gamification_profiles');
    }
};
