<?php

namespace App\Http\Controllers;

use App\Models\QuizRoom;
use App\Models\RoomParticipant;
use App\Models\ParticipantAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function joinForm(Request $request): View
    {
        return view('student.join', [
            'code' => strtoupper((string) $request->query('code', '')),
        ]);
    }

    public function join(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:6'],
            'nickname' => ['required', 'string', 'max:30'],
            'avatar' => ['nullable', 'string', 'max:30'],
        ]);

        $room = QuizRoom::where('code', strtoupper($data['code']))
            ->whereIn('status', ['waiting', 'live', 'paused'])
            ->first();

        if (! $room) {
            return back()->withErrors(['code' => 'Room not found or no longer active.'])->withInput();
        }

        $participant = RoomParticipant::create([
            'quiz_room_id' => $room->id,
            'nickname' => $data['nickname'],
            'avatar' => $data['avatar'] ?? 'owl',
            'session_key' => bin2hex(random_bytes(16)),
        ]);

        $request->session()->put('participant_id', $participant->id);

        return redirect()->route('play.show', $room);
    }

    public function play(QuizRoom $room): View
    {
        $participant = RoomParticipant::find(session('participant_id'));
        abort_unless($participant && $participant->quiz_room_id === $room->id, 403);

        $question = $room->quiz->questions()->orderBy('position')->skip($room->current_question)->first();

        return view('student.play', compact('room', 'participant', 'question'));
    }

    public function answer(Request $request, QuizRoom $room): RedirectResponse
    {
        $participant = RoomParticipant::find(session('participant_id'));
        abort_unless($participant && $participant->quiz_room_id === $room->id, 403);

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_answer_index' => ['required', 'integer', 'between:0,3'],
            'response_time_ms' => ['nullable', 'integer', 'min:0'],
        ]);

        $question = $room->quiz->questions()
            ->whereKey($data['question_id'])
            ->firstOrFail();

        $elapsedSeconds = $room->question_started_at
            ? max(0, now()->getTimestamp() - $room->question_started_at->getTimestamp())
            : 0;

        if ($elapsedSeconds >= $question->timer_seconds) {
            return redirect()->route('play.show', $room);
        }

        if (ParticipantAnswer::where('room_participant_id', $participant->id)
            ->where('question_id', $question->id)
            ->exists()) {
            return redirect()->route('play.show', $room);
        }

        $isCorrect = (int) $data['selected_answer_index'] === (int) $question->correct_answer_index;
        $responseTime = (int) ($data['response_time_ms'] ?? 0);
        $basePoints = $isCorrect ? (int) $question->points : 0;
        $speedBonus = 0;

        if ($isCorrect) {
            $seconds = max(0, $responseTime / 1000);
            $availableTime = max(1, $question->timer_seconds);
            $speedBonus = (int) round(max(0, 500 * (1 - ($seconds / $availableTime))));
        }

        $points = $basePoints + $speedBonus;

        ParticipantAnswer::create([
            'room_participant_id' => $participant->id,
            'question_id' => $question->id,
            'selected_answer_index' => $data['selected_answer_index'],
            'is_correct' => $isCorrect,
            'points' => $points,
            'response_time_ms' => $responseTime,
        ]);

        $participant->increment('score', $points);
        if ($isCorrect) {
            $participant->increment('correct_answers');
        }
        $participant->increment('total_response_time_ms', $responseTime);

        return redirect()->route('play.show', $room);
    }
}
