<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table): void {
            $table->unsignedBigInteger('price')->default(50000)->after('available_stock');
            $table->decimal('rating_avg', 3, 2)->default(0)->after('description');
            $table->unsignedInteger('rating_count')->default(0)->after('rating_avg');
            $table->softDeletes();

            $table->index('reading_level');
            $table->index('deleted_at');
        });

        Schema::table('loans', function (Blueprint $table): void {
            $table->timestamp('reminder_sent_at')->nullable()->after('notes');
            $table->index('due_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->dropIndex(['due_date']);
            $table->dropIndex(['status']);
            $table->dropColumn('reminder_sent_at');
        });

        Schema::table('books', function (Blueprint $table): void {
            $table->dropIndex(['reading_level']);
            $table->dropIndex(['deleted_at']);
            $table->dropSoftDeletes();
            $table->dropColumn(['price', 'rating_avg', 'rating_count']);
        });
    }
};
