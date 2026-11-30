<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('translation_histories', function (Blueprint $table): void {
            $table->text('translated_pinyin')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('translation_histories', function (Blueprint $table): void {
            $table->dropColumn('translated_pinyin');
        });
    }
};
