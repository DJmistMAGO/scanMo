<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'question',
        'choices',
        'answer_type',
        'correct_answer_index',
        'correct_answer_indices',
        'correct_answer_text',
        'explanation',
        'points',
        'timer_seconds',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'choices' => 'array',
            'correct_answer_index' => 'integer',
            'correct_answer_indices' => 'array',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ParticipantAnswer::class);
    }
}
