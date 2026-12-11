<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_components', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('category', 20)->default('tugas');
            $table->decimal('weight', 5, 2)->default(0);
            $table->decimal('max_score', 6, 2)->default(100);
            $table->date('assessed_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['class_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_components');
    }
};
