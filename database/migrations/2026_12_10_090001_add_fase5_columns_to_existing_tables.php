<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->string('qr_token', 64)->nullable()->after('student_code');
            $table->string('rfid_code', 64)->nullable()->after('qr_token');

            $table->unique('qr_token');
            $table->unique('rfid_code');
        });

        Schema::table('class_sessions', function (Blueprint $table): void {
            $table->string('live_meeting_url', 500)->nullable()->after('room');
        });

        Schema::table('materials', function (Blueprint $table): void {
            $table->string('video_url', 500)->nullable()->after('external_url');
        });

        Schema::table('material_progress', function (Blueprint $table): void {
            $table->unsignedInteger('time_spent_seconds')->default(0)->after('completed_at');
        });

        Schema::table('submissions', function (Blueprint $table): void {
            $table->string('audio_recording_path')->nullable()->after('file_name');
            $table->string('audio_recording_name')->nullable()->after('audio_recording_path');
            $table->string('ai_assessment_status', 30)->nullable()->after('feedback');
            $table->text('ai_assessment_notes')->nullable()->after('ai_assessment_status');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table): void {
            $table->dropColumn([
                'audio_recording_path',
                'audio_recording_name',
                'ai_assessment_status',
                'ai_assessment_notes',
            ]);
        });

        Schema::table('material_progress', function (Blueprint $table): void {
            $table->dropColumn('time_spent_seconds');
        });

        Schema::table('materials', function (Blueprint $table): void {
            $table->dropColumn('video_url');
        });

        Schema::table('class_sessions', function (Blueprint $table): void {
            $table->dropColumn('live_meeting_url');
        });

        Schema::table('students', function (Blueprint $table): void {
            $table->dropUnique(['qr_token']);
            $table->dropUnique(['rfid_code']);
            $table->dropColumn(['qr_token', 'rfid_code']);
        });
    }
};
