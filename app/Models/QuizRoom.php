<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizRoom extends Model
{
    protected $fillable = [
        'quiz_id',
        'teacher_id',
        'code',
        'status',
        'current_question',
        'auto_advance',
        'show_results',
        'question_started_at',
        'started_at',
        'ended_at',
        'hidden_at',
    ];

    protected function casts(): array
    {
        return [
            'auto_advance' => 'boolean',
            'show_results' => 'boolean',
            'question_started_at' => 'datetime',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'hidden_at' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(RoomParticipant::class)->orderByDesc('score');
    }
}
