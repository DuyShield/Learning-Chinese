<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SKILLS = ['LISTENING', 'SPEAKING', 'READING', 'WRITING'];

    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table): void {
            $table->string('topic', 100)->nullable();
            $table->json('skills_json')->nullable();
        });

        foreach (DB::table('exams')->select('id')->get() as $exam) {
            $skills = DB::table('questions')
                ->where('exam_id', $exam->id)
                ->whereIn('section', self::SKILLS)
                ->distinct()
                ->orderBy('section')
                ->pluck('section')
                ->all();

            DB::table('exams')->where('id', $exam->id)->update([
                'topic' => 'Tổng hợp',
                'skills_json' => json_encode(
                    $skills === [] ? self::SKILLS : $skills,
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
                ),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table): void {
            $table->dropColumn(['topic', 'skills_json']);
        });
    }
};
