<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('topic', 100)->default('Chung');
            $table->boolean('is_published')->default(true);
            $table->index(['is_published', 'topic', 'order_index'], 'lessons_public_topic_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropIndex('lessons_public_topic_order_idx');
            $table->dropColumn(['topic', 'is_published']);
        });
    }
};
