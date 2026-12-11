<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weedings', function (Blueprint $table): void {
            $table->id();
            $table->string('batch_code', 50);
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->date('weeding_date');
            $table->unsignedInteger('quantity')->default(1);
            $table->string('reason', 40);
            $table->string('condition_note', 200);
            $table->string('action', 30);
            $table->foreignId('officer_id')->constrained('users')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('batch_code');
            $table->index('weeding_date');
            $table->index('reason');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weedings');
    }
};
