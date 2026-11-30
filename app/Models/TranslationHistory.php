<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'source_language',
    'target_language',
    'source_text',
    'translated_text',
    'translated_pinyin',
    'source_file_name',
])]
class TranslationHistory extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
