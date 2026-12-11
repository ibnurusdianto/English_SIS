<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acquisitions', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn', 30)->nullable();
            $table->string('publisher', 150)->nullable();
            $table->string('category', 100)->default('Umum');
            $table->string('reading_level', 30)->default('Umum');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('estimated_price')->default(0);
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->text('reason')->nullable();
            $table->string('status', 30)->default('diajukan');
            $table->string('supplier', 150)->nullable();
            $table->date('expected_date')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->foreignId('book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('isbn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acquisitions');
    }
};
