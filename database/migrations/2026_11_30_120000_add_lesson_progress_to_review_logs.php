<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('review_logs', function (Blueprint $table): void {
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->cascadeOnDelete();
            $table->index(['user_id', 'lesson_id', 'created_at'], 'review_logs_user_lesson_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('review_logs', function (Blueprint $table): void {
            $table->dropIndex('review_logs_user_lesson_created_idx');
            $table->dropForeign(['lesson_id']);
            $table->dropColumn('lesson_id');
        });
    }
};
