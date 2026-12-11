<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guestbook_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('affiliation', 150);
            $table->string('purpose', 200);
            $table->timestamp('visited_at');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('visited_at');
            $table->index('purpose');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guestbook_entries');
    }
};
