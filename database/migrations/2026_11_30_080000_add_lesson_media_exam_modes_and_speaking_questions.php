<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const QUESTION_SECTIONS = "'VOCAB','LISTENING','SPEAKING','READING','WRITING'";

    private const QUESTION_TYPES = "'MULTIPLE_CHOICE','TRUE_FALSE','FILL_BLANK','REORDER','WRITING','MULTI_SELECT','TRANSLATION','SPEAKING'";

    private const LEGACY_QUESTION_SECTIONS = "'VOCAB','LISTENING','READING','WRITING'";

    private const LEGACY_QUESTION_TYPES = "'MULTIPLE_CHOICE','TRUE_FALSE','FILL_BLANK','REORDER','WRITING','MULTI_SELECT','TRANSLATION'";

    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table): void {
            $table->json('images_json')->nullable();
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->string('document_mime', 100)->nullable();
            $table->unsignedInteger('document_size')->nullable();
        });

        Schema::table('exams', function (Blueprint $table): void {
            $table->string('exam_type', 20)->default('MOCK_TEST')->after('title');
        });

        if (DB::getDriverName() === 'mysql') {
            $table = DB::connection()->getTablePrefix().'questions';
            DB::statement("ALTER TABLE `{$table}` MODIFY `section` ENUM(".self::QUESTION_SECTIONS.") NOT NULL");
            DB::statement("ALTER TABLE `{$table}` MODIFY `question_type` ENUM(".self::QUESTION_TYPES.") NOT NULL DEFAULT 'MULTIPLE_CHOICE'");
        }
    }

    public function down(): void
    {
        if (DB::table('questions')->where('section', 'SPEAKING')->orWhere('question_type', 'SPEAKING')->exists()) {
            throw new RuntimeException('Cannot remove speaking question support while speaking questions still exist.');
        }

        if (DB::getDriverName() === 'mysql') {
            $table = DB::connection()->getTablePrefix().'questions';
            DB::statement("ALTER TABLE `{$table}` MODIFY `section` ENUM(".self::LEGACY_QUESTION_SECTIONS.") NOT NULL");
            DB::statement("ALTER TABLE `{$table}` MODIFY `question_type` ENUM(".self::LEGACY_QUESTION_TYPES.") NOT NULL DEFAULT 'MULTIPLE_CHOICE'");
        }

        Schema::table('lessons', function (Blueprint $table): void {
            $table->dropColumn(['images_json', 'document_path', 'document_name', 'document_mime', 'document_size']);
        });

        Schema::table('exams', function (Blueprint $table): void {
            $table->dropColumn('exam_type');
        });
    }
};
