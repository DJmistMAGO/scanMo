<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantAnswer extends Model
{
    protected $fillable = [
        'room_participant_id',
        'question_id',
        'selected_answer_index',
        'selected_answer_indices',
        'selected_answer_text',
        'is_correct',
        'points',
        'response_time_ms',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'selected_answer_indices' => 'array',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(RoomParticipant::class, 'room_participant_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
