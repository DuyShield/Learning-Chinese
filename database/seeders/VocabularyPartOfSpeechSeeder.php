<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VocabularyPartOfSpeechSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $rows = [];

        foreach (config('vocabulary.part_of_speech', []) as $index => $option) {
            $rows[] = [
                'value' => $option['value'],
                'label' => $option['label'],
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('vocabulary_part_of_speech_options')->upsert(
            $rows,
            ['value'],
            ['label', 'sort_order', 'updated_at'],
        );
    }
}
