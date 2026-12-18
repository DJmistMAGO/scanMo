<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomParticipant extends Model
{
    protected $fillable = [
        'quiz_room_id',
        'nickname',
        'avatar',
        'session_key',
        'score',
        'correct_answers',
        'total_response_time_ms',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(QuizRoom::class, 'quiz_room_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ParticipantAnswer::class);
    }
}
