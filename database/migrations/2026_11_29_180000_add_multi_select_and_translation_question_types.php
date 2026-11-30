<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const QUESTION_TYPES = "'MULTIPLE_CHOICE','TRUE_FALSE','FILL_BLANK','REORDER','WRITING','MULTI_SELECT','TRANSLATION'";

    private const LEGACY_QUESTION_TYPES = "'MULTIPLE_CHOICE','TRUE_FALSE','FILL_BLANK','REORDER','WRITING'";

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $table = DB::connection()->getTablePrefix().'questions';
        DB::statement("ALTER TABLE `{$table}` MODIFY `question_type` ENUM(".self::QUESTION_TYPES.") NOT NULL DEFAULT 'MULTIPLE_CHOICE'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $hasNewTypes = DB::table('questions')
            ->whereIn('question_type', ['MULTI_SELECT', 'TRANSLATION'])
            ->exists();
        if ($hasNewTypes) {
            throw new RuntimeException('Cannot remove question types while questions of those types still exist.');
        }

        $table = DB::connection()->getTablePrefix().'questions';
        DB::statement("ALTER TABLE `{$table}` MODIFY `question_type` ENUM(".self::LEGACY_QUESTION_TYPES.") NOT NULL DEFAULT 'MULTIPLE_CHOICE'");
    }
};
