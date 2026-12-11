<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('title', 200);
            $table->string('author', 150);
            $table->string('category', 80);
            $table->string('isbn', 30)->nullable();
            $table->string('publisher', 150)->nullable();
            $table->unsignedSmallInteger('published_year')->nullable();
            $table->string('reading_level', 50)->nullable();
            $table->unsignedSmallInteger('total_stock')->default(1);
            $table->unsignedSmallInteger('available_stock')->default(1);
            $table->string('location', 100)->nullable();
            $table->string('cover_path')->nullable();
            $table->string('status', 20)->default('available');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['title', 'author']);
            $table->index(['category', 'status']);
            $table->index('isbn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
