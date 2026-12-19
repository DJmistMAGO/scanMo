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
    private const AVATARS = ['owl', 'fox', 'panda', 'frog', 'lion', 'rocket', 'cat', 'koala'];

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
            'avatar' => ['nullable', 'string', 'in:'.implode(',', self::AVATARS)],
        ]);

        $room = QuizRoom::where('code', strtoupper($data['code']))
            ->whereIn('status', ['waiting', 'live', 'paused'])
            ->first();

        if (! $room) {
            return back()->withErrors(['code' => 'Room not found or no longer active.'])->withInput();
        }

        $participant = RoomParticipant::create([
            'quiz_room_id' => $room->id,
            'nickname' => trim($data['nickname']),
            'avatar' => $data['avatar'] ?? 'owl',
            'session_key' => bin2hex(random_bytes(16)),
        ]);

        $request->session()->put('participant_id', $participant->id);

        return redirect()->route('play.show', $room);
    }

    public function state(QuizRoom $room): \Illuminate\Http\JsonResponse
    {
        $participant = RoomParticipant::find(session('participant_id'));
        abort_unless($participant && $participant->quiz_room_id === $room->id, 403);

        $participants = $room->participants()->get()->map(fn (RoomParticipant $item) => [
            'id' => $item->id,
            'nickname' => $item->nickname,
            'avatar' => $item->avatar,
            'score' => $item->score,
        ]);

        return response()->json([
            'status' => $room->status,
            'current_question' => $room->current_question,
            'show_results' => $room->show_results,
            'participant_count' => $participants->count(),
            'participants' => $participants,
        ]);
    }

    public function exit(Request $request, QuizRoom $room): RedirectResponse
    {
        $participant = RoomParticipant::find($request->session()->get('participant_id'));
        abort_unless($participant && $participant->quiz_room_id === $room->id, 403);

        $request->session()->forget('participant_id');

        return redirect()->route('join');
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

        $rules = [
            'question_id' => ['required', 'integer'],
            'response_time_ms' => ['nullable', 'integer', 'min:0'],
            'selected_answer_index' => ['nullable', 'integer', 'between:0,3'],
            'selected_answer_indices' => ['nullable', 'array'],
            'selected_answer_indices.*' => ['integer', 'between:0,3', 'distinct'],
            'selected_answer_text' => ['nullable', 'string', 'max:500'],
        ];
        $data = $request->validate($rules);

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

        $selectedIndices = null;
        $selectedText = null;

        if ($question->answer_type === 'identification') {
            $selectedText = trim((string) ($data['selected_answer_text'] ?? ''));
            if ($selectedText === '') {
                return redirect()->route('play.show', $room);
            }
            $isCorrect = mb_strtolower(trim($selectedText), 'UTF-8') === mb_strtolower(trim((string) $question->correct_answer_text), 'UTF-8');
        } elseif ($question->answer_type === 'multiple') {
            $selectedIndices = array_map('intval', $data['selected_answer_indices'] ?? []);
            sort($selectedIndices);
            if (count($selectedIndices) < 2) {
                return redirect()->route('play.show', $room);
            }
            $correctIndices = array_map('intval', $question->correct_answer_indices ?? []);
            sort($correctIndices);
            $isCorrect = $selectedIndices === $correctIndices;
        } else {
            if (! array_key_exists('selected_answer_index', $data) || $data['selected_answer_index'] === null) {
                return redirect()->route('play.show', $room);
            }
            $selectedIndex = (int) $data['selected_answer_index'];
            $selectedIndices = [$selectedIndex];
            $correctIndices = array_map('intval', $question->correct_answer_indices ?? [(int) $question->correct_answer_index]);
            $isCorrect = in_array($selectedIndex, $correctIndices, true);
        }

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
            'selected_answer_index' => $selectedIndices[0] ?? 0,
            'selected_answer_indices' => $selectedIndices,
            'selected_answer_text' => $selectedText,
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
